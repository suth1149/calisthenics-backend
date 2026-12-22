<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WorkoutTemplateResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'goal' => $this->goal,
            'level' => $this->level,
            'estimated_minutes' => $this->estimated_minutes,
            'description' => $this->description,
            'is_active' => $this->is_active,
            'visibility' => $this->visibility ?? 'public',
            'creator_name' => $this->relationLoaded('creator') ? $this->creator?->name : $this->creator?->name,
            'pt_name' => $this->relationLoaded('creator') ? $this->creator?->name : $this->creator?->name,
            'workout_template_exercises' => WorkoutTemplateExerciseResource::collection(
                $this->whenLoaded('templateExercises')
            ),
        ];
    }
}
