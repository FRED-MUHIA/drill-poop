<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContentBlock;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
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

        return view('admin.content.edit', compact('blocks', 'page'));
    }

    public function update(Request $request, string $page): RedirectResponse
    {
        $blocks = ContentBlock::where('page', $page)->get()->keyBy('id');

        foreach ($request->input('blocks', []) as $id => $data) {
            if (! $blocks->has((int) $id)) continue;

            $block = $blocks->get((int) $id);

            $value = $block->value;

            if ($block->type === 'image') {
                if ($request->hasFile("blocks.{$id}.file")) {
                    if ($value && Storage::disk('public')->exists($value)) {
                        Storage::disk('public')->delete($value);
                    }
                    $value = $request->file("blocks.{$id}.file")->store('content', 'public');
                } elseif (! empty($data['remove_image'])) {
                    if ($value && Storage::disk('public')->exists($value)) {
                        Storage::disk('public')->delete($value);
                    }
                    $value = '';
                }
            } else {
                $value = $data['value'] ?? $value;
            }

            $block->update(['value' => $value, 'is_active' => (bool) ($data['is_active'] ?? true)]);
        }

        return redirect()->route('admin.content.edit', $page)
            ->with('success', 'Website content updated successfully.');
    }
}
