@extends('layouts.app')

@section('content')
<main class="page-shell">
    <section class="page-hero compact" data-reveal>
        <div class="container page-hero-grid">
            <div>
                <span class="section-kicker light">Contact Us</span>
                <h1>Talk to the Drillpop team.</h1>
                <p>Call, email, or schedule a visit. We will help route your request to the right repair specialist.</p>
                <a class="primary-btn" href="{{ route('booking') }}">Request Service <i class="fa-regular fa-circle-right"></i></a>
            </div>
            <img src="https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=760&q=85" alt="Customer support team at work">
        </div>
    </section>

    <section class="page-section" data-reveal>
        <div class="container contact-page-grid">
            <article class="page-card contact-card">
                <i class="fa-solid fa-phone"></i>
                <h2>Call Us Today</h2>
                <p>1-800-456-7890</p>
            </article>
            <article class="page-card contact-card">
                <i class="fa-regular fa-envelope"></i>
                <h2>Email Us</h2>
                <p>info@drillpop.com</p>
            </article>
            <article class="page-card contact-card">
                <i class="fa-solid fa-location-dot"></i>
                <h2>Service Area</h2>
                <p>Northern Virginia, Washington DC, and Maryland</p>
            </article>
        </div>
    </section>
</main>
@endsection
