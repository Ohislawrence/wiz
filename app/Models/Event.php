<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Event extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'category',
        'location',
        'event_type',
        'start_date',
        'end_date',
        'featured_image',
        'registration_link',
        'is_published',
        'user_id',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'is_published' => 'boolean',
    ];

    public static function categories(): array
    {
        return [
            'workshop' => 'Workshop',
            'camp' => 'STEAM Camp',
            'competition' => 'Competition',
            'training' => 'Teacher Training',
            'webinar' => 'Webinar',
            'other' => 'Other',
        ];
    }

    public static function eventTypes(): array
    {
        return [
            'in-person' => 'In-Person',
            'online' => 'Online',
            'hybrid' => 'Hybrid',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getFeaturedImageAttribute($value)
    {
        if (!$value) return null;
        if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
            return $value;
        }
        return Storage::disk('public')->url($value);
    }

    public function getRawOriginalFeaturedImage()
    {
        return $this->attributes['featured_image'] ?? null;
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($event) {
            if (empty($event->slug)) {
                $event->slug = Str::slug($event->title) . '-' . Str::random(5);
            }
        });
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeUpcoming($query)
    {
        return $query->where('start_date', '>=', now());
    }

    public function scopePast($query)
    {
        return $query->where('start_date', '<', now());
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }
}
