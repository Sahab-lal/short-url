<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShortUrl extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'original_url',
        'short_code',
        'title',
        'description',
        'user_id',
        'company_id',
        'clicks',
        'expires_at',
        'is_active',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'is_active' => 'boolean',
            'clicks' => 'integer',
        ];
    }

    /**
     * Get the user that created the short URL.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the company that owns the short URL.
     */
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Check if the short URL is expired.
     *
     * @return bool
     */
    public function isExpired(): bool
    {
        if ($this->expires_at === null) {
            return false;
        }

        return $this->expires_at->isPast();
    }

    /**
     * Check if the short URL is accessible.
     *
     * @return bool
     */
    public function isAccessible(): bool
    {
        return $this->is_active && !$this->isExpired();
    }

    /**
     * Increment the click count.
     *
     * @return void
     */
    public function incrementClicks(): void
    {
        $this->increment('clicks');
    }

    /**
     * Get the full short URL.
     *
     * @return string
     */
    public function getFullUrlAttribute(): string
    {
        return url($this->short_code);
    }
}
