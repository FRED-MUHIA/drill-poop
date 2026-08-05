<script setup>
import { computed } from "vue";

const props = defineProps({
    bookingAction: { type: String, required: true },
    csrfToken: { type: String, required: true },
    bookingSuccess: { type: String, default: "" },
    errors: { type: Array, default: () => [] },
    old: { type: Object, default: () => ({}) },
    bookingServices: { type: Array, default: () => [] },
    services: { type: Array, default: () => [] },
    projects: { type: Array, default: () => [] },
    testimonials: { type: Array, default: () => [] },
    heroSlides: { type: Array, default: () => [] },
    site: { type: Object, default: () => ({}) },
    content: { type: Object, default: () => ({}) },
});

const c = (key, fallback = "") => props.content?.[key] ?? fallback;
const fieldValue = (name) => props.old?.[name] ?? "";

const slides = computed(() => props.heroSlides.length ? props.heroSlides : [
    {
        image: "/images/projects/service-biometric-access-control.jpeg",
        alt: "Finger touching a biometric access control reader",
        label: "Biometric Access Control",
        heading: "Secure Entry With Biometric Access Control",
        description: "Install fingerprint, card, and PIN access systems for offices, apartments, gates, and controlled rooms.",
        position: "center center",
        origin: "center center",
    },
]);

const trustItems = [
    { icon: "fa-solid fa-user-check", title: "Experienced Professionals" },
    { icon: "fa-solid fa-bolt", title: "Fast Response" },
    { icon: "fa-solid fa-clipboard-check", title: "Quality Workmanship" },
    { icon: "fa-solid fa-handshake", title: "Transparent Pricing" },
];

const benefits = [
    c("home_feature_1", "Skilled and courteous professionals"),
    c("home_feature_2", "Clear communication from start to finish"),
    c("home_feature_5", "Convenient appointment scheduling"),
    c("home_feature_6", "Work completed with attention to detail"),
];

const processSteps = [
    ["Choose a Service", "Select the installation or connectivity task that needs attention."],
    ["Book an Appointment", "Share your details and preferred visit window."],
    ["We Complete the Work", "A prepared Drillpop technician handles the job carefully."],
    ["Enjoy the Results", "Your space is back to working the way it should."],
];

const featuredServices = computed(() => props.services.slice(0, 7));
const featuredProjects = computed(() => props.projects.slice(0, 8));
const serviceOptions = computed(() => props.bookingServices);
</script>

