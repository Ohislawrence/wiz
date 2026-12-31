<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Program extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'description',
        'highlights',
        'featured_image',
        'sort_order',
        'is_published',
        'user_id',
    ];

    protected $casts = [
        'highlights' => 'array',
        'is_published' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the URL for the featured image.
     * Supports both uploaded files (storage path) and external URLs.
     */
    public function getFeaturedImageAttribute($value)
    {
        if (!$value) {
            return null;
        }

        if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
            return $value;
        }

        return asset('storage/' . $value);
    }

    /**
     * Get the raw featured image path (for deletion).
     */
    public function getRawOriginalFeaturedImage()
    {
        return $this->attributes['featured_image'] ?? null;
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($program) {
            if (empty($program->slug)) {
                $program->slug = Str::slug($program->title) . '-' . Str::random(5);
            }
        });
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
