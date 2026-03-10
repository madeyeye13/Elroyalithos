<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;


class CourseReview extends Model
{
    use HasFactory;

    protected $fillable = [
        'e_course_id',
        'user_id',
        'rating',
        'review',
        'is_approved',
    ];

    protected $casts = [
        'is_approved' => 'boolean',
    ];

    // Relationships
    public function course()
    {
        return $this->belongsTo(ECourse::class, 'e_course_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Boot method to update course rating when review is saved
    protected static function boot()
    {
        parent::boot();

        static::saved(function ($review) {
            $review->course->updateRating();
        });

        static::deleted(function ($review) {
            $review->course->updateRating();
        });
    }
}