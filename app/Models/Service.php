<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Service extends Model
{
    private const FALLBACK_IMAGES = [
        'starlink-installation' => 'images/projects/hero-starlink-coastal-installation.webp',
        'biometric-access-control-installation' => 'images/projects/service-biometric-access-control.webp',
        'cctv-installation' => 'images/projects/service-cctv-system.webp',
        'gate-intercom-system-installation' => 'images/projects/service-gate-intercom-system.webp',
        'tv-mounting' => 'images/projects/service-tv-mounting-media-wall.webp',
        'internet-extension' => 'images/projects/service-internet-extension.webp',
        'network-boosters-installation' => 'images/projects/service-network-boosters.webp',
    ];

    protected $fillable = [
        'name',
        'slug',
        'short_description',
        'description',
        'icon',
        'image_url',
        'is_featured',
        'sort_order',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
    ];

    public function getImageSrcAttribute(): ?string
    {
        if (! $this->image_url) {
            return $this->fallbackImageUrl();
        }

        if (str_starts_with($this->image_url, 'http')) {
            if (! $this->isLikelyImageUrl($this->image_url)) {
                return $this->fallbackImageUrl();
            }

            return $this->image_url;
        }

        if (str_starts_with($this->image_url, '/')) {
            return asset(ltrim($this->image_url, '/'));
        }

        if (file_exists(public_path($this->image_url))) {
            return asset($this->image_url);
        }

        return Storage::url($this->image_url);
    }

    private function fallbackImageUrl(): ?string
    {
        $path = self::FALLBACK_IMAGES[$this->slug] ?? null;

        return $path ? asset($path) : null;
    }

    private function isLikelyImageUrl(string $path): bool
    {
        $cleanPath = strtolower((string) parse_url($path, PHP_URL_PATH));

        if ($cleanPath === '') {
            return false;
        }

        if (str_contains($cleanPath, '/s/photos/')) {
            return false;
        }

        return preg_match('/\.(jpg|jpeg|png|webp|gif|svg|avif)$/', $cleanPath) === 1;
    }
}
