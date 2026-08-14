<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('app:repair-image-urls {--dry-run : Preview changes without saving}', function () {
    $dryRun = (bool) $this->option('dry-run');

    $serviceImageMap = [
        'starlink-installation' => '/images/projects/hero-starlink-coastal-installation.webp',
        'biometric-access-control-installation' => '/images/projects/service-biometric-access-control.webp',
        'cctv-installation' => '/images/projects/service-cctv-system.webp',
        'gate-intercom-system-installation' => '/images/projects/service-gate-intercom-system.webp',
        'tv-mounting' => '/images/projects/service-tv-mounting-media-wall.webp',
        'internet-extension' => '/images/projects/service-internet-extension.webp',
        'network-boosters-installation' => '/images/projects/service-network-boosters.webp',
    ];

    $contentBlockMap = [
        'home_hero_slide_1_image' => 'images/projects/hero-starlink-coastal-installation.webp',
        'home_hero_slide_2_image' => 'images/projects/service-biometric-access-control.webp',
        'home_hero_slide_3_image' => 'images/projects/hero-cctv-installation.webp',
        'home_hero_slide_4_image' => 'images/projects/service-gate-intercom-system.webp',
        'home_hero_slide_5_image' => 'images/projects/service-tv-mounting-media-wall.webp',
        'home_hero_slide_6_image' => 'images/projects/service-internet-extension.webp',
        'home_hero_slide_7_image' => 'images/projects/service-network-boosters.webp',
        'home_about_image_1' => 'images/projects/network-power-equipment-setup.webp',
        'about_hero_image' => 'images/projects/hero-starlink-coastal-installation.webp',
        'about_hero_image_2' => 'images/projects/service-cctv-system.webp',
        'about_hero_image_3' => 'images/projects/service-gate-intercom-system.webp',
        'about_hero_image_4' => 'images/projects/service-tv-mounting-media-wall.webp',
        'services_hero_image' => 'images/projects/hero-starlink-coastal-installation.webp',
        'services_hero_image_2' => 'images/projects/service-biometric-access-control.webp',
        'services_hero_image_3' => 'images/projects/hero-cctv-installation.webp',
        'services_hero_image_4' => 'images/projects/service-internet-extension.webp',
        'projects_hero_image' => 'images/projects/hero-starlink-coastal-installation.webp',
        'projects_hero_image_2' => 'images/projects/featured-tv-bracket-installation.webp',
        'projects_hero_image_3' => 'images/projects/network-power-equipment-setup.webp',
        'projects_hero_image_4' => 'images/projects/service-gate-intercom-system.webp',
        'contact_hero_image' => 'images/projects/network-power-equipment-setup.webp',
        'booking_hero_image' => 'images/projects/hero-tv-mounting-drilling.webp',
        'shop_slide_1_image' => 'images/projects/hero-starlink-coastal-installation.webp',
        'shop_slide_2_image' => 'images/projects/network-power-equipment-setup.webp',
        'shop_slide_3_image' => 'images/projects/coastal-starlink-installation.webp',
    ];

    $changes = [];

    if (Schema::hasTable('services')) {
        $services = DB::table('services')->select('id', 'slug', 'name', 'image_url')->get();

        foreach ($services as $service) {
            $replacement = $serviceImageMap[$service->slug] ?? null;

            if ($replacement === null || ! is_string($service->image_url) || ! shouldRepairImageUrl($service->image_url)) {
                continue;
            }

            $changes[] = [
                'table' => 'services',
                'match' => "{$service->name} ({$service->slug})",
                'from' => $service->image_url,
                'to' => $replacement,
            ];

            if (! $dryRun) {
                DB::table('services')->where('id', $service->id)->update(['image_url' => $replacement]);
            }
        }
    }

    if (Schema::hasTable('content_blocks')) {
        $blocks = DB::table('content_blocks')->select('id', 'key', 'value')->get();

        foreach ($blocks as $block) {
            $replacement = $contentBlockMap[$block->key] ?? null;

            if ($replacement === null || ! is_string($block->value) || ! shouldRepairImageUrl($block->value)) {
                continue;
            }

            $changes[] = [
                'table' => 'content_blocks',
                'match' => $block->key,
                'from' => $block->value,
                'to' => $replacement,
            ];

            if (! $dryRun) {
                DB::table('content_blocks')->where('id', $block->id)->update(['value' => $replacement]);
            }
        }
    }

    if ($changes === []) {
        $this->info('No stale image URLs found.');

        return;
    }

    $this->table(
        ['Table', 'Record', 'Current', 'Replacement'],
        array_map(fn (array $change) => [
            $change['table'],
            $change['match'],
            $change['from'],
            $change['to'],
        ], $changes)
    );

    $this->info($dryRun
        ? 'Dry run complete. Re-run without --dry-run to apply these updates.'
        : 'Image URL repair complete.'
    );
})->purpose('Replace stale external image URLs with bundled local image paths');

if (! function_exists('shouldRepairImageUrl')) {
    function shouldRepairImageUrl(string $value): bool
    {
        $value = trim($value);

        if ($value === '' || str_starts_with($value, '/') || str_starts_with($value, 'images/')) {
            return false;
        }

        if (! str_starts_with($value, 'http')) {
            return false;
        }

        $path = strtolower((string) parse_url($value, PHP_URL_PATH));

        if ($path === '') {
            return true;
        }

        if (str_contains($path, '/s/photos/')) {
            return true;
        }

        return preg_match('/\.(jpg|jpeg|png|webp|gif|svg|avif)$/', $path) !== 1;
    }
}
