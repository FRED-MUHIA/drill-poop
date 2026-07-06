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
    public function index(): View
    {
        $pages = ContentBlock::orderBy('sort_order')
            ->get()
            ->groupBy(fn ($block) => $block->page ?? 'general');

        return view('admin.content.index', compact('pages'));
    }

    public function edit(string $page): View
    {
        $blocks = ContentBlock::where('page', $page)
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
                if (! empty($data['remove_image'])) {
                    if ($value && Storage::disk('public')->exists($value)) {
                        Storage::disk('public')->delete($value);
                    }
                    $value = '';
                } elseif ($request->hasFile("blocks.{$id}.file")) {
                    if ($value && Storage::disk('public')->exists($value)) {
                        Storage::disk('public')->delete($value);
                    }
                    $value = $request->file("blocks.{$id}.file")->store('content', 'public');
                } elseif (isset($data['value']) && $data['value'] !== '') {
                    $value = $data['value'];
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
