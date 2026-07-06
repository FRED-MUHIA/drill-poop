<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function index(Request $request): View
    {
        $products = collect($this->products());
        $category = $request->string('category')->trim()->toString();
        $search = $request->string('q')->trim()->toString();

        if ($category !== '') {
            $products = $products->where('category_slug', $category);
        }

        if ($search !== '') {
            $needle = mb_strtolower($search);
            $products = $products->filter(fn (array $product) => str_contains(
                mb_strtolower($product['name'].' '.$product['description'].' '.$product['category']),
                $needle
            ));
        }

        return view('pages.shop', [
            'products' => $products->values(),
            'categories' => collect($this->products())->pluck('category', 'category_slug')->unique(),
            'activeCategory' => $category,
            'search' => $search,
        ]);
    }

    public function show(string $slug): View
    {
        $products = collect($this->products());
        $product = $products->firstWhere('slug', $slug);

        abort_unless($product, 404);

        return view('pages.product', [
            'product' => $product,
            'relatedProducts' => $products
                ->where('category_slug', $product['category_slug'])
                ->where('slug', '!=', $slug)
                ->take(3),
        ]);
    }

    private function products(): array
    {
        if (Schema::hasTable('products') && Product::where('is_active', true)->exists()) {
            return Product::query()
                ->where('is_active', true)
                ->orderByDesc('is_featured')
                ->orderBy('name')
                ->get()
                ->map(fn (Product $product) => $product->toCatalogArray())
                ->all();
        }

        return [
            [
                'slug' => '18v-cordless-drill-driver',
                'name' => '18V Cordless Drill Driver',
                'category' => 'Power Tools',
                'category_slug' => 'power-tools',
                'price' => 129.00,
                'old_price' => 159.00,
                'rating' => 4.9,
                'reviews' => 84,
                'badge' => 'Best seller',
                'stock' => 14,
                'image' => 'https://images.unsplash.com/photo-1504148455328-c376907d081c?auto=format&fit=crop&w=900&q=88',
                'description' => 'A balanced, job-ready drill with two speeds, LED work light, and an all-day 2.0Ah battery.',
                'features' => ['45 Nm max torque', '13 mm keyless chuck', 'Two-speed gearbox', 'Battery, charger, and case included'],
            ],
            [
                'slug' => 'professional-hand-tool-kit',
                'name' => 'Professional Hand Tool Kit',
                'category' => 'Hand Tools',
                'category_slug' => 'hand-tools',
                'price' => 89.00,
                'old_price' => null,
                'rating' => 4.8,
                'reviews' => 61,
                'badge' => 'Workshop pick',
                'stock' => 21,
                'image' => 'https://images.unsplash.com/photo-1530124566582-a618bc2615dc?auto=format&fit=crop&w=900&q=88',
                'description' => 'The everyday essentials for repairs, assembly, and maintenance in one rugged carry case.',
                'features' => ['72-piece set', 'Chrome vanadium steel', 'Non-slip comfort grips', 'Impact-resistant carry case'],
            ],
            [
                'slug' => 'laser-distance-measurer',
                'name' => 'Laser Distance Measurer',
                'category' => 'Measuring',
                'category_slug' => 'measuring',
                'price' => 54.00,
                'old_price' => 69.00,
                'rating' => 4.7,
                'reviews' => 39,
                'badge' => 'Save KSH 15',
                'stock' => 9,
                'image' => 'https://images.unsplash.com/photo-1581147036324-c1c89c2c8b5c?auto=format&fit=crop&w=900&q=88',
                'description' => 'Fast, reliable measurements with area, volume, and continuous measuring modes.',
                'features' => ['40 m measuring range', '±2 mm accuracy', 'Backlit display', 'Pocket-sized body'],
            ],
            [
                'slug' => 'compact-circular-saw',
                'name' => 'Compact Circular Saw',
                'category' => 'Power Tools',
                'category_slug' => 'power-tools',
                'price' => 118.00,
                'old_price' => null,
                'rating' => 4.8,
                'reviews' => 52,
                'badge' => 'Pro grade',
                'stock' => 7,
                'image' => 'https://images.unsplash.com/photo-1572981779307-38b8cabb2407?auto=format&fit=crop&w=900&q=88',
                'description' => 'A nimble 710W saw for clean straight cuts in timber, sheet goods, and trim.',
                'features' => ['115 mm blade', '0–45° bevel adjustment', 'Dust extraction port', 'Parallel guide included'],
            ],
            [
                'slug' => 'heavy-duty-adjustable-wrench',
                'name' => 'Heavy-Duty Adjustable Wrench',
                'category' => 'Hand Tools',
                'category_slug' => 'hand-tools',
                'price' => 26.00,
                'old_price' => 32.00,
                'rating' => 4.6,
                'reviews' => 45,
                'badge' => null,
                'stock' => 32,
                'image' => 'https://images.unsplash.com/photo-1580402427914-a6cc60d7d44f?auto=format&fit=crop&w=900&q=88',
                'description' => 'Wide-jaw versatility with a slim head that reaches fittings in tight spaces.',
                'features' => ['250 mm length', '34 mm jaw capacity', 'Laser-etched scale', 'Comfort-grip handle'],
            ],
            [
                'slug' => 'multi-surface-paint-kit',
                'name' => 'Multi-Surface Paint Kit',
                'category' => 'Painting',
                'category_slug' => 'painting',
                'price' => 38.00,
                'old_price' => null,
                'rating' => 4.7,
                'reviews' => 33,
                'badge' => 'Complete kit',
                'stock' => 18,
                'image' => 'https://images.unsplash.com/photo-1562259949-e8e7689d7828?auto=format&fit=crop&w=900&q=88',
                'description' => 'Everything needed for smooth walls, crisp edges, and a tidier painting day.',
                'features' => ['9-inch roller frame', 'Two roller sleeves', 'Angled trim brush', 'Tray and protective sheet'],
            ],
            [
                'slug' => 'digital-spirit-level',
                'name' => 'Digital Spirit Level',
                'category' => 'Measuring',
                'category_slug' => 'measuring',
                'price' => 72.00,
                'old_price' => null,
                'rating' => 4.9,
                'reviews' => 28,
                'badge' => 'New',
                'stock' => 11,
                'image' => 'https://images.unsplash.com/photo-1452860606245-08befc0ff44b?auto=format&fit=crop&w=900&q=88',
                'description' => 'A rugged digital level with clear angle readings for shelves, frames, and site work.',
                'features' => ['400 mm aluminium body', '0.1° display resolution', 'Magnetic base', 'Audio level indicator'],
            ],
            [
                'slug' => 'contractor-safety-pack',
                'name' => 'Contractor Safety Pack',
                'category' => 'Safety Gear',
                'category_slug' => 'safety-gear',
                'price' => 46.00,
                'old_price' => 58.00,
                'rating' => 4.8,
                'reviews' => 76,
                'badge' => 'Site essential',
                'stock' => 25,
                'image' => 'https://images.unsplash.com/photo-1504917595217-d4dc5ebe6122?auto=format&fit=crop&w=900&q=88',
                'description' => 'The core personal protection kit for home projects, workshops, and active job sites.',
                'features' => ['Vented safety helmet', 'Anti-fog safety glasses', 'Ear defenders', 'Cut-resistant work gloves'],
            ],
        ];
    }
}
