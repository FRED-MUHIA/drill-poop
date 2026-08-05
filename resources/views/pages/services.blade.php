@extends('layouts.app')

@section('title', App\Models\ContentBlock::get('services_meta_title', 'Installation Services | Starlink, CCTV, Access Control & Networks'))
@section('meta_description', App\Models\ContentBlock::get('services_meta_description', 'Explore Drillpop installation services including Starlink setup, CCTV installation, biometric access control, gate intercoms, TV mounting, internet extension, and network boosters.'))
@section('meta_image', App\Models\ContentBlock::imageUrl('services_hero_image', asset('images/projects/hero-starlink-coastal-installation.webp')))

@section('content')
<main class="page-shell">
    <section class="page-hero compact page-hero-tight services-hero-tight" data-reveal>
        <div class="container page-hero-grid">
            <div class="page-hero-copy">
                <span class="section-kicker light">{{ App\Models\ContentBlock::get('services_hero_kicker') }}</span>
                <h1>{{ App\Models\ContentBlock::get('services_hero_title') }}</h1>
                <p>{{ App\Models\ContentBlock::get('services_hero_text') }}</p>
            </div>
            <div class="page-hero-media-mosaic" aria-label="Drillpop service examples">
                <figure class="mosaic-main">
                    <img src="{{ App\Models\ContentBlock::imageUrl('services_hero_image', asset('images/projects/hero-starlink-coastal-installation.webp')) }}" alt="Starlink installation on a rooftop">
                    <figcaption>Starlink</figcaption>
                </figure>
                <figure>
                    <img src="{{ App\Models\ContentBlock::imageUrl('services_hero_image_2', asset('images/projects/service-biometric-access-control.webp')) }}" alt="Biometric access control reader">
                    <figcaption>Access control</figcaption>
                </figure>
                <figure>
                    <img src="{{ App\Models\ContentBlock::imageUrl('services_hero_image_3', asset('images/projects/hero-cctv-installation.webp')) }}" alt="CCTV camera installation">
                    <figcaption>CCTV</figcaption>
                </figure>
                <figure>
                    <img src="{{ App\Models\ContentBlock::imageUrl('services_hero_image_4', asset('images/projects/service-internet-extension.webp')) }}" alt="Internet extension cable connection">
                    <figcaption>Internet</figcaption>
                </figure>
            </div>
        </div>
    </section>

    <section class="page-section" data-reveal>
        <div class="container">
            <div class="page-card-grid services-page-grid">
                @forelse ($services as $service)
                    <article class="page-card service-page-card" id="service-{{ $service->slug }}">
                        @if($service->image_src)
                            <span class="service-page-image"><img src="{{ $service->image_src }}" alt="{{ $service->name }}" loading="lazy"></span>
                        @elseif($service->icon)
                            <i class="{{ $service->icon }}"></i>
                        @endif
                        <h3>{{ $service->name }}</h3>
                        <p>{{ $service->short_description }}</p>
                        <a href="{{ route('booking') }}">{{ App\Models\ContentBlock::get('nav_booking') }} <i class="fa-solid fa-arrow-right"></i></a>
                    </article>
                @empty
                    <p>{{ App\Models\ContentBlock::get('services_empty_text', 'No services available yet.') }}</p>
                @endforelse
            </div>
        </div>
    </section>
</main>
@endsection
