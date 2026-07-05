<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class WebsiteContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                'name' => 'Emergency Plumbing',
                'short_description' => '24/7 urgent pipe burst and leak repairs.',
                'description' => 'Rapid response plumbing experts available day and night for urgent water leaks, broken valves, and flood prevention.',
                'icon' => 'fa-solid fa-wrench',
                'image_url' => 'https://images.unsplash.com/photo-1581578731548-c64695cc6952?auto=format&fit=crop&w=900&q=80',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Drain Cleaning',
                'short_description' => 'Fast unclogging for kitchens, baths, and main lines.',
                'description' => 'High-performance drain clearing service using modern equipment for stubborn clogs and recurring blockage issues.',
                'icon' => 'fa-solid fa-faucet-drip',
                'image_url' => 'https://images.unsplash.com/photo-1621905251918-48416bd8575a?auto=format&fit=crop&w=900&q=80',
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Water Heater Service',
                'short_description' => 'Installations, maintenance, and energy upgrades.',
                'description' => 'From tank replacement to thermostat repairs, we keep your hot water system reliable and efficient.',
                'icon' => 'fa-solid fa-fire-flame-curved',
                'image_url' => 'https://images.unsplash.com/photo-1617098474202-0d0d7f60a7fb?auto=format&fit=crop&w=900&q=80',
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Bathroom Renovation',
                'short_description' => 'Modern fixtures, leak-proof piping, and clean finish.',
                'description' => 'Complete bathroom plumbing renovation with durable fittings, pressure-balanced lines, and premium installation standards.',
                'icon' => 'fa-solid fa-shower',
                'image_url' => 'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=900&q=80',
                'is_featured' => false,
                'sort_order' => 4,
            ],
            [
                'name' => 'Kitchen Plumbing',
                'short_description' => 'Sink fitting, garbage disposal, and line upgrades.',
                'description' => 'Precision installation for kitchen sinks, dishwashers, and water lines to ensure smooth daily performance.',
                'icon' => 'fa-solid fa-sink',
                'image_url' => 'https://images.unsplash.com/photo-1556911220-bff31c812dba?auto=format&fit=crop&w=900&q=80',
                'is_featured' => false,
                'sort_order' => 5,
            ],
            [
                'name' => 'Leak Detection',
                'short_description' => 'Non-invasive inspection and pressure diagnostics.',
                'description' => 'Professional leak location service that minimizes wall or floor damage while finding hidden water issues quickly.',
                'icon' => 'fa-solid fa-magnifying-glass',
                'image_url' => 'https://images.unsplash.com/photo-1565688534245-05d6b5be184a?auto=format&fit=crop&w=900&q=80',
                'is_featured' => false,
                'sort_order' => 6,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['slug' => Str::slug($service['name'])],
                $service + ['slug' => Str::slug($service['name'])]
            );
        }

        $projects = [
            [
                'title' => 'Riverside Apartment Pipe Retrofit',
                'location' => 'Westlands, Nairobi',
                'completed_at' => '2026-02-11',
                'summary' => 'Replaced aging galvanized pipes with high-flow PPR system for 64 apartments.',
                'image_url' => 'https://images.unsplash.com/photo-1600585154363-67eb9e2e2099?auto=format&fit=crop&w=900&q=80',
                'budget' => '$12,400',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Commercial Kitchen Drain Upgrade',
                'location' => 'Upper Hill, Nairobi',
                'completed_at' => '2026-01-22',
                'summary' => 'Installed grease-trap compliant drainage with anti-backflow protection.',
                'image_url' => 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=900&q=80',
                'budget' => '$8,900',
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Family Villa Solar Water Heater Setup',
                'location' => 'Karen, Nairobi',
                'completed_at' => '2025-12-09',
                'summary' => 'Hybrid hot water system with solar pre-heating and insulated circulation lines.',
                'image_url' => 'https://images.unsplash.com/photo-1484154218962-a197022b5858?auto=format&fit=crop&w=900&q=80',
                'budget' => '$6,100',
                'is_featured' => false,
                'sort_order' => 3,
            ],
            [
                'title' => 'Townhouse Bathroom Remodeling',
                'location' => 'Lavington, Nairobi',
                'completed_at' => '2025-11-28',
                'summary' => 'New concealed piping, pressure-balancing valves, and premium finishing fixtures.',
                'image_url' => 'https://images.unsplash.com/photo-1600210492493-0946911123ea?auto=format&fit=crop&w=900&q=80',
                'budget' => '$9,450',
                'is_featured' => false,
                'sort_order' => 4,
            ],
        ];

        foreach ($projects as $project) {
            Project::updateOrCreate(
                ['title' => $project['title']],
                $project
            );
        }

        $testimonials = [
            [
                'customer_name' => 'Melissa Walker',
                'customer_role' => 'Property Manager',
                'message' => 'They arrived in under 40 minutes and fixed a major leak before tenants were affected. Excellent communication from start to finish.',
                'rating' => 5,
                'avatar_url' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=300&q=80',
                'sort_order' => 1,
            ],
            [
                'customer_name' => 'Daniel Otieno',
                'customer_role' => 'Restaurant Owner',
                'message' => 'Our drain problem was solved in one visit. Clean workmanship and clear pricing. We now use them for all scheduled maintenance.',
                'rating' => 5,
                'avatar_url' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=300&q=80',
                'sort_order' => 2,
            ],
            [
                'customer_name' => 'Sarah Kimani',
                'customer_role' => 'Home Owner',
                'message' => 'The team redesigned our entire bathroom plumbing setup and everything works perfectly. Very professional and respectful crew.',
                'rating' => 5,
                'avatar_url' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=300&q=80',
                'sort_order' => 3,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::updateOrCreate(
                ['customer_name' => $testimonial['customer_name']],
                $testimonial
            );
        }
    }
}
