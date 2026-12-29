@extends('layouts.app')

@php
    $serviceName = $service->name;
    $phone = App\Models\ContentBlock::get('site_phone', '0797 339764');
    $phoneLink = 'tel:' . preg_replace('/[^0-9+]/', '', $phone);
    $whatsappUrl = App\Models\ContentBlock::get('social_whatsapp_url', 'https://wa.me/254797339764');
    $serviceDescription = trim($service->description ?: $service->short_description);
    $serviceIntro = \Illuminate\Support\Str::limit(trim($service->short_description ?: $service->description), 220);
    $included = [
        'A clear check of your site and requirements',
        'A written labour and materials quote before work starts',
        'Neat installation and setup for your property',
        'Testing and a practical handover when the work is complete',
    ];
    $steps = [
        ['Share the details', 'Tell us your location, the service you need and any equipment you already have.'],
        ['Site check', 'We confirm access, measurements and the right installation approach for your property.'],
        ['Clear quotation', 'You receive the labour and materials scope before you decide to proceed.'],
        ['Book a visit', 'We agree a convenient date and prepare the tools and equipment for the work.'],
        ['Installation', 'Our technician completes the agreed work and keeps the site tidy.'],
        ['Testing and handover', 'We check the installation with you and explain the finished setup.'],
        ['Follow-up support', 'Contact the team if you need help after the installation.'],
    ];
    $audiences = [
        ['Homes and estates', 'Practical installations for houses, apartments and residential developments.'],
        ['Offices and shops', 'Reliable setups for customer areas, workspaces and back-office operations.'],
        ['Schools and institutions', 'Installation support planned around your buildings and day-to-day use.'],
        ['Farms and remote sites', 'Equipment and coverage planned for sites outside the main town centres.'],
    ];
    $faqs = [
        ['How much does ' . strtolower($serviceName) . ' cost?', 'The price depends on your location, site conditions, materials and the work required. We confirm the scope and send a clear quote before work starts.'],
        ['Do you serve areas outside Nairobi?', 'Yes. We serve Nairobi and other towns across Kenya. Share your location so we can confirm availability and any travel costs.'],
        ['Can you work with equipment I already own?', 'In most cases, yes. Tell us what you have and share a photo or model details so we can check compatibility before the visit.'],
        ['How long will the installation take?', 'Timing depends on the site and the agreed scope. We give you an estimate after reviewing the work and confirm the visit window with you.'],
    ];
@endphp

@section('title', $serviceName . ' in Kenya | Drillpop Solutions')
@section('meta_description', $service->short_description . ' Get a clear installation quote from Drillpop Solutions.')
@section('meta_image', $service->image_src ?: asset('images/projects/hero-starlink-coastal-installation.webp'))

