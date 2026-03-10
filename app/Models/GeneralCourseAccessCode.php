<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GeneralCourseAccessCode extends Model
{
    use HasFactory;

    protected $fillable = [
        'general_course_id',
        'code',
        'max_uses',
        'current_uses',
        'is_active',
        'expires_at',
    ];

    protected $casts = [
        'max_uses' => 'integer',
        'current_uses' => 'integer',
        'is_active' => 'boolean',
        'expires_at' => 'datetime',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(GeneralCourse::class, 'general_course_id');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(GeneralCourseEnrollment::class);
    }

    public function canBeUsed(): bool
    {
        return $this->is_active 
            && $this->current_uses < $this->max_uses 
            && ($this->expires_at === null || $this->expires_at->isFuture());
    }
}