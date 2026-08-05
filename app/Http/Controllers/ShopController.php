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
                'slug' => 'biometric-access-control-kit',
                'name' => 'Biometric Access Control Kit',
                'category' => 'Access Control',
                'category_slug' => 'access-control',
                'price' => 129.00,
                'old_price' => 159.00,
                'rating' => 4.9,
                'reviews' => 84,
                'badge' => 'Access control',
                'stock' => 14,
                'image' => '/images/projects/network-power-equipment-setup.jpeg',
                'description' => 'Fingerprint and card access equipment for secure entry installations.',
                'features' => ['Fingerprint reader support', 'Card and PIN entry', 'Door lock relay ready', 'Suitable for office and apartment entries'],
            ],
            [
                'slug' => 'cctv-camera-installation-kit',
                'name' => 'CCTV Camera Installation Kit',
                'category' => 'CCTV',
                'category_slug' => 'cctv',
                'price' => 89.00,
                'old_price' => null,
                'rating' => 4.8,
                'reviews' => 61,
                'badge' => 'Security pick',
                'stock' => 21,
                'image' => '/images/projects/evening-roof-starlink-installation.jpeg',
                'description' => 'Core camera and cabling essentials for reliable CCTV installations.',
                'features' => ['Indoor and outdoor camera support', 'DVR/NVR compatible cabling', 'Mounting accessories', 'Clean monitoring setup'],
            ],
            [
                'slug' => 'gate-intercom-system-kit',
                'name' => 'Gate Intercom System Kit',
                'category' => 'Intercom Systems',
                'category_slug' => 'intercom-systems',
                'price' => 54.00,
                'old_price' => 69.00,
                'rating' => 4.7,
                'reviews' => 39,
                'badge' => 'Gate access',
                'stock' => 9,
                'image' => 'https://images.unsplash.com/photo-1581147036324-c1c89c2c8b5c?auto=format&fit=crop&w=900&q=88',
                'description' => 'Gate communication equipment for entrance audio or video intercom setup.',
                'features' => ['Audio/video intercom ready', 'Gate entrance mounting', 'Power and signal connection support', 'Clear visitor communication'],
            ],
            [
                'slug' => 'heavy-duty-tv-wall-mount',
                'name' => 'Heavy-Duty TV Wall Mount',
                'category' => 'TV Mounting',
                'category_slug' => 'tv-mounting',
                'price' => 118.00,
                'old_price' => null,
                'rating' => 4.8,
                'reviews' => 52,
                'badge' => 'TV mounting',
                'stock' => 7,
                'image' => '/images/projects/featured-tv-bracket-installation.jpeg',
                'description' => 'Strong wall bracket for clean and secure TV mounting installations.',
                'features' => ['Tilt and fixed mounting options', 'Cable routing support', 'Suitable for homes and offices', 'Clean wall finish'],
            ],
            [
                'slug' => 'internet-extension-cable-kit',
                'name' => 'Internet Extension Cable Kit',
                'category' => 'Internet Extension',
                'category_slug' => 'internet-extension',
                'price' => 26.00,
                'old_price' => 32.00,
                'rating' => 4.6,
                'reviews' => 45,
                'badge' => null,
                'stock' => 32,
                'image' => 'https://images.unsplash.com/photo-1580402427914-a6cc60d7d44f?auto=format&fit=crop&w=900&q=88',
                'description' => 'Networking cable and accessories for extending internet coverage across a property.',
                'features' => ['Ethernet extension support', 'Router and access point ready', 'Indoor cable routing', 'Improves room-to-room connectivity'],
            ],
            [
                'slug' => 'starlink-mounting-accessories',
                'name' => 'Starlink Mounting Accessories',
                'category' => 'Starlink Installation',
                'category_slug' => 'starlink-installation',
                'price' => 38.00,
                'old_price' => null,
                'rating' => 4.7,
                'reviews' => 33,
                'badge' => 'Starlink ready',
                'stock' => 18,
                'image' => '/images/projects/featured-starlink-chimney-installation.jpeg',
                'description' => 'Mounting accessories for stable Starlink dish placement and cable routing.',
                'features' => ['Roof and wall mounting support', 'Cable routing assistance', 'Open-sky positioning', 'Stable exterior installation'],
            ],
            [
                'slug' => 'network-booster-setup-kit',
                'name' => 'Network Booster Setup Kit',
                'category' => 'Network Boosters',
                'category_slug' => 'network-boosters',
                'price' => 72.00,
                'old_price' => null,
                'rating' => 4.9,
                'reviews' => 28,
                'badge' => 'Coverage boost',
                'stock' => 11,
                'image' => 'https://images.unsplash.com/photo-1452860606245-08befc0ff44b?auto=format&fit=crop&w=900&q=88',
                'description' => 'Equipment support for improving weak network coverage zones.',
                'features' => ['Signal extension support', 'Strategic placement ready', 'Home and office coverage', 'Works with network improvement setups'],
            ],
            [
                'slug' => 'installation-safety-pack',
                'name' => 'Installation Safety Pack',
                'category' => 'Installation Safety',
                'category_slug' => 'installation-safety',
                'price' => 46.00,
                'old_price' => 58.00,
                'rating' => 4.8,
                'reviews' => 76,
                'badge' => 'Site essential',
                'stock' => 25,
                'image' => 'https://images.unsplash.com/photo-1504917595217-d4dc5ebe6122?auto=format&fit=crop&w=900&q=88',
                'description' => 'Basic safety gear for technicians handling rooftop, mounting, and network installation work.',
                'features' => ['Reflective safety vest', 'Eye and ear protection', 'Work gloves', 'Useful for installation sites'],
            ],
        ];
    }
}
