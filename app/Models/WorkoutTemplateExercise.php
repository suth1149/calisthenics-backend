<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkoutTemplateExercise extends Model
{
    use HasFactory;

    protected $table = 'workout_template_exercises';

    protected $fillable = [
        'workout_template_id',
        'exercise_id',
        'order_index',
        'sets',
        'reps',
        'duration_sec',
        'rest_sec',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'workout_template_id' => 'integer',
            'exercise_id' => 'integer',
            'order_index' => 'integer',
            'sets' => 'integer',
            'reps' => 'integer',
            'duration_sec' => 'integer',
            'rest_sec' => 'integer',
        ];
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(WorkoutTemplate::class, 'workout_template_id');
    }

    public function exercise(): BelongsTo
    {
        return $this->belongsTo(Exercise::class, 'exercise_id');
    }
}