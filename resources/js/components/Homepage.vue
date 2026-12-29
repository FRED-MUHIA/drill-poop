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
    products: { type: Array, default: () => [] },
    heroSlides: { type: Array, default: () => [] },
    sectionVisibility: { type: Object, default: () => ({}) },
    site: { type: Object, default: () => ({}) },
    content: { type: Object, default: () => ({}) },
});

const c = (key, fallback = "") => props.content?.[key] ?? fallback;
const sectionVisible = (name) => props.sectionVisibility?.[`home_section_${name}_visible`] ?? true;
const fieldValue = (name) => props.old?.[name] ?? "";
const whatsappProductUrl = (product) => {
    const base = props.site.whatsappUrl || "https://wa.me/254797339764";
    return `${base}${base.includes("?") ? "&" : "?"}text=${encodeURIComponent(`Hi, I’m interested in ${product.name}`)}`;
};

const slides = computed(() => props.heroSlides.length ? props.heroSlides : [
    {
        image: "/images/projects/service-biometric-access-control.jpeg",
        alt: "Finger touching a biometric access control reader",
        label: "Biometric Access Control",
        heading: "Starlink Installers in Kenya",
        description: "Install fingerprint, card, and PIN access systems for offices, apartments, gates, and controlled rooms.",
        position: "center center",
        origin: "center center",
    },
]);

const trustItems = computed(() => [
    { icon: "fa-solid fa-user-check", title: c("home_trust_1", "Experienced Professionals") },
    { icon: "fa-solid fa-bolt", title: c("home_trust_2", "Fast Response") },
    { icon: "fa-solid fa-clipboard-check", title: c("home_trust_3", "Quality Workmanship") },
    { icon: "fa-solid fa-handshake", title: c("home_trust_4", "Transparent Pricing") },
]);

const benefits = [
    c("home_feature_1", "Skilled and courteous professionals"),
    c("home_feature_2", "Clear communication from start to finish"),
    c("home_feature_5", "Convenient appointment scheduling"),
    c("home_feature_6", "Work completed with attention to detail"),
];

const featuredServices = computed(() => props.services.slice(0, 8));
const equipmentProducts = computed(() => props.products.length ? props.products.slice(0, 3) : [
    {
        slug: "starlink-standard-kit-gen-3",
        name: c("home_equipment_fallback_1_name", "Starlink Standard Kit Gen 3 (Version 4)"),
        category: c("home_equipment_fallback_1_category", "Starlink Kits"),
        price: Number(c("home_equipment_fallback_1_price", "55000")),
        image: c("home_equipment_fallback_1_image", "/images/projects/coastal-starlink-installation.webp"),
        url: "/shop",
    },
    {
        slug: "starlink-gen-3-mounting-stand",
        name: c("home_equipment_fallback_2_name", "Starlink Gen 3 Mounting Stand"),
        category: c("home_equipment_fallback_2_category", "Mounting Equipment & Accessories"),
        price: Number(c("home_equipment_fallback_2_price", "8000")),
        image: c("home_equipment_fallback_2_image", "/images/projects/featured-starlink-chimney-installation.webp"),
        url: "/shop",
    },
    {
        slug: "tp-link-re200-ac750-range-extender",
        name: c("home_equipment_fallback_3_name", "TP-Link RE200 AC750 Dual-Band Range Extender"),
        category: c("home_equipment_fallback_3_category", "Networking WiFi Extenders"),
        price: Number(c("home_equipment_fallback_3_price", "5000")),
        image: c("home_equipment_fallback_3_image", "/images/projects/service-network-boosters.webp"),
        url: "/shop",
    },
]);
const heroServiceOptions = [
    { title: "Starlink", detail: "Mounting, setup & WiFi", match: "starlink" },
    { title: "Solar", detail: "Panels, inverters & backup", match: "solar" },
    { title: "CCTV", detail: "Cameras & phone viewing", match: "cctv" },
    { title: "WiFi", detail: "Home & office networks", match: "network|internet|wifi" },
    { title: "Electrical", detail: "Wiring, lighting & boards", match: "electrical" },
    { title: "All services", detail: "Gates, intercoms & more", match: "^$" },
];
const heroServices = computed(() => heroServiceOptions.map((option) => {
    const match = props.services.find((service) => new RegExp(option.match, "i").test(`${service.name} ${service.url}`));
    const index = heroServiceOptions.indexOf(option) + 1;
    return {
        ...option,
        title: c(`home_hero_service_${index}_title`, option.title),
        detail: c(`home_hero_service_${index}_text`, option.detail),
        url: option.title === "All services" ? "/services" : (match?.url || "/services"),
    };
}));
const recentProjects = computed(() => {
    const savedProjects = props.projects.filter((project) => project.image).slice(0, 3);
    const fallbackProjects = [1, 2, 3].map((index) => ({
        title: c(`home_recent_job_${index}_title`, ["Starlink installation on a hillside home", "Secure rooftop Starlink mounting", "Completed residential Starlink setup"][index - 1]),
        category: c(`home_recent_job_${index}_category`, ["Starlink installation", "Rooftop mounting", "Residential installation"][index - 1]),
        image: c(`home_recent_job_${index}_image`, ["/images/projects/hillside-starlink-installation.webp", "/images/projects/residential-roof-starlink-mount.webp", "/images/projects/residential-starlink-installation-complete.webp"][index - 1]),
        url: "/projects",
    }));

    return [...savedProjects, ...fallbackProjects.filter((fallback) => !savedProjects.some((project) => project.image === fallback.image))].slice(0, 3);
});
const serviceOptions = computed(() => props.bookingServices);
</script>

