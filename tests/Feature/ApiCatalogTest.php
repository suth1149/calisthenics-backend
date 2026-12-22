<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Exercise;
use App\Models\User;
use App\Models\WorkoutTemplate;
use App\Models\WorkoutTemplateExercise;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_categories_returns_only_active_categories_in_sort_order(): void
    {
        $later = Category::create([
            'name' => 'Later',
            'slug' => 'later',
            'sort_order' => 2,
            'is_active' => true,
        ]);
        Category::create([
            'name' => 'Hidden',
            'slug' => 'hidden',
            'sort_order' => 1,
            'is_active' => false,
        ]);
        $first = Category::create([
            'name' => 'First',
            'slug' => 'first',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->getJson('/api/categories')
            ->assertOk()
            ->assertJsonPath('data.0.id', $first->id)
            ->assertJsonPath('data.1.id', $later->id)
            ->assertJsonCount(2, 'data');
    }

    public function test_exercises_filters_to_approved_active_matches(): void
    {
        $user = User::factory()->create();
        $category = Category::create([
            'name' => 'Pull',
            'slug' => 'pull',
        ]);
        $match = $this->createExercise($user, $category, [
            'name' => 'Pull-up',
            'difficulty' => 'intermediate',
            'status' => 'approved',
            'is_active' => true,
        ]);
        $this->createExercise($user, $category, [
            'name' => 'Pending',
            'difficulty' => 'intermediate',
            'status' => 'pending',
            'is_active' => true,
        ]);
        $this->createExercise($user, $category, [
            'name' => 'Inactive',
            'difficulty' => 'intermediate',
            'status' => 'approved',
            'is_active' => false,
        ]);
        $this->createExercise($user, $category, [
            'name' => 'Beginner',
            'difficulty' => 'beginner',
            'status' => 'approved',
            'is_active' => true,
        ]);

        $this->getJson('/api/exercises?category_id='.$category->id.'&difficulty=intermediate')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $match->id)
            ->assertJsonPath('data.0.category.id', $category->id);
    }

    public function test_workout_template_detail_returns_ordered_exercises_and_404_for_missing_id(): void
    {
        $user = User::factory()->create();
        $category = Category::create([
            'name' => 'Push',
            'slug' => 'push',
        ]);
        $laterExercise = $this->createExercise($user, $category, ['name' => 'Dip']);
        $firstExercise = $this->createExercise($user, $category, ['name' => 'Push-up']);
        $template = WorkoutTemplate::create([
            'created_by' => $user->id,
            'title' => 'Upper body',
            'level' => 'beginner',
            'estimated_minutes' => 30,
            'is_active' => true,
        ]);
        WorkoutTemplate::create([
            'created_by' => $user->id,
            'title' => 'Inactive plan',
            'level' => 'beginner',
            'estimated_minutes' => 30,
            'is_active' => false,
        ]);
        WorkoutTemplateExercise::create([
            'workout_template_id' => $template->id,
            'exercise_id' => $laterExercise->id,
            'order_index' => 2,
        ]);
        WorkoutTemplateExercise::create([
            'workout_template_id' => $template->id,
            'exercise_id' => $firstExercise->id,
            'order_index' => 1,
        ]);

        $this->getJson('/api/workout-templates')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $template->id);

        $this->getJson('/api/workout-templates/'.$template->id)
            ->assertOk()
            ->assertJsonPath('data.workout_template_exercises.0.order_index', 1)
            ->assertJsonPath('data.workout_template_exercises.0.exercise.id', $firstExercise->id)
            ->assertJsonPath('data.workout_template_exercises.1.order_index', 2);

        $this->getJson('/api/workout-templates/999999')
            ->assertNotFound()
            ->assertJsonPath('message', 'Không tìm thấy dữ liệu yêu cầu.');
    }

    private function createExercise(User $user, Category $category, array $attributes = []): Exercise
    {
        return Exercise::create(array_merge([
            'category_id' => $category->id,
            'created_by' => $user->id,
            'name' => 'Exercise',
            'difficulty' => 'beginner',
            'measurement_type' => 'reps',
            'default_sets' => 3,
            'default_rest_sec' => 60,
            'status' => 'approved',
            'is_active' => true,
        ], $attributes));
    }
}
