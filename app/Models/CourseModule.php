<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class CourseModule extends Model
{
    use HasFactory;

    protected $fillable = [
        'e_course_id',
        'title',
        'description',
        'order_index',
        'total_duration',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected $appends = [
        'total_duration_formatted',
    ];

    // Relationships
    public function course()
    {
        return $this->belongsTo(ECourse::class, 'e_course_id');
    }

    public function videos(): HasMany
    {
        return $this->hasMany(CourseVideo::class)->orderBy('order_index');
    }

    public function activeVideos(): HasMany
    {
        return $this->videos()->where('is_active', true);
    }

    public function resources(): HasMany
    {
        return $this->hasMany(CourseResource::class)->orderBy('order_index');
    }

    // Accessor methods
    public function getTotalDurationFormattedAttribute(): string
    {
        $hours = floor($this->total_duration / 60);
        $minutes = $this->total_duration % 60;
        
        if ($hours > 0) {
            return $hours . ':' . str_pad($minutes, 2, '0', STR_PAD_LEFT);
        }
        return $minutes . ':00';
    }

    // Helper methods
    public function calculateTotalDuration()
    {
        $this->total_duration = $this->videos()->sum('duration') / 60; // Convert seconds to minutes
        $this->save();
        
        // Update course total duration
        $this->course->calculateTotalDuration();
    }
}