<template>
    <main id="main-content" class="modern-home">
        <section v-if="sectionVisible('hero')" class="home-hero-slider" data-home-slider data-interval="7000" aria-label="Featured Drillpop services">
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
                    <div class="hero-service-grid" aria-label="Installation services">
                        <a v-for="service in heroServices" :key="service.name" :href="service.url">
                            <strong>{{ service.title }}</strong>
                            <small>{{ service.detail }}</small>
                        </a>
                    </div>
                    <div class="hero-actions">
                        <a class="primary-btn hero-primary" href="#schedule-service">{{ c("home_hero_btn", "Get Free Quote") }}</a>
                        <a class="secondary-btn hero-secondary" :href="site.whatsappUrl" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i> {{ c("home_hero_secondary_btn", "WhatsApp") }} {{ site.phone }}</a>
                    </div>
                    <div class="hero-trust" aria-label="Service highlights">
                        <span v-for="index in 4" :key="index"><i class="fa-solid fa-circle"></i>{{ c(`home_hero_proof_${index}`, ["Same-day reply", "Clear quotation", "Neat finishing", "After-service support"][index - 1]) }}</span>
                    </div>
                </div>
                <div class="hero-image-caption">
                    <span>REAL SITE WORK</span>
                    <strong>{{ slide.label }} installed neatly on site</strong>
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

        <section v-if="sectionVisible('services')" class="modern-section services-modern" id="services" data-reveal>
            <div class="container">
                <div class="section-heading">
                    <span class="section-kicker">{{ c("home_services_kicker", "Our Services") }}</span>
                    <h2>{{ c("home_services_title", "Installation services for homes and businesses") }}</h2>
                    <p>{{ c("home_services_text", "Choose a service to see what’s included, how pricing works and recent jobs. Every installation starts with a site check and ends with a tested handover.") }}</p>
                </div>
                <div class="modern-service-grid">
                    <article v-for="service in featuredServices" :key="service.name" class="modern-service-card">
                        <span class="service-image">
                            <img v-if="service.image" :src="service.image" :alt="service.name" loading="lazy">
                            <i v-else :class="service.icon || 'fa-solid fa-network-wired'"></i>
                        </span>
                        <span class="service-body">
                            <strong>{{ service.name }}</strong>
                            <b>Homes, offices and businesses</b>
                            <small>{{ service.description }}</small>
                            <span class="service-card-actions">
                                <a class="service-detail-link" :href="service.url">View Details</a>
                                <a class="service-quote-link" :href="site.whatsappUrl" target="_blank" rel="noopener">WhatsApp Quote</a>
                            </span>
                        </span>
                    </article>
                </div>
            </div>
        </section>

        <section v-if="sectionVisible('recent') && recentProjects.length" id="recent-work" class="modern-section recent-work-section" data-reveal>
            <div class="container">
                <div class="recent-work-heading">
                    <div>
                        <span class="recent-work-kicker">{{ c("home_recent_kicker", "Recent jobs") }}</span>
                        <h2>{{ c("home_recent_title", "Recent installations from our team") }}</h2>
                    </div>
                    <p>{{ c("home_recent_text", "See the care we put into mounting, cabling and finishing work for homes and businesses across Kenya.") }}</p>
                </div>
                <div class="recent-work-grid">
                    <a
                        v-for="(project, index) in recentProjects"
                        :key="project.title"
                        class="recent-work-card"
                        :class="{ 'recent-work-featured': index === 0 }"
                        :href="project.url"
                    >
                        <img :src="project.image" :alt="project.title" loading="lazy">
                        <span class="recent-work-caption">
                            <i>{{ String(index + 1).padStart(2, '0') }}</i>
                            <span><strong>{{ project.title }}</strong><small>{{ project.category }}</small></span>
                        </span>
                    </a>
                </div>
                <div class="recent-work-before">
                    <span><strong>{{ c("home_recent_note_title", "Before we visit") }}</strong><small>{{ c("home_recent_note_text", "Send your town, what you need installed and a photo of the site.") }}</small></span>
                    <a href="/projects">{{ c("home_recent_link", "View installation details") }} <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
        </section>

        <section v-if="sectionVisible('equipment')" class="modern-section equipment-feature-section" id="equipment" data-reveal>
            <div class="container">
                <div class="equipment-feature-heading">
                    <div class="equipment-feature-intro">
                        <span class="section-kicker">{{ c("home_equipment_kicker", "Equipment") }}</span>
                        <h2>{{ c("home_equipment_title", "Starlink kits, mounts and Wi-Fi extenders") }}</h2>
                        <p>{{ c("home_equipment_text", "Already have a kit? Ask for installation only. If you need equipment, we confirm availability and list each item separately from labour.") }}</p>
                        <a class="equipment-quote-link" href="/booking">{{ c("home_equipment_btn", "Get a kit and installation quote") }} <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                    <img class="equipment-feature-photo" :src="c('home_equipment_image', '/images/projects/rooftop-starlink-installation.webp')" :alt="c('home_equipment_image_alt', 'Starlink equipment installed on a rooftop')" loading="lazy">
                </div>

                <div class="equipment-product-grid">
                    <article v-for="product in equipmentProducts" :key="product.slug" class="equipment-product-card">
                        <a class="equipment-product-photo" :href="product.url">
                            <img :src="product.image" :alt="product.name" loading="lazy">
                            <span aria-hidden="true"><i class="fa-solid fa-arrow-up-right-from-square"></i></span>
                        </a>
                        <div class="equipment-product-info">
                            <span class="equipment-product-category">{{ product.category }}</span>
                            <h3><a :href="product.url">{{ product.name }}</a></h3>
                            <div class="equipment-product-price"><strong>KSh {{ Number(product.price).toLocaleString('en-KE') }}.00</strong><a :href="product.url">Details <i class="fa-solid fa-arrow-right"></i></a></div>
                            <small>{{ c("home_equipment_stock_note", "Confirm current stock") }}</small>
                            <a class="equipment-product-whatsapp" :href="whatsappProductUrl(product)" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i> {{ c("home_equipment_whatsapp_btn", "Order via WhatsApp") }}</a>
                            <a class="equipment-product-call" :href="site.phoneUrl"><i class="fa-solid fa-phone"></i> {{ c("home_equipment_call_btn", "Make a Call Now") }}</a>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section v-if="sectionVisible('why_choose')" class="modern-section why-choose-section" data-reveal>
            <div class="container why-choose-inner">
                <span class="section-kicker">{{ c("home_why_kicker", "Built for trust") }}</span>
                <h2>{{ c("home_why_title", "Why Customers Choose Drillpop") }}</h2>
                <p class="why-choose-lead">{{ c("home_why_text", "Clients want an installer who answers clearly, works neatly and stays reachable after handover. That is how we approach every Starlink, electrical, CCTV and networking job.") }}</p>
                <div class="why-choose-grid">
                    <article v-for="index in 4" :key="index">
                        <h3>{{ c(`home_why_card_${index}_title`, ["One team for power, security and internet", "Site check before quotation", "Neat work clients can inspect", "Direct WhatsApp and phone support"][index - 1]) }}</h3>
                        <p>{{ c(`home_why_card_${index}_text`, ["Solar, CCTV, Starlink, electrical and networking under one installer reduces confusion and follow-up delays.", "We confirm location, mounting points, power needs and cable routes before recommending a practical scope.", "Clean mounting, labelled wiring, tested systems and a proper handover so the installation is ready for daily use.", `Reach our team on ${site.phone} for quotations, installation updates and after-service help.`][index - 1]) }}</p>
                    </article>
                </div>
                <div class="why-choose-actions">
                    <a class="why-choose-whatsapp" :href="site.whatsappUrl" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i> {{ c("home_why_whatsapp_btn", "WhatsApp Free Quote") }} <i class="fa-solid fa-caret-down"></i></a>
                    <a class="why-choose-call" :href="site.phoneUrl">{{ c("home_why_call_btn", "Call") }} {{ site.phone }}</a>
                    <a class="why-choose-work" href="#recent-work">{{ c("home_why_recent_btn", "See Recent Work") }}</a>
                </div>
            </div>
        </section>

        <section v-if="sectionVisible('booking')" class="booking-section" id="schedule-service" data-reveal>
            <div class="container booking-modern-grid">
                <div class="booking-copy">
                    <span class="section-kicker">{{ c("home_booking_kicker", "Fast Estimate") }}</span>
                    <h2>{{ c("home_appointment_title", "Schedule a Service Appointment") }}</h2>
                    <p>{{ c("home_booking_text", "Tell us what you need, and our team will contact you to confirm availability.") }}</p>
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
                            <span>{{ c("home_form_name_label", "Full name") }}</span>
                            <input type="text" name="full_name" :value="fieldValue('full_name')" autocomplete="name" required>
                        </label>
                        <label>
                            <span>{{ c("home_form_email_label", "Email") }}</span>
                            <input type="email" name="email" :value="fieldValue('email')" autocomplete="email">
                        </label>
                        <label>
                            <span>{{ c("home_form_phone_label", "Phone number") }}</span>
                            <input type="tel" name="phone" :value="fieldValue('phone')" autocomplete="tel" required>
                        </label>
                        <label>
                            <span>{{ c("home_form_address_label", "Address") }}</span>
                            <input type="text" name="location" :value="fieldValue('location')" autocomplete="street-address" required>
                        </label>
                        <label>
                            <span>{{ c("home_form_service_label", "Service") }}</span>
                            <select name="service_id" :value="fieldValue('service_id')" required>
                                <option value="">{{ c("home_form_service_plh", "Select a service") }}</option>
                                <option v-for="service in serviceOptions" :key="service.id" :value="service.id">{{ service.name }}</option>
                            </select>
                        </label>
                        <label>
                            <span>{{ c("home_form_date_text", "Preferred date") }}</span>
                            <input type="date" name="preferred_date" :value="fieldValue('preferred_date')">
                        </label>
                        <label>
                            <span>{{ c("home_form_time_label", "Preferred time") }}</span>
                            <select name="preferred_time" :value="fieldValue('preferred_time')">
                                <option value="">{{ c("home_form_time_plh", "Select time") }}</option>
                                <option value="Morning">{{ c("home_form_time_morning", "Morning") }}</option>
                                <option value="Afternoon">{{ c("home_form_time_afternoon", "Afternoon") }}</option>
                                <option value="Evening">{{ c("home_form_time_evening", "Evening") }}</option>
                            </select>
                        </label>
                        <label class="full-field">
                            <span>{{ c("home_form_comments_label", "Comments") }}</span>
                            <textarea name="message" :value="fieldValue('message')" rows="5"></textarea>
                        </label>
                        <label class="consent-field full-field">
                            <input type="checkbox" required>
                            <span>{{ c("home_form_consent_text", "I agree to be contacted about this service request.") }}</span>
                        </label>
                        <button type="submit" class="full-field">{{ c("home_form_submit", "Make an Appointment") }}</button>
                    </form>
                </div>
            </div>
        </section>

        <section v-if="sectionVisible('trust')" class="trust-strip" data-reveal>
            <div class="container trust-grid">
                <article v-for="item in trustItems" :key="item.title">
                    <i :class="item.icon"></i>
                    <span>{{ item.title }}</span>
                </article>
            </div>
        </section>

        <section v-if="sectionVisible('about')" class="modern-section about-modern" data-reveal>
            <div class="container about-modern-grid">
                <div class="about-modern-media">
                    <img :src="c('home_about_image_1', '/images/projects/network-power-equipment-setup.jpeg')" :alt="c('home_about_image_alt', 'Drillpop technician completing a network installation')" loading="lazy">
                    <span class="experience-badge">{{ c("home_feature_cert_title", "Reliable Service") }}</span>
                </div>
                <div class="about-modern-copy">
                    <span class="section-kicker">{{ c("home_about_kicker", "Welcome to Our Company") }}</span>
                    <h2>{{ c("home_about_title", "Reliable Help When Your Property Needs Attention") }}</h2>
                    <p class="lead">{{ c("home_about_lead", "Service Area: kijabe Streets, Norfolk Towers") }}</p>
                    <p>{{ c("home_about_text", "Our team helps homes and businesses improve security, connectivity, and everyday convenience with careful installation work and clear recommendations.") }}</p>
                    <div class="benefit-list">
                        <span v-for="benefit in benefits" :key="benefit"><i class="fa-regular fa-circle-check"></i>{{ benefit }}</span>
                    </div>
                    <a class="primary-btn" :href="c('home_about_btn_url', '/services')">{{ c("home_about_btn", "View All Services") }}</a>
                </div>
            </div>
        </section>

        <section v-if="sectionVisible('testimonials') && testimonials.length" class="modern-section testimonials-modern" data-reveal>
            <div class="container">
                <div class="section-heading">
                    <span class="section-kicker">{{ c("home_testimonials_kicker", "Testimonials") }}</span>
                    <h2>{{ c("home_testimonials_title", "What Customers Say About Drillpop") }}</h2>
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

        <section v-if="sectionVisible('bottom_cta')" class="bottom-cta" data-reveal>
            <div class="container bottom-cta-inner">
                <div>
                    <span class="section-kicker light">{{ c("home_cta_kicker", "Ready When You Are") }}</span>
                    <h2>{{ c("home_cta_title", "Need Reliable Help With an Installation?") }}</h2>
                    <p>{{ c("home_cta_text", "Schedule a convenient appointment and let our team handle the work.") }}</p>
                </div>
                <div class="cta-actions">
                    <a class="secondary-btn light" :href="c('home_cta_btn_url', '#schedule-service')">{{ c("home_cta_btn", "Book Appointment") }}</a>
                    <a class="primary-btn white-btn" :href="site.phoneUrl">{{ c("home_cta_call_btn", "Call") }} {{ site.phone }}</a>
                </div>
            </div>
        </section>
    </main>
</template>
