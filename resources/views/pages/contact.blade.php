@extends('layouts.app')

@section('content')
<main class="page-shell">
    <section class="page-hero compact" data-reveal>
        <div class="container page-hero-grid">
            <div>
                <span class="section-kicker light">{{ App\Models\ContentBlock::get('contact_hero_kicker') }}</span>
                <h1>{{ App\Models\ContentBlock::get('contact_hero_title') }}</h1>
                <p>{{ App\Models\ContentBlock::get('contact_hero_text') }}</p>
                <a class="primary-btn" href="{{ route('booking') }}">{{ App\Models\ContentBlock::get('contact_hero_btn') }} <i class="fa-regular fa-circle-right"></i></a>
            </div>
            <img src="{{ App\Models\ContentBlock::imageUrl('contact_hero_image') }}" alt="Customer support team at work">
        </div>
    </section>

    <section class="page-section" data-reveal>
        <div class="container contact-page-grid">
            <article class="page-card contact-card">
                <i class="fa-solid fa-phone"></i>
                <h2>{{ App\Models\ContentBlock::get('contact_card_1_title') }}</h2>
                <p>{{ App\Models\ContentBlock::get('contact_card_1_value') }}</p>
            </article>
            <article class="page-card contact-card">
                <i class="fa-regular fa-envelope"></i>
                <h2>{{ App\Models\ContentBlock::get('contact_card_2_title') }}</h2>
                <p>{{ App\Models\ContentBlock::get('contact_card_2_value') }}</p>
            </article>
            <article class="page-card contact-card">
                <i class="fa-solid fa-location-dot"></i>
                <h2>{{ App\Models\ContentBlock::get('contact_card_3_title') }}</h2>
                <p>{{ App\Models\ContentBlock::get('contact_card_3_value') }}</p>
            </article>
        </div>
    </section>
</main>
@endsection
