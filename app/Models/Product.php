<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name', 'slug', 'sku', 'category', 'category_slug', 'description',
        'price', 'old_price', 'stock', 'image_url', 'badge', 'rating',
        'reviews', 'features', 'is_active', 'is_featured',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'old_price' => 'decimal:2',
        'rating' => 'decimal:1',
        'features' => 'array',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
    ];

    public function getImageSrcAttribute(): string
    {
        if (! $this->image_url) {
            return asset('images/projects/network-power-equipment-setup.webp');
        }

        if (str_starts_with($this->image_url, 'http')) {
            return $this->image_url;
        }

        if (str_starts_with($this->image_url, '/')) {
            return asset(ltrim($this->image_url, '/'));
        }

        if (file_exists(public_path($this->image_url))) {
            return asset($this->image_url);
        }

        return asset('storage/'.$this->image_url);
    }

    public function toCatalogArray(): array
    {
        return [
            'slug' => $this->slug,
            'name' => $this->name,
            'category' => $this->category,
            'category_slug' => $this->category_slug,
            'price' => (float) $this->price,
            'old_price' => $this->old_price !== null ? (float) $this->old_price : null,
            'rating' => (float) $this->rating,
            'reviews' => $this->reviews,
            'badge' => $this->badge,
            'stock' => $this->stock,
            'image' => $this->image_src,
            'description' => $this->description,
            'features' => $this->features ?: [],
        ];
    }
}
