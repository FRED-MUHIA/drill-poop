<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class ContentBlock extends Model
{
    protected $fillable = [
        'key', 'label', 'page', 'type', 'value', 'sort_order', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public static function get(string $key, string $default = ''): string
    {
        if (! Schema::hasTable('content_blocks')) {
            return $default;
        }

        return Cache::rememberForever("content_block.{$key}", function () use ($key, $default) {
            return static::where('key', $key)
                ->where('is_active', true)
                ->value('value') ?? $default;
        });
    }

    public static function imageUrl(string $key, string $default = ''): string
    {
        $path = static::get($key);

        if (! $path) {
            return $default;
        }

        if (str_starts_with($path, 'http')) {
            if (! static::isLikelyImageUrl($path)) {
                return $default;
            }

            return $path;
        }

        if (str_starts_with($path, '/')) {
            return asset(ltrim($path, '/'));
        }

        // Content blocks can point to assets shipped directly in public/. Avoid
        // booting Flysystem to check storage/app/public for those known files.
        if (is_file(public_path($path))) {
            return asset($path);
        }

        if (! Storage::disk('public')->exists($path)) {
            return asset($path);
        }

        $url = Storage::disk('public')->url($path);
        $version = '?v=' . md5($path . filemtime(Storage::disk('public')->path($path)));

        return $url . $version;
    }

    private static function isLikelyImageUrl(string $path): bool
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

    public static function getPage(string $page): array
    {
        return static::where('page', $page)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->keyBy('key')
            ->toArray();
    }

    public static function allGrouped(): array
    {
        return static::where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->groupBy(fn ($block) => $block->page ?? 'general')
            ->toArray();
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::flush());
        static::deleted(fn () => Cache::flush());
    }
}
