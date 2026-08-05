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
                'name' => 'Starlink Installation',
                'short_description' => 'Starlink mounting, positioning, cabling, and setup support.',
                'description' => 'Starlink installation for homes and businesses, including mounting, cable routing, alignment, and connection support.',
                'icon' => 'fa-solid fa-satellite-dish',
                'image_url' => '/images/projects/hero-starlink-coastal-installation.webp',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Biometric Access Control Installation',
                'short_description' => 'Fingerprint, card, and smart access setup for secure entry points.',
                'description' => 'Professional installation of biometric access control systems for offices, apartments, gates, and controlled rooms.',
                'icon' => 'fa-solid fa-fingerprint',
                'image_url' => '/images/projects/service-biometric-access-control.webp',
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'CCTV Installation',
                'short_description' => 'Security camera installation for homes, offices, and compounds.',
                'description' => 'CCTV camera setup, positioning, cabling, DVR/NVR connection, and viewing configuration for reliable monitoring.',
                'icon' => 'fa-solid fa-video',
                'image_url' => '/images/projects/service-cctv-system.webp',
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Gate Intercom System Installation',
                'short_description' => 'Gate audio and video intercom systems installed neatly.',
                'description' => 'Intercom installation for gates and entrances, including wiring, device mounting, and connection checks.',
                'icon' => 'fa-solid fa-phone-volume',
                'image_url' => '/images/projects/service-gate-intercom-system.webp',
                'is_featured' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'TV Mounting',
                'short_description' => 'Wall-mounted TV setup with clean alignment and cable handling.',
                'description' => 'TV bracket installation, wall mounting, alignment, and basic cable organization for homes and offices.',
                'icon' => 'fa-solid fa-tv',
                'image_url' => '/images/projects/service-tv-mounting-media-wall.webp',
                'is_featured' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'Internet Extension',
                'short_description' => 'Extend internet coverage to rooms, offices, and outdoor spaces.',
                'description' => 'Network cabling, router extension, and coverage improvements for stronger internet access across your property.',
                'icon' => 'fa-solid fa-wifi',
                'image_url' => '/images/projects/service-internet-extension.webp',
                'is_featured' => true,
                'sort_order' => 6,
            ],
            [
                'name' => 'Network Boosters Installation',
                'short_description' => 'Improve weak signal areas with practical booster placement.',
                'description' => 'Network booster installation and positioning to improve connectivity in low-signal areas around your property.',
                'icon' => 'fa-solid fa-tower-broadcast',
                'image_url' => '/images/projects/service-network-boosters.webp',
                'is_featured' => true,
                'sort_order' => 7,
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
                'title' => 'Chimney-Mounted Starlink Installation',
                'location' => 'Starlink Installation',
                'completed_at' => null,
                'summary' => 'Starlink dish mounted securely on a chimney area with clear sky positioning.',
                'image_url' => '/images/projects/featured-starlink-chimney-installation.webp',
                'budget' => null,
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Coastal Starlink Installation',
                'location' => 'Starlink Installation',
                'completed_at' => null,
                'summary' => 'Starlink installation completed on a coastal property with careful rooftop positioning.',
                'image_url' => '/images/projects/coastal-starlink-installation.webp',
                'budget' => null,
                'is_featured' => false,
                'sort_order' => 2,
            ],
            [
                'title' => 'Residential Roof Starlink Mount',
                'location' => 'Starlink Installation',
                'completed_at' => null,
                'summary' => 'Roof-mounted Starlink dish installation for a residential property.',
                'image_url' => '/images/projects/residential-roof-starlink-mount.webp',
                'budget' => null,
                'is_featured' => false,
                'sort_order' => 3,
            ],
            [
                'title' => 'Completed Residential Starlink Setup',
                'location' => 'Starlink Installation',
                'completed_at' => null,
                'summary' => 'Completed Starlink setup on a pitched roof with a clean exterior finish.',
                'image_url' => '/images/projects/residential-starlink-installation-complete.webp',
                'budget' => null,
                'is_featured' => false,
                'sort_order' => 4,
            ],
            [
                'title' => 'Hillside Starlink Installation',
                'location' => 'Starlink Installation',
                'completed_at' => null,
                'summary' => 'Starlink dish installed on a sloped rooftop area with open-sky positioning.',
                'image_url' => '/images/projects/hillside-starlink-installation.webp',
                'budget' => null,
                'is_featured' => false,
                'sort_order' => 5,
            ],
            [
                'title' => 'Chimney-Mounted Starlink Dish',
                'location' => 'Starlink Installation',
                'completed_at' => null,
                'summary' => 'Starlink dish mounted securely on a rooftop chimney structure.',
                'image_url' => '/images/projects/chimney-mounted-starlink-dish.webp',
                'budget' => null,
                'is_featured' => false,
                'sort_order' => 6,
            ],
            [
                'title' => 'Evening Roof Starlink Completion',
                'location' => 'Starlink Installation',
                'completed_at' => null,
                'summary' => 'Completed Starlink installation shown after exterior setup and alignment.',
                'image_url' => '/images/projects/evening-roof-starlink-installation.webp',
                'budget' => null,
                'is_featured' => false,
                'sort_order' => 7,
            ],
            [
                'title' => 'Network and Power Equipment Setup',
                'location' => 'Network Installation',
                'completed_at' => null,
                'summary' => 'Technician working on connected power and network equipment.',
                'image_url' => '/images/projects/network-power-equipment-setup.webp',
                'budget' => null,
                'is_featured' => false,
                'sort_order' => 8,
            ],
            [
                'title' => 'TV Wall Bracket Preparation',
                'location' => 'TV Mounting',
                'completed_at' => null,
                'summary' => 'Wall drilling and bracket preparation before mounting a television securely.',
                'image_url' => '/images/projects/tv-mounting-wall-drilling.webp',
                'budget' => null,
                'is_featured' => false,
                'sort_order' => 9,
            ],
            [
                'title' => 'Large TV Wall Mounting',
                'location' => 'TV Mounting',
                'completed_at' => null,
                'summary' => 'Large-screen TV mounted and aligned in a living room with tools and cabling prepared.',
                'image_url' => '/images/projects/large-tv-wall-mounting.webp',
                'budget' => null,
                'is_featured' => true,
                'sort_order' => 10,
            ],
            [
                'title' => 'Adjustable TV Bracket Installation',
                'location' => 'TV Mounting',
                'completed_at' => null,
                'summary' => 'Adjustable wall bracket installed with careful positioning for a clean TV setup.',
                'image_url' => '/images/projects/featured-tv-bracket-installation.webp',
                'budget' => null,
                'is_featured' => false,
                'sort_order' => 11,
            ],
            [
                'title' => 'Completed Smart TV Mounting',
                'location' => 'TV Mounting',
                'completed_at' => null,
                'summary' => 'Completed TV mounting setup with screen connected and checked after installation.',
                'image_url' => '/images/projects/completed-tv-mounting-setup.webp',
                'budget' => null,
                'is_featured' => false,
                'sort_order' => 12,
            ],
        ];

        foreach ($projects as $project) {
            Project::updateOrCreate(
                ['sort_order' => $project['sort_order']],
                $project
            );
        }

        $testimonials = [
            [
                'customer_name' => 'Melissa Walker',
                'customer_role' => 'Property Manager',
                'message' => 'They installed our access control system neatly and explained how the team should manage entry permissions. Excellent communication from start to finish.',
                'rating' => 5,
                'avatar_url' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=300&q=80',
                'sort_order' => 1,
            ],
            [
                'customer_name' => 'Daniel Otieno',
                'customer_role' => 'Restaurant Owner',
                'message' => 'Our CCTV and gate intercom setup was completed in one visit. Clean workmanship, clear pricing, and reliable follow-up support.',
                'rating' => 5,
                'avatar_url' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=300&q=80',
                'sort_order' => 2,
            ],
            [
                'customer_name' => 'Sarah Kimani',
                'customer_role' => 'Home Owner',
                'message' => 'The Starlink and network booster installation improved coverage across the property. Very professional and respectful crew.',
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
