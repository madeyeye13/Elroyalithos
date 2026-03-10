<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GeneralCourseEnrollment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'general_course_id',
        'general_course_access_code_id',
        'enrolled_at',
        'expires_at',
        'is_active',
    ];

    protected $casts = [
        'enrolled_at' => 'datetime',
        'expires_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(GeneralCourse::class, 'general_course_id');
    }

    public function accessCode(): BelongsTo
    {
        return $this->belongsTo(GeneralCourseAccessCode::class, 'general_course_access_code_id');
    }

    public function isActive(): bool
    {
        return $this->is_active && ($this->expires_at === null || $this->expires_at->isFuture());
    }
}
