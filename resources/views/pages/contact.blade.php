@extends('layouts.app')

@section('title', App\Models\ContentBlock::get('contact_meta_title', 'Contact Drillpop Solutions | Installation Support'))
@section('meta_description', App\Models\ContentBlock::get('contact_meta_description', 'Contact Drillpop Solutions for Starlink, CCTV, access control, intercom, TV mounting, internet extension, and network booster installation support in kijabe Streets, Norfolk Towers.'))
@section('meta_image', App\Models\ContentBlock::imageUrl('contact_hero_image', asset('images/projects/network-power-equipment-setup.webp')))

@section('content')
<main class="page-shell">
    <section class="page-hero compact contact-hero-direct" data-reveal>
        <div class="container page-hero-grid">
            <div>
                <span class="section-kicker light">{{ App\Models\ContentBlock::get('contact_hero_kicker') }}</span>
                <h1>{{ App\Models\ContentBlock::get('contact_hero_title') }}</h1>
                <p>{{ App\Models\ContentBlock::get('contact_hero_text') }}</p>
                <a class="primary-btn" href="{{ route('booking') }}">{{ App\Models\ContentBlock::get('contact_hero_btn') }} <i class="fa-regular fa-circle-right"></i></a>
            </div>
            <aside class="contact-hero-panel" aria-label="Drillpop contact information">
                <a href="tel:{{ preg_replace('/\s+/', '', App\Models\ContentBlock::get('site_phone')) }}">
                    <i class="fa-solid fa-phone"></i>
                    <span>Call Us</span>
                    <strong>{{ App\Models\ContentBlock::get('site_phone') }}</strong>
                </a>
                <a href="mailto:{{ App\Models\ContentBlock::get('site_email') }}">
                    <i class="fa-regular fa-envelope"></i>
                    <span>Email Us</span>
                    <strong>{{ App\Models\ContentBlock::get('site_email') }}</strong>
                </a>
                <div>
                    <i class="fa-solid fa-location-dot"></i>
                    <span>Find Us</span>
                    <strong>{{ App\Models\ContentBlock::get('site_service_area') }}</strong>
                </div>
            </aside>
        </div>
    </section>

    <section class="page-section" data-reveal>
        <div class="container contact-help-grid">
            <article class="page-card contact-card">
                <i class="fa-solid fa-satellite-dish"></i>
                <h2>{{ App\Models\ContentBlock::get('contact_card_1_title') }}</h2>
                <p>{{ App\Models\ContentBlock::get('contact_card_1_value') }}</p>
            </article>
            <article class="page-card contact-card">
                <i class="fa-solid fa-location-crosshairs"></i>
                <h2>{{ App\Models\ContentBlock::get('contact_card_2_title') }}</h2>
                <p>{{ App\Models\ContentBlock::get('contact_card_2_value') }}</p>
            </article>
            <article class="page-card contact-card">
                <i class="fa-regular fa-clock"></i>
                <h2>{{ App\Models\ContentBlock::get('contact_card_3_title') }}</h2>
                <p>{{ App\Models\ContentBlock::get('contact_card_3_value') }}</p>
            </article>
        </div>
    </section>
</main>
@endsection
