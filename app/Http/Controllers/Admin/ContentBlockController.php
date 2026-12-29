<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContentBlock;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ContentBlockController extends Controller
{
    private const REMOVED_CONTENT_KEYS = [
        'nav_blog',
        'home_news_kicker',
        'home_news_title',
        'home_news_text',
        'home_news_btn',
        'home_news_btn_url',
        'home_article_1_image',
        'home_article_1_title',
        'home_article_2_image',
        'home_article_2_title',
        'home_article_tag',
        'home_article_date',
        'home_article_link',
        'home_hero_btn_url',
        'home_services_all_btn',
        'home_services_all_url',
        'home_about_image_2',
        'home_form_name_plh',
        'home_form_email_plh',
        'home_form_phone_plh',
        'home_form_address_plh',
        'home_form_date_label',
        'home_form_comments_plh',
        'home_feature_3',
        'home_feature_4',
        'home_feature_cert_sub',
        'home_clients_kicker',
        'home_client_1',
        'home_client_2',
        'home_client_3',
        'home_client_4',
        'home_client_5',
        'home_stat_1_number',
        'home_stat_1_label',
        'home_stat_2_number',
        'home_stat_2_label',
        'home_stat_3_number',
        'home_stat_3_label',
        'home_stat_4_number',
        'home_stat_4_label',
        'home_coupons_kicker',
        'home_coupons_title',
        'home_coupons_text',
        'home_coupon_1_amount',
        'home_coupon_1_off',
        'home_coupon_1_title',
        'home_coupon_1_tag',
        'home_coupon_2_amount',
        'home_coupon_2_off',
        'home_coupon_2_title',
        'home_coupon_2_tag',
    ];

    public function index(): View
    {
        $pages = ContentBlock::orderBy('sort_order')
            ->where('page', '!=', 'blog')
            ->whereNotIn('key', self::REMOVED_CONTENT_KEYS)
            ->get()
            ->groupBy(fn ($block) => $block->page ?? 'general');

        return view('admin.content.index', compact('pages'));
    }

    public function edit(string $page): View
    {
        abort_if($page === 'blog', 404);

        $blocks = ContentBlock::where('page', $page)
            ->whereNotIn('key', self::REMOVED_CONTENT_KEYS)
            ->orderBy('sort_order')
            ->get();

        abort_if($blocks->isEmpty(), 404);

        $blocks->each(function (ContentBlock $block) use ($page): void {
            $block->builder_section = $this->sectionFor($block, $page);
            $block->builder_is_media = $this->isMediaBlock($block);
            $block->builder_input = $this->inputTypeFor($block);
            $block->builder_preview_url = $this->mediaPreviewUrl($block->value);
            $block->builder_short_label = $this->shortLabel($block, $page);
        });

        $sections = $blocks->groupBy('builder_section');
        $previewUrl = $this->previewUrlForPage($page);

        return view('admin.content.edit', compact('blocks', 'page', 'sections', 'previewUrl'));
    }

    public function update(Request $request, string $page): RedirectResponse
    {
        $blocks = ContentBlock::where('page', $page)
            ->whereNotIn('key', self::REMOVED_CONTENT_KEYS)
            ->get()
            ->keyBy('id');

        foreach ($blocks as $id => $block) {
            $data = $request->input("blocks.{$id}", []);

            if (! is_array($data)) {
                $data = [];
            }

            $value = $block->value;

            if ($this->isMediaBlock($block)) {
                if ($request->hasFile("blocks.{$id}.file")) {
                    $this->deleteStoredMedia($value);

                    $value = $request->file("blocks.{$id}.file")->store('content', 'public');
                } elseif (! empty($data['remove_image'])) {
                    $this->deleteStoredMedia($value);

                    $value = '';
                } elseif (array_key_exists('value', $data)) {
                    $value = trim((string) $data['value']);
                }
            } else {
                $value = $data['value'] ?? $value;
            }

            $block->update(['value' => $value, 'is_active' => (bool) ($data['is_active'] ?? true)]);
        }

        return redirect()->route('admin.content.edit', $page)
            ->with('success', 'Website content updated successfully.');
    }

    private function isMediaBlock(ContentBlock $block): bool
    {
        return $block->type === 'image'
            || Str::of($block->key)->lower()->endsWith(['_image', '_image_url', '_logo', '_favicon'])
            || Str::of($block->key)->lower()->contains(['_image_', 'image_url']);
    }

    private function inputTypeFor(ContentBlock $block): string
    {
        if ($block->type === 'section') {
            return 'section';
        }

        if ($this->isMediaBlock($block)) {
            return 'media';
        }

        if ($block->type === 'textarea' || $block->type === 'html') {
            return 'textarea';
        }

        if (Str::of($block->key)->lower()->endsWith(['_url', '_link'])) {
            return 'url';
        }

        if (Str::of($block->key)->lower()->contains(['email'])) {
            return 'email';
        }

        if (Str::of($block->key)->lower()->contains(['phone'])) {
            return 'tel';
        }

        return 'text';
    }

    private function sectionFor(ContentBlock $block, string $page): string
    {
        $key = Str::of($block->key)->after($page.'_')->lower()->toString();

        $sections = [
            'section' => 'Section Visibility',
            'hero' => 'Hero',
            'appointment' => 'Appointment Form',
            'booking' => 'Appointment Form',
            'form' => 'Appointment Form',
            'about' => 'About',
            'recent' => 'Recent Jobs',
            'equipment' => 'Equipment',
            'why' => 'Why Choose Us',
            'trust' => 'Trust Highlights',
            'testimonials' => 'Testimonials',
            'standard' => 'Standard',
            'feature' => 'Features',
            'services' => 'Services',
            'stat' => 'Stats',
            'cta' => 'Call to Action',
            'coupon' => 'Coupons',
            'client' => 'Clients',
            'card' => 'Cards',
            'note' => 'Booking Note',
            'catalog' => 'Catalog',
            'support' => 'Support',
            'slide' => 'Slides',
            'perk' => 'Perks',
            'link' => 'Links',
            'service' => 'Services',
            'cart' => 'Cart',
        ];

        foreach ($sections as $prefix => $section) {
            if (str_starts_with($key, $prefix.'_') || $key === $prefix) {
                return $section;
            }
        }

        return Str::of($key ?: $block->page ?: 'general')
            ->replace('_', ' ')
            ->title()
            ->toString();
    }

    private function shortLabel(ContentBlock $block, string $page): string
    {
        $label = Str::of($block->label)
            ->replaceMatches('/^'.preg_quote(Str::title($page), '/').'\s+—\s+/i', '')
            ->replaceMatches('/^(Header|Footer|Nav|Site|Shop|About|Services|Projects|Contact|Booking)\s+—\s+/i', '')
            ->toString();

        return $label ?: $block->label;
    }

    private function mediaPreviewUrl(?string $value): string
    {
        if (! $value) {
            return '';
        }

        if (str_starts_with($value, 'http')) {
            return $value;
        }

        if (str_starts_with($value, '/')) {
            return asset(ltrim($value, '/'));
        }

        if (Storage::disk('public')->exists($value)) {
            return Storage::disk('public')->url($value);
        }

        return asset($value);
    }

    private function deleteStoredMedia(?string $value): void
    {
        if ($value && ! str_starts_with($value, 'http') && ! str_starts_with($value, '/') && Storage::disk('public')->exists($value)) {
            Storage::disk('public')->delete($value);
        }
    }

    private function previewUrlForPage(string $page): ?string
    {
        return match ($page) {
            'site', 'nav', 'header', 'footer', 'home' => route('home'),
            default => Route::has($page) ? route($page) : null,
        };
    }
}
