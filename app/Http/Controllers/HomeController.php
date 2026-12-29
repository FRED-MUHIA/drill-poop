<?php

namespace App\Http\Controllers;

use App\Models\ContentBlock;
use App\Models\Project;
use App\Models\Product;
use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $services = $this->services();
        $projects = $this->projects();
        $testimonials = $this->testimonials();
        $products = $this->products();

        if (Schema::hasTable('content_blocks')) {
            $content = ContentBlock::where('page', 'home')
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get()
                ->keyBy('key')
                ->map(fn ($block) => Str::of($block->key)->lower()->contains('image')
                    ? ContentBlock::imageUrl($block->key)
                    : $block->value);
            $sectionVisibility = ContentBlock::where('page', 'home')
                ->where('type', 'section')
                ->get()
                ->mapWithKeys(fn ($block) => [$block->key => $block->is_active]);
        } else {
            $content = collect();
            $sectionVisibility = collect();
        }

        return view('home', compact('services', 'projects', 'testimonials', 'products', 'content', 'sectionVisibility'));
    }

    private function services(): Collection
    {
        if (! Schema::hasTable('services')) {
            return collect();
        }

        return Service::query()
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->take(8)
            ->get();
    }

    private function projects(): Collection
    {
        if (! Schema::hasTable('projects')) {
            return collect();
        }

        return Project::query()
            ->where('is_featured', true)
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->take(8)
            ->get();
    }

    private function testimonials(): Collection
    {
        if (! Schema::hasTable('testimonials')) {
            return collect();
        }

        return Testimonial::query()
            ->orderBy('sort_order')
            ->take(6)
            ->get();
    }

    private function products(): Collection
    {
        if (! Schema::hasTable('products')) {
            return collect();
        }

        return Product::query()
            ->where('is_active', true)
            ->orderByDesc('is_featured')
            ->orderBy('name')
            ->take(3)
            ->get()
            ->map(fn (Product $product) => $product->toCatalogArray());
    }
}
