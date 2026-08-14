<?php

namespace App\Support;

use App\Models\ContentBlock;
use Illuminate\Support\Facades\Storage;

class CompanyProfile
{
    public static function forWeb(): array
    {
        return [
            ...self::details(),
            'logo' => ContentBlock::imageUrl('logo_image', asset('images/drillpop-logo.svg')),
        ];
    }

    public static function forPdf(): array
    {
        return [
            ...self::details(),
            'logo' => self::logoDataUri(),
        ];
    }

    private static function details(): array
    {
        return [
            'name' => ContentBlock::get('brand_name', 'DRILLPOP'),
            'subtitle' => ContentBlock::get('brand_subtitle', 'SOLUTIONS'),
            'site_name' => ContentBlock::get('site_name', 'Drillpop Solutions'),
            'phone' => ContentBlock::get('site_phone', '0797 339764'),
            'email' => ContentBlock::get('site_email', 'info@drillpop.co.ke'),
            'address' => ContentBlock::get('site_address', 'kijabe Streets, Norfolk Towers'),
            'service_area' => ContentBlock::get('site_service_area', 'kijabe Streets, Norfolk Towers'),
        ];
    }

    private static function logoDataUri(): string
    {
        $path = ContentBlock::get('logo_image', '') ?: 'images/drillpop-logo.svg';
        $absolutePath = self::absoluteLogoPath($path);

        if (! $absolutePath || ! is_file($absolutePath)) {
            return '';
        }

        $extension = strtolower(pathinfo($absolutePath, PATHINFO_EXTENSION));
        $mime = match ($extension) {
            'svg' => 'image/svg+xml',
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
            'gif' => 'image/gif',
            default => 'application/octet-stream',
        };

        return 'data:'.$mime.';base64,'.base64_encode((string) file_get_contents($absolutePath));
    }

    private static function absoluteLogoPath(string $path): ?string
    {
        if (str_starts_with($path, 'http')) {
            return null;
        }

        $path = ltrim($path, '/');

        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->path($path);
        }

        $publicPath = public_path($path);

        return is_file($publicPath) ? $publicPath : null;
    }
}
