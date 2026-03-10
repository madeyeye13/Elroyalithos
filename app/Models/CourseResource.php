<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class CourseResource extends Model
{
    use HasFactory;

    protected $fillable = [
        'e_course_id',
        'course_module_id',
        'title',
        'description',
        'file_path',
        'file_type',
        'file_size',
        'download_name',
        'order_index',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected $appends = [
        'file_size_formatted',
    ];

    // Relationships
    public function course()
    {
        return $this->belongsTo(ECourse::class, 'e_course_id');
    }

    public function module()
    {
        return $this->belongsTo(CourseModule::class, 'course_module_id');
    }

    // Accessor methods
    public function getFileSizeFormattedAttribute(): string
    {
        if (!$this->file_size) {
            return 'Unknown';
        }

        $units = ['B', 'KB', 'MB', 'GB'];
        $size = $this->file_size;
        $unit = 0;

        while ($size >= 1024 && $unit < count($units) - 1) {
            $size /= 1024;
            $unit++;
        }

        return round($size, 2) . ' ' . $units[$unit];
    }

    // Helper methods
    public function getDownloadUrl(): string
    {
        return route('course.resource.download', [
            'course' => $this->course->slug,
            'resource' => $this->id
        ]);
    }
}