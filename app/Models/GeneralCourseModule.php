<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GeneralCourseModule extends Model
{
    use HasFactory;

    protected $fillable = [
        'general_course_id',
        'title',
        'description',
        'order_index',
        'total_duration',
        'is_active',
    ];

    protected $casts = [
        'order_index' => 'integer',
        'total_duration' => 'integer',
        'is_active' => 'boolean',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(GeneralCourse::class, 'general_course_id');
    }

    public function videos(): HasMany
    {
        return $this->hasMany(GeneralCourseVideo::class)->orderBy('order_index');
    }

    public function resources(): HasMany
    {
        return $this->hasMany(GeneralCourseResource::class)->orderBy('order_index');
    }
}