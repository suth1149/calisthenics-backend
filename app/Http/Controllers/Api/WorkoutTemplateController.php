<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\WorkoutTemplateResource;
use App\Models\ApiToken;
use App\Models\PtEnrollment;
use App\Models\WorkoutTemplate;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class WorkoutTemplateController extends Controller
{
    private function resolveUser(Request $request)
    {
        $plainTextToken = $request->bearerToken();
        if (! $plainTextToken) {
            return null;
        }

        $token = ApiToken::query()
            ->with('user')
            ->where('token_hash', hash('sha256', $plainTextToken))
            ->where('expires_at', '>', now())
            ->first();

        if (! $token?->user?->is_active) {
            return null;
        }

        return $token->user;
    }

    /**
     * Check whether a given user can access a workout template.
     */
    private function canViewTemplate(WorkoutTemplate $template, $user): bool
    {
        if ($template->visibility === 'public') {
            return true;
        }

        if (! $user) {
            return false;
        }

        if ((int) $template->created_by === (int) $user->id) {
            return true;
        }

        if (! $template->assignedUsers->contains('id', $user->id)) {
            return false;
        }

        if (! $template->created_by) {
            return false;
        }

        return PtEnrollment::query()
            ->where('student_id', $user->id)
            ->where('pt_id', $template->created_by)
            ->where('status', 'active')
            ->exists();
    }

    /**
     * Validate that every provided student ID has an active enrollment with the given PT.
     *
     * @param  array<int, int|string>  $studentIds
     * @return array<int, int>
     */
    private function validateActiveStudentIds(int $ptId, array $studentIds): array
    {
        $normalized = collect($studentIds)
            ->map(fn ($id) => (int) $id)
            ->filter(fn ($id) => $id > 0)
            ->unique()
            ->values()
            ->all();

        if (empty($normalized)) {
            return [];
        }

        $activeIds = PtEnrollment::query()
            ->where('pt_id', $ptId)
            ->where('status', 'active')
            ->whereIn('student_id', $normalized)
            ->pluck('student_id')
            ->map(fn ($id) => (int) $id)
            ->all();

        $invalid = array_diff($normalized, $activeIds);
        if (! empty($invalid)) {
            throw ValidationException::withMessages([
                'student_ids' => 'Chỉ có thể gán giáo án cho học viên đang có enrollment active với bạn.',
            ]);
        }

        return $activeIds;
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $user = $this->resolveUser($request);
        $activePtIds = $user
            ? PtEnrollment::query()
                ->where('student_id', $user->id)
                ->where('status', 'active')
                ->pluck('pt_id')
                ->all()
            : [];

        $templates = WorkoutTemplate::query()
            ->where('is_active', true)
            ->with('creator')
            ->where(function ($query) use ($user, $activePtIds) {
                $query->where('visibility', 'public');
                if ($user) {
                    $query->orWhere('created_by', $user->id);

                    if (! empty($activePtIds)) {
                        $query->orWhere(function ($privateQuery) use ($user, $activePtIds) {
                            $privateQuery->where('visibility', 'private')
                                ->whereIn('created_by', $activePtIds)
                                ->whereHas('assignedUsers', function ($assigned) use ($user) {
                                    $assigned->where('users.id', $user->id);
                                });
                        });
                    }
                }
            })
            ->get();

        return WorkoutTemplateResource::collection($templates);
    }

    public function show(Request $request, int $id): WorkoutTemplateResource|JsonResponse
    {
        $user = $this->resolveUser($request);
        $template = WorkoutTemplate::query()
            ->with(['templateExercises.exercise', 'creator', 'assignedUsers'])
            ->find($id);

        if ($template === null) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy dữ liệu yêu cầu.',
            ], 404);
        }

        if (! $this->canViewTemplate($template, $user)) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn không có quyền xem giáo án riêng tư này.',
            ], 403);
        }

        return new WorkoutTemplateResource($template);
    }

    /**
     * Allow a PT to create a new public/private workout template and assign to active students.
     */
    public function store(Request $request): JsonResponse
    {
        $user = $request->user();
        if (! $user || $user->role !== 'pt') {
            return response()->json([
                'success' => false,
                'message' => 'Chỉ tài khoản PT mới có thể tạo giáo án.',
            ], 403);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'goal' => ['nullable', 'string', 'max:255'],
            'level' => ['nullable', 'string', 'max:50'],
            'estimated_minutes' => ['nullable', 'integer', 'min:1', 'max:300'],
            'description' => ['nullable', 'string'],
            'visibility' => ['required', 'in:public,private'],
            'student_ids' => ['nullable', 'array'],
            'student_ids.*' => ['integer'],
        ]);

        $studentIds = $validated['visibility'] === 'private'
            ? $this->validateActiveStudentIds($user->id, $validated['student_ids'] ?? [])
            : [];

        $template = DB::transaction(function () use ($user, $validated, $studentIds) {
            $created = WorkoutTemplate::query()->create([
                'created_by' => $user->id,
                'title' => $validated['title'],
                'goal' => $validated['goal'] ?? null,
                'level' => $validated['level'] ?? 'beginner',
                'estimated_minutes' => $validated['estimated_minutes'] ?? 30,
                'description' => $validated['description'] ?? null,
                'visibility' => $validated['visibility'],
                'is_active' => true,
            ]);

            if (! empty($studentIds)) {
                $created->assignedUsers()->sync($studentIds);
            }

            return $created->load(['templateExercises.exercise', 'creator', 'assignedUsers']);
        });

        return response()->json([
            'success' => true,
            'message' => 'Tạo giáo án thành công.',
            'data' => new WorkoutTemplateResource($template),
        ], 201);
    }

    /**
     * Clone an existing accessible template into a new independent PT template.
     */
    public function clone(Request $request, int $id): JsonResponse
    {
        $user = $request->user();
        if (! $user || $user->role !== 'pt') {
            return response()->json([
                'success' => false,
                'message' => 'Chỉ tài khoản PT mới có thể nhân bản giáo án.',
            ], 403);
        }

        $source = WorkoutTemplate::query()
            ->with(['templateExercises', 'assignedUsers'])
            ->find($id);

        if ($source === null) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy giáo án gốc.',
            ], 404);
        }

        if (! $this->canViewTemplate($source, $user)) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn không có quyền nhân bản giáo án riêng tư của PT khác.',
            ], 403);
        }

        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'visibility' => ['nullable', 'in:public,private'],
            'student_ids' => ['nullable', 'array'],
            'student_ids.*' => ['integer'],
        ]);

        $visibility = $validated['visibility'] ?? 'private';
        $studentIds = $visibility === 'private'
            ? $this->validateActiveStudentIds($user->id, $validated['student_ids'] ?? [])
            : [];

        $cloned = DB::transaction(function () use ($user, $source, $validated, $visibility, $studentIds) {
            $newTemplate = WorkoutTemplate::query()->create([
                'created_by' => $user->id,
                'title' => $validated['title'] ?? ($source->title.' (Bản sao)'),
                'goal' => $source->goal,
                'level' => $source->level,
                'estimated_minutes' => $source->estimated_minutes,
                'description' => $source->description,
                'visibility' => $visibility,
                'is_active' => true,
            ]);

            foreach ($source->templateExercises as $item) {
                $newTemplate->templateExercises()->create([
                    'exercise_id' => $item->exercise_id,
                    'order_index' => $item->order_index,
                    'sets' => $item->sets,
                    'reps' => $item->reps,
                    'duration_sec' => $item->duration_sec,
                    'rest_sec' => $item->rest_sec,
                    'notes' => $item->notes,
                ]);
            }

            if (! empty($studentIds)) {
                $newTemplate->assignedUsers()->sync($studentIds);
            }

            return $newTemplate->load(['templateExercises.exercise', 'creator', 'assignedUsers']);
        });

        return response()->json([
            'success' => true,
            'message' => 'Nhân bản giáo án thành công.',
            'data' => new WorkoutTemplateResource($cloned),
        ], 201);
    }
}
