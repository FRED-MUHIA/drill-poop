@extends('layouts.app')

@section('title', App\Models\ContentBlock::get('booking_meta_title', 'Book an Installation Visit | Drillpop Solutions'))
@section('meta_description', App\Models\ContentBlock::get('booking_meta_description', 'Schedule a Drillpop installation visit for Starlink, CCTV, biometric access control, gate intercoms, TV mounting, internet extension, or network booster work.'))
@section('meta_image', App\Models\ContentBlock::imageUrl('booking_hero_image', asset('images/projects/hero-tv-mounting-drilling.webp')))

@section('content')
<main class="page-shell">
    <section class="page-hero compact booking-hero-flow" data-reveal>
        <div class="container page-hero-grid">
            <div>
                <span class="section-kicker light">{{ App\Models\ContentBlock::get('booking_hero_kicker') }}</span>
                <h1>{{ App\Models\ContentBlock::get('booking_hero_title') }}</h1>
                <p>{{ App\Models\ContentBlock::get('booking_hero_text') }}</p>
            </div>
            <aside class="booking-hero-panel" aria-label="Booking process">
                <span><i class="fa-solid fa-list-check"></i> Choose service</span>
                <span><i class="fa-regular fa-calendar-check"></i> Pick your preferred time</span>
                <span><i class="fa-solid fa-phone-volume"></i> We confirm the visit</span>
                <a href="#booking-form">Start booking <i class="fa-solid fa-arrow-down"></i></a>
            </aside>
        </div>
    </section>

    <section class="page-section" data-reveal>
        <div class="container booking-page-grid">
            <div class="booking-note">
                <span class="section-kicker">{{ App\Models\ContentBlock::get('booking_note_kicker') }}</span>
                <h2>{{ App\Models\ContentBlock::get('booking_note_title') }}</h2>
                <p>{{ App\Models\ContentBlock::get('booking_note_text') }}</p>
                <div class="contact-stack">
                    <span><i class="fa-solid fa-phone"></i> {{ App\Models\ContentBlock::get('site_phone') }}</span>
                    <span><i class="fa-regular fa-envelope"></i> {{ App\Models\ContentBlock::get('site_email') }}</span>
                    <span><i class="fa-solid fa-location-dot"></i> {{ App\Models\ContentBlock::get('site_service_area') }}</span>
                </div>
            </div>

            <aside class="appointment-panel page-form-panel" id="booking-form" aria-label="Schedule an appointment">
                <h2><span>{{ App\Models\ContentBlock::get('booking_note_kicker') }}</span> {{ App\Models\ContentBlock::get('home_appointment_title', 'an Appointment') }}</h2>

                @if (session('booking_success'))
                    <div class="alert-success">{{ session('booking_success') }}</div>
                @endif

                <form action="{{ route('bookings.store') }}" method="POST" class="appointment-form">
                    @csrf
                    <input type="text" name="full_name" placeholder="{{ App\Models\ContentBlock::get('home_form_name_plh') }}" value="{{ old('full_name') }}" required>
                    <input type="email" name="email" placeholder="{{ App\Models\ContentBlock::get('home_form_email_plh') }}" value="{{ old('email') }}">
                    <input type="text" name="phone" placeholder="{{ App\Models\ContentBlock::get('home_form_phone_plh') }}" value="{{ old('phone') }}" required>
                    <input type="text" name="location" placeholder="{{ App\Models\ContentBlock::get('home_form_address_plh') }}" value="{{ old('location') }}" required>
                    <select name="service_id" aria-label="Select service" required>
                        <option value="">{{ App\Models\ContentBlock::get('home_form_service_plh', 'Select a service') }}</option>
                        @foreach ($services as $service)
                            <option value="{{ $service->id }}" @selected((string) old('service_id') === (string) $service->id)>{{ $service->name }}</option>
                        @endforeach
                    </select>
                    <div class="form-row">
                        <input type="date" name="preferred_date" value="{{ old('preferred_date') }}" aria-label="{{ App\Models\ContentBlock::get('home_form_date_label') }}">
                        <select name="preferred_time" aria-label="Preferred time">
                            <option value="">{{ App\Models\ContentBlock::get('home_form_time_plh') }}</option>
                            @foreach ([App\Models\ContentBlock::get('home_form_time_morning'), App\Models\ContentBlock::get('home_form_time_afternoon'), App\Models\ContentBlock::get('home_form_time_evening')] as $time)
                                <option value="{{ $time }}" @selected(old('preferred_time') === $time)>{{ $time }}</option>
                            @endforeach
                        </select>
                    </div>
                    <textarea name="message" placeholder="{{ App\Models\ContentBlock::get('home_form_comments_plh') }}">{{ old('message') }}</textarea>
                    <button type="submit">{{ App\Models\ContentBlock::get('home_form_submit') }}</button>
                </form>

                @if ($errors->any())
                    <ul class="error-list">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif
            </aside>
        </div>
    </section>
</main>
@endsection
