<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Consultation extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'consultation_date',
        'consultation_time',
        'interest',
        'message',
        'status',
        'referral_source',
    ];

    protected $casts = [
        'consultation_date' => 'date',
    ];

    /**
     * Human-readable interest labels.
     */
    public static function interestLabels(): array
    {
        return [
            'culinary_arts'      => 'Professional Culinary Arts',
            'cake_making'        => 'Cake Making & Sugarcraft',
            'pastry_baking'      => 'Pastry & Baking',
            'african_cuisine'    => 'African Cuisine',
            'continental_cuisine'=> 'Continental Cuisine',
            'event_catering'     => 'Event Catering Management',
            'online_courses'     => 'Online Courses',
            'other'              => 'Other / Not Sure Yet',
        ];
    }

    /**
     * Human-readable status labels with badge colours for Filament.
     */
    public static function statusColors(): array
    {
        return [
            'pending'   => 'warning',
            'confirmed' => 'success',
            'completed' => 'info',
            'cancelled' => 'danger',
        ];
    }

    public function getInterestLabelAttribute(): string
    {
        return self::interestLabels()[$this->interest] ?? $this->interest;
    }

    public function getFormattedTimeAttribute(): string
    {
        return \Carbon\Carbon::createFromFormat('H:i:s', $this->consultation_time)->format('g:i A');
    }

    public function getFormattedDateAttribute(): string
    {
        return \Carbon\Carbon::parse($this->consultation_date)->format('l, d F Y');
    }
}