@section('content')
<main id="main-content" class="service-detail-page">
    <section class="service-detail-hero">
        <div class="container">
            <div class="service-detail-banner">
                <div class="service-detail-banner-copy">
                    <span class="service-detail-eyebrow">{{ strtoupper($serviceName) }} — NAIROBI & ACROSS KENYA</span>
                    <h1>{{ $serviceName }} in Kenya, Done Properly</h1>
                    <p>{{ $serviceIntro }}</p>
                    <div class="service-detail-actions">
                        <a class="service-action-light" href="#service-pricing">Get a {{ $serviceName }} Quote</a>
                        <a class="service-action-green" href="{{ $whatsappUrl }}" target="_blank" rel="noopener">WhatsApp Drillpop</a>
                        <a class="service-action-light" href="{{ $phoneLink }}">Call {{ $phone }}</a>
                    </div>
                    <div class="service-detail-highlights" aria-label="Service highlights">
                        <span>Nairobi and across Kenya</span>
                        <span>Clear quote before work</span>
                        <span>Tested handover</span>
                    </div>
                </div>
                @if($service->image_src)
                    <div class="service-detail-banner-image">
                        <img src="{{ $service->image_src }}" alt="{{ $serviceName }} by Drillpop Solutions">
                    </div>
                @endif
            </div>
        </div>
    </section>

    @if($serviceDescription !== $serviceIntro)
        <section class="service-detail-intro-section">
            <div class="container">
                <div class="service-detail-intro-card">
                    <span class="service-detail-tag">ABOUT THE SERVICE</span>
                    <h2>What to expect from {{ $serviceName }}</h2>
                    <p>{{ $serviceDescription }}</p>
                </div>
            </div>
        </section>
    @endif

    <section class="service-detail-section" id="service-pricing">
        <div class="container">
            <div class="service-detail-heading">
                <span class="service-detail-tag">SERVICE PRICING</span>
                <h2>{{ $serviceName }} Quote and Inclusions</h2>
                <p>Every site is different. We confirm the work and send your quote before the installation begins.</p>
            </div>
            <div class="service-detail-two-col">
                <article class="service-detail-panel">
                    <h3>What your quote covers</h3>
                    <ul class="service-check-list">
                        @foreach($included as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                    <p class="service-detail-note">Equipment, extra materials and travel are listed separately where they apply.</p>
                    <div class="service-detail-actions">
                        <a class="service-action-blue" href="{{ route('booking') }}">Request a Quote</a>
                        <a class="service-action-green" href="{{ $whatsappUrl }}" target="_blank" rel="noopener">Ask on WhatsApp</a>
                    </div>
                </article>
                <article class="service-detail-panel">
                    <h3>Why clients book Drillpop</h3>
                    <div class="service-reason-grid">
                        <div><strong>Clear quotation</strong><span>Understand the work and costs before confirming.</span></div>
                        <div><strong>Neat finishing</strong><span>Careful mounting, routing and tidy handover.</span></div>
                        <div><strong>Tested setup</strong><span>We check the installed equipment before we leave.</span></div>
                        <div><strong>After-service support</strong><span>Reach the team if you need help after the visit.</span></div>
                    </div>
                    <p class="service-detail-note">Areas: Nairobi and towns across Kenya. Ask us about your location.</p>
                </article>
            </div>
        </div>
    </section>

    @if($projects->isNotEmpty())
        <section class="service-detail-section service-detail-muted">
            <div class="container">
                <div class="service-detail-heading">
                    <span class="service-detail-tag">REAL PROJECT PHOTOS</span>
                    <h2>Recent Drillpop Installations</h2>
                    <p>Examples of installation work completed by our team.</p>
                </div>
                <div class="service-detail-project-grid">
                    @foreach($projects as $project)
                        @if($project->image_src)
                            <a class="service-detail-project" href="{{ route('projects') }}">
                                <img src="{{ $project->image_src }}" alt="{{ $project->title }}" loading="lazy">
                                <strong>{{ $project->title }}</strong>
                                <span>{{ $project->location ?: 'Drillpop installation project' }}</span>
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="service-detail-section">
        <div class="container">
            <div class="service-detail-heading">
                <span class="service-detail-tag">OUR INSTALLATION PROCESS</span>
                <h2>How We Complete Your {{ $serviceName }} Work</h2>
                <p>From the first message to final testing, you know what happens next.</p>
            </div>
            <div class="service-process-grid">
                @foreach($steps as $index => [$title, $description])
                    <article><span>{{ $index + 1 }}.</span><h3>{{ $title }}</h3><p>{{ $description }}</p></article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="service-detail-section service-detail-muted">
        <div class="container service-prep-grid">
            <article class="service-detail-panel service-prep-panel">
                @if($service->image_src)
                    <img src="{{ $service->image_src }}" alt="{{ $serviceName }}" loading="lazy">
                @endif
                <h2>What to prepare before we visit</h2>
                <ul class="service-arrow-list">
                    <li>Share your location and a short description of the work.</li>
                    <li>Send photos of the site or existing equipment if available.</li>
                    <li>Let us know about access, power and any timing restrictions.</li>
                    <li>Tell us if you have already bought equipment or materials.</li>
                </ul>
            </article>
            <article class="service-detail-panel">
                <span class="service-detail-tag">HOW OUR PRICING WORKS</span>
                <h2>A clear quote before work starts</h2>
                <p>Cost depends on the service scope, property layout, equipment and materials required. We review the details, explain any site visit needs and send a clear quote for approval.</p>
                <ul class="service-check-list">
                    <li>Labour and materials are itemized where applicable</li>
                    <li>Any additional work is discussed before it is done</li>
                    <li>You can ask questions before confirming the booking</li>
                </ul>
                <div class="service-detail-actions">
                    <a class="service-action-blue" href="{{ route('booking') }}">Request a Quote</a>
                    <a class="service-action-light" href="{{ route('contact') }}">Contact Drillpop</a>
                </div>
            </article>
        </div>
    </section>

    <section class="service-detail-section">
        <div class="container">
            <div class="service-detail-heading">
                <span class="service-detail-tag">WHO IT IS FOR</span>
                <h2>{{ $serviceName }} for Homes and Businesses</h2>
            </div>
            <div class="service-audience-grid">
                @foreach($audiences as [$title, $description])
                    <article><h3>{{ $title }}</h3><p>{{ $description }}</p></article>
                @endforeach
            </div>
            <p class="service-detail-more">Need another installation too? Drillpop also handles {{ $services->pluck('name')->take(4)->join(', ') }}. <a href="{{ route('services') }}">See all services</a>.</p>
        </div>
    </section>

    <section class="service-detail-section service-detail-muted">
        <div class="container">
            <div class="service-detail-heading">
                <span class="service-detail-tag">COMMON QUESTIONS</span>
                <h2>{{ $serviceName }} Questions Clients Ask</h2>
            </div>
            <div class="service-faq-grid">
                @foreach($faqs as [$question, $answer])
                    <article><h3>{{ $question }}</h3><p>{{ $answer }}</p></article>
                @endforeach
            </div>
        </div>
    </section>
</main>
@endsection
