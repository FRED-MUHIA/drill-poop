@extends('layouts.app')

@section('title', App\Models\ContentBlock::get('home_meta_title', 'Drillpop Solutions | Starlink, CCTV, Access Control & Network Installation'))
@section('meta_description', App\Models\ContentBlock::get('home_meta_description', 'Book Drillpop Solutions for Starlink installation, CCTV, biometric access control, gate intercoms, TV mounting, internet extension, and network boosters.'))
@section('meta_image', App\Models\ContentBlock::imageUrl('home_hero_slide_1_image', asset('images/projects/hillside-starlink-installation.webp')))

@section('head')
    @php
        $firstHeroImage = App\Models\ContentBlock::imageUrl('home_hero_slide_1_image', asset('images/projects/hillside-starlink-installation.webp'));
    @endphp
    <link rel="preload" as="image" href="{{ $firstHeroImage }}" fetchpriority="high">
@endsection

@section('structured_data')
    @php
        $homeSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            'name' => App\Models\ContentBlock::get('site_name', 'Drillpop'),
            'url' => route('home'),
            'image' => App\Models\ContentBlock::imageUrl('home_hero_slide_1_image', asset('images/projects/hillside-starlink-installation.webp')),
            'logo' => App\Models\ContentBlock::imageUrl('logo_image', asset('images/drillpop-logo.svg')),
            'telephone' => App\Models\ContentBlock::get('site_phone', '0797 339764'),
            'email' => App\Models\ContentBlock::get('site_email', 'info@drillpop.co.ke'),
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => App\Models\ContentBlock::get('site_address', 'kijabe Streets, Norfolk Towers'),
            ],
            'areaServed' => App\Models\ContentBlock::get('site_service_area', 'kijabe Streets, Norfolk Towers'),
            'makesOffer' => ($services ?? collect())->map(fn ($service) => [
                '@type' => 'Offer',
                'itemOffered' => [
                    '@type' => 'Service',
                    'name' => $service->name,
                    'description' => $service->short_description,
                    'url' => route('services') . '#service-' . $service->slug,
                ],
            ])->values()->all(),
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($homeSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endsection

@section('content')
@php
    $phone = App\Models\ContentBlock::get('site_phone', '0797 339764');
    $heroSlides = [
        [
            'image' => App\Models\ContentBlock::imageUrl('home_hero_slide_1_image', asset('images/projects/hillside-starlink-installation.webp')),
            'alt' => App\Models\ContentBlock::get('home_hero_slide_1_alt', 'Starlink installation completed on a Kenyan rooftop'),
            'label' => App\Models\ContentBlock::get('home_hero_kicker', 'Drillpop installers · Nairobi & across Kenya'),
            'heading' => App\Models\ContentBlock::get('home_hero_title', 'Starlink, CCTV, WiFi & Security Installation in Kenya'),
            'description' => App\Models\ContentBlock::get('home_hero_text', 'One installation team for homes and businesses: clear quotations, neat finishing and a tested handover. Send your location and we’ll reply.'),
            'position' => 'center center',
            'origin' => 'center center',
        ],
        [
            'image' => App\Models\ContentBlock::imageUrl('home_hero_slide_2_image', asset('images/projects/service-biometric-access-control.webp')),
            'alt' => App\Models\ContentBlock::get('home_hero_slide_2_alt', 'Finger touching a biometric access control reader'),
            'label' => App\Models\ContentBlock::get('home_hero_slide_2_label', 'Biometric Access Control'),
            'heading' => App\Models\ContentBlock::get('home_hero_slide_2_title', 'Secure Entry With Biometric Access Control'),
            'description' => App\Models\ContentBlock::get('home_hero_slide_2_text', 'Install fingerprint, card, and PIN access systems for offices, apartments, gates, and controlled rooms.'),
            'position' => 'center center',
            'origin' => 'center center',
        ],
        [
            'image' => App\Models\ContentBlock::imageUrl('home_hero_slide_3_image', asset('images/projects/hero-cctv-installation.webp')),
            'alt' => App\Models\ContentBlock::get('home_hero_slide_3_alt', 'Technician installing a CCTV camera'),
            'label' => App\Models\ContentBlock::get('home_hero_slide_3_label', 'CCTV Installation'),
            'heading' => App\Models\ContentBlock::get('home_hero_slide_3_title', 'CCTV Cameras Installed for Clear Monitoring'),
            'description' => App\Models\ContentBlock::get('home_hero_slide_3_text', 'We position cameras, run cabling, connect recording systems, and configure viewing for reliable property monitoring.'),
            'position' => 'center center',
            'origin' => 'center center',
        ],
        [
            'image' => App\Models\ContentBlock::imageUrl('home_hero_slide_4_image', asset('images/projects/service-gate-intercom-system.webp')),
            'alt' => App\Models\ContentBlock::get('home_hero_slide_4_alt', 'Gate video intercom system at an entrance'),
            'label' => App\Models\ContentBlock::get('home_hero_slide_4_label', 'Gate Intercom Systems'),
            'heading' => App\Models\ContentBlock::get('home_hero_slide_4_title', 'Gate Intercom System Installation'),
            'description' => App\Models\ContentBlock::get('home_hero_slide_4_text', 'Gate audio and video intercom systems installed neatly for entrances and access points.'),
            'position' => 'center center',
            'origin' => 'center center',
        ],
        [
            'image' => App\Models\ContentBlock::imageUrl('home_hero_slide_5_image', asset('images/projects/service-tv-mounting-media-wall.webp')),
            'alt' => App\Models\ContentBlock::get('home_hero_slide_5_alt', 'Modern media wall prepared for TV mounting'),
            'label' => App\Models\ContentBlock::get('home_hero_slide_5_label', 'TV Mounting'),
            'heading' => App\Models\ContentBlock::get('home_hero_slide_5_title', 'Clean TV Mounting for Modern Walls'),
            'description' => App\Models\ContentBlock::get('home_hero_slide_5_text', 'We install brackets, align screens, and organize cables for clean TV setups in homes, offices, lounges, and workspaces.'),
            'position' => 'center center',
            'origin' => 'center center',
        ],
        [
            'image' => App\Models\ContentBlock::imageUrl('home_hero_slide_6_image', asset('images/projects/service-internet-extension.webp')),
            'alt' => App\Models\ContentBlock::get('home_hero_slide_6_alt', 'Ethernet cable connected to an internet port'),
            'label' => App\Models\ContentBlock::get('home_hero_slide_6_label', 'Internet Extension'),
            'heading' => App\Models\ContentBlock::get('home_hero_slide_6_title', 'Extend Internet Coverage Where You Need It'),
            'description' => App\Models\ContentBlock::get('home_hero_slide_6_text', 'Improve connectivity across rooms, offices, and outdoor spaces with neat cabling, router extension, and access point setup.'),
            'position' => 'center center',
            'origin' => 'center center',
        ],
        [
            'image' => App\Models\ContentBlock::imageUrl('home_hero_slide_7_image', asset('images/projects/service-network-boosters.webp')),
            'alt' => App\Models\ContentBlock::get('home_hero_slide_7_alt', 'Network cables connected to a switch'),
            'label' => App\Models\ContentBlock::get('home_hero_slide_7_label', 'Network Boosters'),
            'heading' => App\Models\ContentBlock::get('home_hero_slide_7_title', 'Stronger Network Coverage Across Your Property'),
            'description' => App\Models\ContentBlock::get('home_hero_slide_7_text', 'Fix weak signal zones with practical booster placement, network equipment setup, and tidy connectivity work.'),
            'position' => 'center center',
            'origin' => 'center center',
        ],
    ];

    $homepageProps = [
        'bookingAction' => route('bookings.store'),
        'csrfToken' => csrf_token(),
        'bookingSuccess' => session('booking_success'),
        'errors' => $errors->all(),
        'bookingServices' => $services->map(fn ($service) => ['id' => $service->id, 'name' => $service->name])->values(),
        'services' => $services->map(fn ($s) => [
            'icon' => $s->icon,
            'name' => $s->name,
            'description' => $s->short_description,
            'image' => $s->image_src,
            'url' => route('services.show', $s->slug),
        ])->values(),
        'projects' => $projects->map(fn ($p) => [
            'title' => $p->title,
            'category' => $p->location ?: App\Models\ContentBlock::get('projects_card_label', 'Drillpop Project'),
            'summary' => $p->summary,
            'image' => $p->image_src,
            'url' => route('projects'),
        ])->values(),
        'testimonials' => $testimonials->map(fn ($t) => [
            'name' => $t->customer_name,
            'role' => $t->customer_role,
            'message' => $t->message,
            'rating' => $t->rating,
            'avatar' => $t->avatar_url,
        ])->values(),
        'products' => $products->map(fn ($product) => [
            'slug' => $product['slug'],
            'name' => $product['name'],
            'category' => $product['category'],
            'price' => $product['price'],
            'image' => $product['image'],
            'url' => route('products.show', $product['slug']),
        ])->values(),
        'heroSlides' => $heroSlides,
        'site' => [
            'phone' => $phone,
            'phoneUrl' => 'tel:' . preg_replace('/[^0-9+]/', '', $phone),
            'whatsappUrl' => App\Models\ContentBlock::get('social_whatsapp_url', 'https://wa.me/254797339764'),
            'email' => App\Models\ContentBlock::get('site_email', 'info@drillpop.co.ke'),
            'serviceArea' => App\Models\ContentBlock::get('site_service_area', ''),
        ],
        'content' => $content->toArray(),
        'sectionVisibility' => $sectionVisibility->toArray(),
        'old' => [
            'full_name' => old('full_name', ''),
            'email' => old('email', ''),
            'phone' => old('phone', ''),
            'location' => old('location', ''),
            'service_id' => old('service_id', ''),
            'preferred_date' => old('preferred_date', ''),
            'preferred_time' => old('preferred_time', ''),
            'message' => old('message', ''),
        ],
    ];
@endphp

<div id="homepage-app"></div>
<script type="application/json" id="homepage-props">
    {!! json_encode($homepageProps, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}
</script>
@endsection
