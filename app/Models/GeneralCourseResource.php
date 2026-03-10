<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GeneralCourseResource extends Model
{
    use HasFactory;

    protected $fillable = [
        'general_course_id',
        'general_course_module_id',
        'title',
        'description',
        'file_path',
        'file_name',
        'file_size',
        'order_index',
        'is_active',
    ];

    protected $casts = [
        'file_size' => 'integer',
        'order_index' => 'integer',
        'is_active' => 'boolean',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(GeneralCourse::class, 'general_course_id');
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(GeneralCourseModule::class, 'general_course_module_id');
    }

    public function getFileSizeFormattedAttribute(): string
    {
        $bytes = $this->file_size;
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }
}