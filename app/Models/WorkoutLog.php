<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkoutLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'exercise_id',
        'workout_template_id',
        'sets_data',
        'total_reps',
        'total_duration_sec',
        'max_weight',
        'logged_at',
    ];

    protected function casts(): array
    {
        return [
            'sets_data' => 'array',
            'logged_at' => 'datetime',
            'max_weight' => 'decimal:2',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function exercise()
    {
        return $this->belongsTo(Exercise::class);
    }

    public function workoutTemplate()
    {
        return $this->belongsTo(WorkoutTemplate::class);
    }
}