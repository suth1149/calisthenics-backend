<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkoutTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'created_by',
        'title',
        'goal',
        'level',
        'estimated_minutes',
        'description',
        'is_active',
        'visibility',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignedUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'workout_template_user')
            ->withTimestamps();
    }

    public function templateExercises()
    {
        return $this->hasMany(WorkoutTemplateExercise::class, 'workout_template_id')
            ->orderBy('order_index');
    }
    public function exercises()
    {
        return $this->belongsToMany(Exercise::class, 'workout_template_exercises')
            ->withPivot(['order_index', 'sets', 'reps', 'duration_sec', 'rest_sec', 'notes'])
            ->withTimestamps()
            ->orderByPivot('order_index');
    }

    public function workoutLogs()
    {
        return $this->hasMany(WorkoutLog::class);
    }
}