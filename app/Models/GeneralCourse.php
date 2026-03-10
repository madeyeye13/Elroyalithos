<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GeneralCourse extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'thumbnail',
        'price',
        'is_active',
        'total_duration',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
        'total_duration' => 'integer',
    ];

    public function accessCodes(): HasMany
    {
        return $this->hasMany(GeneralCourseAccessCode::class);
    }

    public function modules(): HasMany
    {
        return $this->hasMany(GeneralCourseModule::class)->orderBy('order_index');
    }

    public function videos(): HasMany
    {
        return $this->hasMany(GeneralCourseVideo::class)->orderBy('order_index');
    }

    public function resources(): HasMany
    {
        return $this->hasMany(GeneralCourseResource::class)->orderBy('order_index');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(GeneralCourseEnrollment::class);
    }
}