<template>
    <main id="main-content" class="modern-home">
        <section class="home-hero-slider" data-home-slider data-interval="7000" aria-label="Featured Drillpop services">
            <article
                v-for="(slide, index) in slides"
                :key="`${slide.heading}-${index}`"
                class="home-hero-slide"
                :class="{ active: index === 0 }"
                data-home-slide
                :aria-hidden="index === 0 ? 'false' : 'true'"
            >
                <img
                    class="home-hero-bg"
                    :src="slide.image"
                    :alt="slide.alt"
                    :loading="index === 0 ? 'eager' : 'lazy'"
                    :fetchpriority="index === 0 ? 'high' : 'auto'"
                    :style="{ '--hero-object-position': slide.position || 'center center', '--hero-transform-origin': slide.origin || slide.position || 'center center' }"
                >
                <div class="home-hero-overlay"></div>
                <div class="container home-hero-content">
                    <span class="hero-label">{{ slide.label }}</span>
                    <h1 v-if="index === 0">{{ slide.heading }}</h1>
                    <h2 v-else>{{ slide.heading }}</h2>
                    <p>{{ slide.description }}</p>
                    <div class="hero-actions">
                        <a class="primary-btn hero-primary" href="#schedule-service">{{ c("home_form_submit", "Book an Appointment") }}</a>
                        <a class="secondary-btn hero-secondary" :href="c('home_hero_btn_url', '/services')">{{ c("home_hero_btn", "View Our Services") }}</a>
                    </div>
                    <div class="hero-trust" aria-label="Service highlights">
                        <span v-for="item in trustItems" :key="item.title"><i :class="item.icon"></i>{{ item.title }}</span>
                    </div>
                </div>
            </article>

            <button class="hero-arrow hero-arrow-prev" type="button" data-home-slider-prev aria-label="Previous slide">
                <i class="fa-solid fa-chevron-left"></i>
            </button>
            <button class="hero-arrow hero-arrow-next" type="button" data-home-slider-next aria-label="Next slide">
                <i class="fa-solid fa-chevron-right"></i>
            </button>
            <div class="home-hero-dots" aria-label="Choose a slide">
                <button
                    v-for="(_, index) in slides"
                    :key="index"
                    type="button"
                    :class="{ active: index === 0 }"
                    data-home-slider-dot
                    :aria-label="`Show slide ${index + 1}`"
                    :aria-current="index === 0 ? 'true' : 'false'"
                ></button>
            </div>
        </section>

        <section class="quick-booking-wrap" aria-label="Quick service actions">
            <div class="container">
                <div class="quick-booking-panel">
                    <div class="quick-booking-intro">
                        <span>Need Help?</span>
                        <strong>Choose the quickest way to get started</strong>
                    </div>
                    <div class="quick-action-grid">
                        <a class="quick-action-card" :href="site.phoneUrl">
                            <i class="fa-solid fa-phone-volume"></i>
                            <span>
                                <small>Call now</small>
                                <strong>{{ site.phone }}</strong>
                            </span>
                        </a>
                        <a class="quick-action-card" href="/services">
                            <i class="fa-solid fa-network-wired"></i>
                            <span>
                                <small>Compare options</small>
                                <strong>View services</strong>
                            </span>
                        </a>
                        <a class="quick-action-card primary-action" href="#schedule-service">
                            <i class="fa-regular fa-calendar-check"></i>
                            <span>
                                <small>Send details</small>
                                <strong>Schedule appointment</strong>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <section v-if="featuredProjects.length" class="modern-section projects-modern" data-reveal>
            <div class="container">
                <div class="section-heading row-heading">
                    <div>
                        <span class="section-kicker">{{ c("projects_hero_kicker", "Projects") }}</span>
                        <h2>Featured Installation Projects</h2>
                    </div>
                    <a href="/projects">View Projects <i class="fa-solid fa-arrow-right"></i></a>
                </div>
                <div class="modern-project-grid">
                    <a v-for="project in featuredProjects" :key="project.title" class="modern-project-card" :href="project.url">
                        <img :src="project.image" :alt="project.title" loading="lazy">
                        <span>{{ project.category }}</span>
                        <strong>{{ project.title }}</strong>
                    </a>
                </div>
            </div>
        </section>

        <section class="modern-section services-modern" id="services" data-reveal>
            <div class="container">
                <div class="section-heading">
                    <span class="section-kicker">{{ c("home_services_kicker", "Our Services") }}</span>
                    <h2>Professional Services for Your Home or Business</h2>
                    <p>{{ c("home_services_text", "From biometric access control and CCTV to intercoms, TV mounting, internet extension, Starlink, and network boosters, our technicians install practical systems with clean workmanship.") }}</p>
                </div>
                <div class="modern-service-grid">
                    <a v-for="service in featuredServices" :key="service.name" class="modern-service-card" :href="service.url">
                        <span class="service-image">
                            <img v-if="service.image" :src="service.image" :alt="service.name" loading="lazy">
                            <i v-else :class="service.icon || 'fa-solid fa-network-wired'"></i>
                        </span>
                        <span class="service-body">
                            <i :class="service.icon || 'fa-solid fa-network-wired'"></i>
                            <strong>{{ service.name }}</strong>
                            <small>{{ service.description }}</small>
                            <em>Learn More <i class="fa-solid fa-arrow-right"></i></em>
                        </span>
                    </a>
                </div>
            </div>
        </section>

        <section class="booking-section" id="schedule-service" data-reveal>
            <div class="container booking-modern-grid">
                <div class="booking-copy">
                    <span class="section-kicker">{{ c("booking_note_kicker", "Fast Estimate") }}</span>
                    <h2>Schedule a Service Appointment</h2>
                    <p>Tell us what you need, and our team will contact you to confirm availability.</p>
                    <div class="booking-contact-card">
                        <span><i class="fa-solid fa-phone"></i>{{ site.phone }}</span>
                        <span><i class="fa-regular fa-envelope"></i>{{ site.email }}</span>
                        <span><i class="fa-solid fa-location-dot"></i>{{ site.serviceArea }}</span>
                    </div>
                </div>

                <div class="appointment-panel modern-form-panel" aria-label="Schedule an appointment">
                    <div v-if="bookingSuccess" class="alert-success">{{ bookingSuccess }}</div>
                    <ul v-if="errors.length" class="error-list" aria-live="polite">
                        <li v-for="error in errors" :key="error">{{ error }}</li>
                    </ul>

                    <form :action="bookingAction" method="POST" class="appointment-form modern-appointment-form">
                        <input type="hidden" name="_token" :value="csrfToken">
                        <label>
                            <span>Full name</span>
                            <input type="text" name="full_name" :value="fieldValue('full_name')" autocomplete="name" required>
                        </label>
                        <label>
                            <span>Email</span>
                            <input type="email" name="email" :value="fieldValue('email')" autocomplete="email">
                        </label>
                        <label>
                            <span>Phone number</span>
                            <input type="tel" name="phone" :value="fieldValue('phone')" autocomplete="tel" required>
                        </label>
                        <label>
                            <span>Address</span>
                            <input type="text" name="location" :value="fieldValue('location')" autocomplete="street-address" required>
                        </label>
                        <label>
                            <span>Service</span>
                            <select name="service_id" :value="fieldValue('service_id')" required>
                                <option value="">{{ c("home_form_service_plh", "Select a service") }}</option>
                                <option v-for="service in serviceOptions" :key="service.id" :value="service.id">{{ service.name }}</option>
                            </select>
                        </label>
                        <label>
                            <span>Preferred date</span>
                            <input type="date" name="preferred_date" :value="fieldValue('preferred_date')">
                        </label>
                        <label>
                            <span>Preferred time</span>
                            <select name="preferred_time" :value="fieldValue('preferred_time')">
                                <option value="">{{ c("home_form_time_plh", "Select time") }}</option>
                                <option value="Morning">{{ c("home_form_time_morning", "Morning") }}</option>
                                <option value="Afternoon">{{ c("home_form_time_afternoon", "Afternoon") }}</option>
                                <option value="Evening">{{ c("home_form_time_evening", "Evening") }}</option>
                            </select>
                        </label>
                        <label class="full-field">
                            <span>Comments</span>
                            <textarea name="message" :value="fieldValue('message')" rows="5"></textarea>
                        </label>
                        <label class="consent-field full-field">
                            <input type="checkbox" required>
                            <span>I agree to be contacted about this service request.</span>
                        </label>
                        <button type="submit" class="full-field">{{ c("home_form_submit", "Make an Appointment") }}</button>
                    </form>
                </div>
            </div>
        </section>

        <section class="trust-strip" data-reveal>
            <div class="container trust-grid">
                <article v-for="item in trustItems" :key="item.title">
                    <i :class="item.icon"></i>
                    <span>{{ item.title }}</span>
                </article>
            </div>
        </section>

        <section class="modern-section about-modern" data-reveal>
            <div class="container about-modern-grid">
                <div class="about-modern-media">
                    <img :src="c('home_about_image_1', '/images/projects/network-power-equipment-setup.jpeg')" alt="Drillpop technician completing a network installation" loading="lazy">
                    <span class="experience-badge">{{ c("home_feature_cert_title", "Reliable Service") }}</span>
                </div>
                <div class="about-modern-copy">
                    <span class="section-kicker">{{ c("home_about_kicker", "Welcome to Our Company") }}</span>
                    <h2>Reliable Help When Your Property Needs Attention</h2>
                    <p class="lead">{{ c("home_about_lead", "Service Area: kijabe Streets, Norfolk Towers") }}</p>
                    <p>{{ c("home_about_text", "Our team helps homes and businesses improve security, connectivity, and everyday convenience with careful installation work and clear recommendations.") }}</p>
                    <div class="benefit-list">
                        <span v-for="benefit in benefits" :key="benefit"><i class="fa-regular fa-circle-check"></i>{{ benefit }}</span>
                    </div>
                    <a class="primary-btn" :href="c('home_about_btn_url', '/services')">{{ c("home_about_btn", "View All Services") }}</a>
                </div>
            </div>
        </section>

        <section class="modern-section process-modern" data-reveal>
            <div class="container">
                <div class="section-heading">
                    <span class="section-kicker">How It Works</span>
                    <h2>A Simple Process From Request to Installation</h2>
                </div>
                <div class="process-grid">
                    <article v-for="(step, index) in processSteps" :key="step[0]">
                        <span>{{ index + 1 }}</span>
                        <h3>{{ step[0] }}</h3>
                        <p>{{ step[1] }}</p>
                    </article>
                </div>
            </div>
        </section>

        <section v-if="testimonials.length" class="modern-section testimonials-modern" data-reveal>
            <div class="container">
                <div class="section-heading">
                    <span class="section-kicker">Testimonials</span>
                    <h2>What Customers Say About Drillpop</h2>
                </div>
                <div class="testimonial-grid">
                    <article v-for="testimonial in testimonials" :key="testimonial.name">
                        <div class="stars" :aria-label="`${testimonial.rating} out of 5 stars`">
                            <i v-for="star in testimonial.rating" :key="star" class="fa-solid fa-star"></i>
                        </div>
                        <p>“{{ testimonial.message }}”</p>
                        <footer>
                            <img v-if="testimonial.avatar" :src="testimonial.avatar" :alt="testimonial.name" loading="lazy">
                            <span><strong>{{ testimonial.name }}</strong><small>{{ testimonial.role }}</small></span>
                        </footer>
                    </article>
                </div>
            </div>
        </section>

        <section class="bottom-cta" data-reveal>
            <div class="container bottom-cta-inner">
                <div>
                    <span class="section-kicker light">Ready When You Are</span>
                    <h2>Need Reliable Help With an Installation?</h2>
                    <p>Schedule a convenient appointment and let our team handle the work.</p>
                </div>
                <div class="cta-actions">
                    <a class="secondary-btn light" href="#schedule-service">Book Appointment</a>
                    <a class="primary-btn white-btn" :href="site.phoneUrl">Call {{ site.phone }}</a>
                </div>
            </div>
        </section>
    </main>
</template>
