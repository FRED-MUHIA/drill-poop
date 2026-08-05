@extends('layouts.app')

@section('title', App\Models\ContentBlock::get('about_meta_title', 'About Drillpop Solutions | Security & Connectivity Installers'))
@section('meta_description', App\Models\ContentBlock::get('about_meta_description', 'Learn about Drillpop Solutions, a security and connectivity installation team for Starlink, CCTV, access control, intercoms, TV mounting, internet extension, and network boosters.'))
@section('meta_image', App\Models\ContentBlock::imageUrl('about_hero_image', asset('images/projects/hero-starlink-coastal-installation.webp')))

@section('content')
<main class="page-shell">
    @php
        $aboutServices = $services ?? collect();
    @endphp

    <section class="page-hero about-hero-enhanced" data-reveal>
        <div class="container page-hero-grid">
            <div class="about-hero-copy">
                <span class="section-kicker light">{{ App\Models\ContentBlock::get('about_hero_kicker') }}</span>
                <h1>{{ App\Models\ContentBlock::get('about_hero_title') }}</h1>
                <p>{{ App\Models\ContentBlock::get('about_hero_text') }}</p>
                <div class="about-hero-actions">
                    <a class="primary-btn" href="{{ route('booking') }}">{{ App\Models\ContentBlock::get('about_hero_btn') }} <i class="fa-regular fa-circle-right"></i></a>
                    <a class="secondary-btn light" href="{{ route('services') }}">View Services <i class="fa-solid fa-arrow-right"></i></a>
                </div>
                <div class="about-proof-pills" aria-label="Drillpop service strengths">
                    <span><i class="fa-solid fa-satellite-dish"></i> Starlink setup</span>
                    <span><i class="fa-solid fa-shield-halved"></i> Security systems</span>
                    <span><i class="fa-solid fa-wifi"></i> Network coverage</span>
                </div>
            </div>

            <div class="about-hero-collage" aria-label="Examples of Drillpop installation work">
                <figure class="about-collage-main">
                    <img src="{{ App\Models\ContentBlock::imageUrl('about_hero_image', asset('images/projects/hero-starlink-coastal-installation.webp')) }}" alt="Starlink installation on a rooftop">
                    <figcaption>Starlink installation</figcaption>
                </figure>
                <figure>
                    <img src="{{ App\Models\ContentBlock::imageUrl('about_hero_image_2', asset('images/projects/service-cctv-system.webp')) }}" alt="CCTV security system equipment">
                    <figcaption>CCTV systems</figcaption>
                </figure>
                <figure>
                    <img src="{{ App\Models\ContentBlock::imageUrl('about_hero_image_3', asset('images/projects/service-gate-intercom-system.webp')) }}" alt="Gate intercom system installed at an entrance">
                    <figcaption>Gate intercoms</figcaption>
                </figure>
                <figure>
                    <img src="{{ App\Models\ContentBlock::imageUrl('about_hero_image_4', asset('images/projects/service-tv-mounting-media-wall.webp')) }}" alt="Modern wall prepared for TV mounting">
                    <figcaption>TV mounting</figcaption>
                </figure>
            </div>
        </div>
    </section>

    @if($aboutServices->isNotEmpty())
        <section class="page-section about-services-proof" data-reveal>
            <div class="container">
                <div class="section-heading compact">
                    <span class="section-kicker">What We Install</span>
                    <h2>One team for stronger internet, safer access, and cleaner media setups.</h2>
                    <p>Drillpop focuses on practical systems that make homes, offices, apartments, and business spaces easier to connect, monitor, and use every day.</p>
                </div>
                <div class="about-service-proof-grid">
                    @foreach($aboutServices as $service)
                        <a class="about-service-proof-card" href="{{ route('services') }}#service-{{ $service->slug }}">
                            <span><i class="{{ $service->icon ?: 'fa-solid fa-network-wired' }}"></i></span>
                            <strong>{{ $service->name }}</strong>
                            <small>{{ $service->short_description }}</small>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="page-section" data-reveal>
        <div class="container split-feature">
            <div>
                <span class="section-kicker">{{ App\Models\ContentBlock::get('about_standard_kicker') }}</span>
                <h2>{{ App\Models\ContentBlock::get('about_standard_title') }}</h2>
                <p>{{ App\Models\ContentBlock::get('about_standard_text') }}</p>
            </div>
            <div class="page-card-grid">
                <article class="page-card"><i class="fa-solid fa-clipboard-check"></i><h3>{{ App\Models\ContentBlock::get('about_card_1_title') }}</h3><p>{{ App\Models\ContentBlock::get('about_card_1_text') }}</p></article>
                <article class="page-card"><i class="fa-solid fa-screwdriver-wrench"></i><h3>{{ App\Models\ContentBlock::get('about_card_2_title') }}</h3><p>{{ App\Models\ContentBlock::get('about_card_2_text') }}</p></article>
                <article class="page-card"><i class="fa-solid fa-ethernet"></i><h3>{{ App\Models\ContentBlock::get('about_card_3_title') }}</h3><p>{{ App\Models\ContentBlock::get('about_card_3_text') }}</p></article>
                <article class="page-card"><i class="fa-solid fa-headset"></i><h3>{{ App\Models\ContentBlock::get('about_card_4_title') }}</h3><p>{{ App\Models\ContentBlock::get('about_card_4_text') }}</p></article>
            </div>
        </div>
    </section>
</main>
@endsection
