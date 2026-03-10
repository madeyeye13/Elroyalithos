<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Carbon\Carbon;

class BlogRedirect extends Model
{
    use HasFactory;

    protected $fillable = [
        'old_url', 'new_url', 'redirect_type', 'is_active', 'hits'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'hits' => 'integer'
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function incrementHits(): void
    {
        $this->increment('hits');
    }
}
