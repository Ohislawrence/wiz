<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'sale_price',
        'category',
        'sku',
        'stock',
        'featured_image',
        'is_featured',
        'is_published',
        'user_id',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
        'stock' => 'integer',
    ];

    public static function categories(): array
    {
        return [
            'chim-bit' => 'Chim:bit Robotics Kits',
            'curriculum' => 'STEAM Curriculum',
            'activity-books' => 'Activity Books',
            'teachers-guide' => 'Teachers Guide',
            'textbooks' => 'Digital Literacy Textbooks',
            'other' => 'Other',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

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

    public function getRawOriginalFeaturedImage()
    {
        return $this->attributes['featured_image'] ?? null;
    }

    public function getDisplayPriceAttribute()
    {
        return $this->sale_price && $this->sale_price < $this->price
            ? $this->sale_price
            : $this->price;
    }

    public function getHasDiscountAttribute()
    {
        return $this->sale_price && $this->sale_price < $this->price;
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name) . '-' . Str::random(5);
            }
        });
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }
}
