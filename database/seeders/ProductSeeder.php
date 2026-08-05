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
            ['Biometric Access Control Kit', 'DP-DRL-18V', 'Access Control', 129, 159, 14, 'Access control', '/images/projects/network-power-equipment-setup.webp', 'Fingerprint and card access equipment for secure entry installations.', ['Fingerprint reader support', 'Card and PIN entry', 'Door lock relay ready', 'Suitable for office and apartment entries']],
            ['CCTV Camera Installation Kit', 'DP-HTK-072', 'CCTV', 89, null, 21, 'Security pick', '/images/projects/evening-roof-starlink-installation.webp', 'Core camera and cabling essentials for reliable CCTV installations.', ['Indoor and outdoor camera support', 'DVR/NVR compatible cabling', 'Mounting accessories', 'Clean monitoring setup']],
            ['Gate Intercom System Kit', 'DP-LDM-040', 'Intercom Systems', 54, 69, 9, 'Gate access', 'https://images.unsplash.com/photo-1581147036324-c1c89c2c8b5c?auto=format&fit=crop&w=900&q=88', 'Gate communication equipment for entrance audio or video intercom setup.', ['Audio/video intercom ready', 'Gate entrance mounting', 'Power and signal connection support', 'Clear visitor communication']],
            ['Heavy-Duty TV Wall Mount', 'DP-SAW-710', 'TV Mounting', 118, null, 7, 'TV mounting', '/images/projects/featured-tv-bracket-installation.webp', 'Strong wall bracket for clean and secure TV mounting installations.', ['Tilt and fixed mounting options', 'Cable routing support', 'Suitable for homes and offices', 'Clean wall finish']],
            ['Internet Extension Cable Kit', 'DP-WRN-250', 'Internet Extension', 26, 32, 32, null, 'https://images.unsplash.com/photo-1580402427914-a6cc60d7d44f?auto=format&fit=crop&w=900&q=88', 'Networking cable and accessories for extending internet coverage across a property.', ['Ethernet extension support', 'Router and access point ready', 'Indoor cable routing', 'Improves room-to-room connectivity']],
            ['Starlink Mounting Accessories', 'DP-PNT-009', 'Starlink Installation', 38, null, 18, 'Starlink ready', '/images/projects/featured-starlink-chimney-installation.webp', 'Mounting accessories for stable Starlink dish placement and cable routing.', ['Roof and wall mounting support', 'Cable routing assistance', 'Open-sky positioning', 'Stable exterior installation']],
            ['Network Booster Setup Kit', 'DP-LVL-400', 'Network Boosters', 72, null, 11, 'Coverage boost', 'https://images.unsplash.com/photo-1452860606245-08befc0ff44b?auto=format&fit=crop&w=900&q=88', 'Equipment support for improving weak network coverage zones.', ['Signal extension support', 'Strategic placement ready', 'Home and office coverage', 'Works with network improvement setups']],
            ['Installation Safety Pack', 'DP-SFT-004', 'Installation Safety', 46, 58, 25, 'Site essential', 'https://images.unsplash.com/photo-1504917595217-d4dc5ebe6122?auto=format&fit=crop&w=900&q=88', 'Basic safety gear for technicians handling rooftop, mounting, and network installation work.', ['Reflective safety vest', 'Eye and ear protection', 'Work gloves', 'Useful for installation sites']],
        ];

        foreach ($products as $index => [$name, $sku, $category, $price, $oldPrice, $stock, $badge, $image, $description, $features]) {
            Product::updateOrCreate(['sku' => $sku], [
                'name' => $name,
                'slug' => Str::slug($name),
                'category' => $category,
                'category_slug' => Str::slug($category),
                'description' => $description,
                'price' => $price,
                'old_price' => $oldPrice,
                'stock' => $stock,
                'badge' => $badge,
                'image_url' => $image,
                'rating' => 4.8,
                'reviews' => 28 + ($index * 7),
                'features' => $features,
                'is_active' => true,
                'is_featured' => $index < 3,
            ]);
        }
    }
}
