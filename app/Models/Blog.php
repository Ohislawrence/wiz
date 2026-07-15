<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Blog extends Model
{
    protected $fillable = [
        'title',
        'category',
        'slug',
        'content',
        'excerpt',
        'featured_image',
        'is_published',
        'published_at',
        'user_id',
    ];

    public static function categories(): array
    {
        return [
            'steam-education' => 'STEAM Education',
            'robotics' => 'Robotics',
            'coding' => 'Coding & Programming',
            'teacher-training' => 'Teacher Training',
            'competitions' => 'Competitions',
            'parenting' => 'Parenting & Kids',
            'news' => 'News & Updates',
            'other' => 'Other',
        ];
    }

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    /**
     * Get the URL for the featured image.
     * Supports both uploaded files (storage path) and external URLs.
     */
    protected function featuredImage(): Attribute
    {
        return Attribute::make(
            get: function (?string $value) {
                if (!$value) {
                    return null;
                }

                // If it's already a full URL, return as-is
                if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
                    return $value;
                }

                // Otherwise, it's a storage path
                return Storage::disk('public')->url($value);
            },
        );
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
