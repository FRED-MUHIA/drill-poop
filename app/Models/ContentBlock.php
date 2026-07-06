<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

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
