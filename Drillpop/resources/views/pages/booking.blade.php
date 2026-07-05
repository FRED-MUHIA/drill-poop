@extends('layouts.app')

@section('content')
<main class="page-shell">
    <section class="page-hero compact" data-reveal>
        <div class="container page-hero-grid">
            <div>
                <span class="section-kicker light">Booking</span>
                <h1>Schedule a Drillpop appointment.</h1>
                <p>Tell us what needs attention and our team will call you to confirm timing, access, and service details.</p>
            </div>
            <img src="https://images.unsplash.com/photo-1581578731548-c64695cc6952?auto=format&fit=crop&w=760&q=85" alt="Cleaner preparing a home service visit">
        </div>
    </section>

    <section class="page-section" data-reveal>
        <div class="container booking-page-grid">
            <div class="booking-note">
                <span class="section-kicker">Fast Estimate</span>
                <h2>Help is on the way.</h2>
                <p>Use the form and include any useful details, such as fixture type, room, urgency, parking, or access notes.</p>
                <div class="contact-stack">
                    <span><i class="fa-solid fa-phone"></i> 1-800-456-7890</span>
                    <span><i class="fa-regular fa-envelope"></i> info@drillpop.com</span>
                    <span><i class="fa-solid fa-location-dot"></i> Northern Virginia, Washington DC, and Maryland</span>
                </div>
            </div>

            <aside class="appointment-panel page-form-panel" aria-label="Schedule an appointment">
                <h2><span>Schedule</span> an Appointment</h2>

                @if (session('booking_success'))
                    <div class="alert-success">{{ session('booking_success') }}</div>
                @endif

                <form action="{{ route('bookings.store') }}" method="POST" class="appointment-form">
                    @csrf
                    <input type="text" name="full_name" placeholder="Name:" value="{{ old('full_name') }}" required>
                    <input type="email" name="email" placeholder="Email:" value="{{ old('email') }}">
                    <input type="text" name="phone" placeholder="Phone:" value="{{ old('phone') }}" required>
                    <input type="text" name="location" placeholder="Address:" value="{{ old('location') }}" required>
                    <select name="service_id" aria-label="Select service" required>
                        <option value="">Select a service</option>
                        @foreach ($services as $service)
                            <option value="{{ $service->id }}" @selected((string) old('service_id') === (string) $service->id)>{{ $service->name }}</option>
                        @endforeach
                    </select>
                    <div class="form-row">
                        <input type="date" name="preferred_date" value="{{ old('preferred_date') }}" aria-label="Preferred date">
                        <select name="preferred_time" aria-label="Preferred time">
                            <option value="">Select time</option>
                            @foreach (['Morning', 'Afternoon', 'Evening'] as $time)
                                <option value="{{ $time }}" @selected(old('preferred_time') === $time)>{{ $time }}</option>
                            @endforeach
                        </select>
                    </div>
                    <textarea name="message" placeholder="Comments:">{{ old('message') }}</textarea>
                    <button type="submit">Make an Appointment</button>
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
