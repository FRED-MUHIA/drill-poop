@extends('layouts.app')

@section('content')
@php
    $homepageProps = [
        'bookingAction' => route('bookings.store'),
        'csrfToken' => csrf_token(),
        'bookingSuccess' => session('booking_success'),
        'errors' => $errors->all(),
        'bookingServices' => $services->map(fn ($service) => ['id' => $service->id, 'name' => $service->name])->values(),
        'services' => $services->map(fn ($s) => ['icon' => $s->icon, 'title' => [$s->name]]),
        'testimonials' => $testimonials->map(fn ($t) => ['name' => $t->customer_name, 'role' => $t->customer_role, 'message' => $t->message, 'rating' => $t->rating]),
        'heroSlides' => [
            ['image' => App\Models\ContentBlock::imageUrl('home_hero_slide_1_image', asset('images/slides/home-electrician.png')), 'alt' => App\Models\ContentBlock::get('home_hero_slide_1_alt', 'Electrician ready for a home service visit')],
            ['image' => App\Models\ContentBlock::imageUrl('home_hero_slide_2_image', asset('images/slides/home-painter.png')), 'alt' => App\Models\ContentBlock::get('home_hero_slide_2_alt', 'Professional painter working in a home')],
            ['image' => App\Models\ContentBlock::imageUrl('home_hero_slide_3_image', asset('images/slides/home-technician.png')), 'alt' => App\Models\ContentBlock::get('home_hero_slide_3_alt', 'Home maintenance technician at work')],
        ],
        'content' => $content->toArray(),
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
