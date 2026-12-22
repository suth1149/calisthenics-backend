<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'bio',
        'avatar_url',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isPt(): bool
    {
        return $this->role === 'pt';
    }

    public function exercises()
    {
        return $this->hasMany(Exercise::class, 'created_by');
    }

    public function reviewedExercises()
    {
        return $this->hasMany(Exercise::class, 'reviewed_by');
    }

    public function workoutTemplates()
    {
        return $this->hasMany(WorkoutTemplate::class, 'created_by');
    }

    public function workoutLogs()
    {
        return $this->hasMany(WorkoutLog::class);
    }

    public function feedbacks()
    {
        return $this->hasMany(Feedback::class);
    }

    public function ptApplications(): HasMany
    {
        return $this->hasMany(PtApplication::class);
    }

    public function ptEnrollments(): HasMany
    {
        return $this->hasMany(PtEnrollment::class, 'student_id');
    }

    public function activePtEnrollment(): HasOne
    {
        return $this->hasOne(PtEnrollment::class, 'student_id')
            ->where('status', 'active')
            ->latestOfMany();
    }

    public function ptStudents(): HasMany
    {
        return $this->hasMany(PtEnrollment::class, 'pt_id');
    }

    public function activePtStudents(): HasMany
    {
        return $this->hasMany(PtEnrollment::class, 'pt_id')
            ->where('status', 'active');
    }

    public function createdWorkoutTemplates(): HasMany
    {
        return $this->hasMany(WorkoutTemplate::class, 'created_by');
    }

    public function assignedWorkoutTemplates(): BelongsToMany
    {
        return $this->belongsToMany(WorkoutTemplate::class, 'workout_template_user')
            ->withTimestamps();
    }
}