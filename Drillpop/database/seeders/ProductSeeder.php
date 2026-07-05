<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['18V Cordless Drill Driver', 'DP-DRL-18V', 'Power Tools', 129, 159, 14, 'Best seller', '/images/slides/shop-drill.png', ['45 Nm max torque', '13 mm keyless chuck', 'Two-speed gearbox', 'Battery, charger, and case included']],
            ['Professional Hand Tool Kit', 'DP-HTK-072', 'Hand Tools', 89, null, 21, 'Workshop pick', '/images/slides/shop-toolkit.png', ['72-piece set', 'Chrome vanadium steel', 'Non-slip comfort grips', 'Impact-resistant carry case']],
            ['Laser Distance Measurer', 'DP-LDM-040', 'Measuring', 54, 69, 9, 'Save $15', 'https://images.unsplash.com/photo-1581147036324-c1c89c2c8b5c?auto=format&fit=crop&w=900&q=88', ['40 m measuring range', '±2 mm accuracy', 'Backlit display', 'Pocket-sized body']],
            ['Compact Circular Saw', 'DP-SAW-710', 'Power Tools', 118, null, 7, 'Pro grade', 'https://images.unsplash.com/photo-1572981779307-38b8cabb2407?auto=format&fit=crop&w=900&q=88', ['115 mm blade', '0–45° bevel adjustment', 'Dust extraction port', 'Parallel guide included']],
            ['Heavy-Duty Adjustable Wrench', 'DP-WRN-250', 'Hand Tools', 26, 32, 32, null, 'https://images.unsplash.com/photo-1580402427914-a6cc60d7d44f?auto=format&fit=crop&w=900&q=88', ['250 mm length', '34 mm jaw capacity', 'Laser-etched scale', 'Comfort-grip handle']],
            ['Multi-Surface Paint Kit', 'DP-PNT-009', 'Painting', 38, null, 18, 'Complete kit', 'https://images.unsplash.com/photo-1562259949-e8e7689d7828?auto=format&fit=crop&w=900&q=88', ['9-inch roller frame', 'Two roller sleeves', 'Angled trim brush', 'Tray and protective sheet']],
            ['Digital Spirit Level', 'DP-LVL-400', 'Measuring', 72, null, 11, 'New', 'https://images.unsplash.com/photo-1452860606245-08befc0ff44b?auto=format&fit=crop&w=900&q=88', ['400 mm aluminium body', '0.1° display resolution', 'Magnetic base', 'Audio level indicator']],
            ['Contractor Safety Pack', 'DP-SFT-004', 'Safety Gear', 46, 58, 25, 'Site essential', 'https://images.unsplash.com/photo-1504917595217-d4dc5ebe6122?auto=format&fit=crop&w=900&q=88', ['Vented safety helmet', 'Anti-fog safety glasses', 'Ear defenders', 'Cut-resistant work gloves']],
        ];

        foreach ($products as $index => [$name, $sku, $category, $price, $oldPrice, $stock, $badge, $image, $features]) {
            Product::updateOrCreate(['sku' => $sku], [
                'name' => $name,
                'slug' => Str::slug($name),
                'category' => $category,
                'category_slug' => Str::slug($category),
                'description' => match ($sku) {
                    'DP-DRL-18V' => 'A balanced, job-ready drill with two speeds, LED work light, and an all-day 2.0Ah battery.',
                    'DP-HTK-072' => 'The everyday essentials for repairs, assembly, and maintenance in one rugged carry case.',
                    default => 'Professional-quality equipment selected by the Drillpop team for dependable everyday work.',
                },
                'price' => $price,
                'old_price' => $oldPrice,
                'stock' => $stock,
                'badge' => $badge,
                'image_url' => str_starts_with($image, 'http') ? $image : $image,
                'rating' => 4.8,
                'reviews' => 28 + ($index * 7),
                'features' => $features,
                'is_active' => true,
                'is_featured' => $index < 3,
            ]);
        }
    }
}
