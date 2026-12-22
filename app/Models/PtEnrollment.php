<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PtEnrollment extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'pt_id',
        'status',
        'note',
        'started_at',
        'ended_at',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'ended_at' => 'datetime',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function pt(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pt_id');
    }
}
