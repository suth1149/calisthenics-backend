<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exercise extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'created_by',
        'reviewed_by',
        'name',
        'target_muscles',
        'difficulty',
        'measurement_type',
        'default_sets',
        'default_reps',
        'default_duration_sec',
        'default_rest_sec',
        'description',
        'video_url',
        'status',
        'admin_note',
        'approved_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'approved_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function workoutTemplates()
    {
        return $this->belongsToMany(WorkoutTemplate::class, 'workout_template_exercises')
            ->withPivot(['order_index', 'sets', 'reps', 'duration_sec', 'rest_sec', 'notes'])
            ->withTimestamps();
    }

    public function workoutLogs()
    {
        return $this->hasMany(WorkoutLog::class);
    }
}