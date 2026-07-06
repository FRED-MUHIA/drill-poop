<script setup>
const props = defineProps({
    bookingAction: { type: String, required: true },
    csrfToken: { type: String, required: true },
    bookingSuccess: { type: String, default: "" },
    errors: { type: Array, default: () => [] },
    old: { type: Object, default: () => ({}) },
    bookingServices: { type: Array, default: () => [] },
    services: { type: Array, default: () => [] },
    testimonials: { type: Array, default: () => [] },
    heroSlides: { type: Array, default: () => [] },
    content: { type: Object, default: () => ({}) },
});

const c = (key, fallback = "") => props.content?.[key] ?? fallback;

const fieldValue = (name) => props.old?.[name] ?? "";

const features = [
    c("home_feature_1", "Highly Professional Staff"),
    c("home_feature_2", "Accurate Testing Process"),
    c("home_feature_3", "100% Satisfaction Guarantee"),
    c("home_feature_4", "Unrivaled Workmanship"),
    c("home_feature_5", "Quality Control System"),
    c("home_feature_6", "Timely Delivery"),
];

const homeServices = props.services.length
    ? props.services
    : [
        { icon: "fa-solid fa-faucet-drip", title: ["Plumbing", "Service"] },
        { icon: "fa-regular fa-lightbulb", title: ["Electrician", "Service"] },
        { icon: "fa-regular fa-building", title: ["Door &", "Windows"] },
        { icon: "fa-solid fa-paint-roller", title: ["Home", "Painting"] },
        { icon: "fa-solid fa-spray-can-sparkles", title: ["Cleaning", "Service"] },
        { icon: "fa-solid fa-house-chimney-crack", title: ["Remodeling", "Service"] },
        { icon: "fa-regular fa-snowflake", title: ["Heating &", "Cooling"] },
        { icon: "fa-solid fa-key", title: ["Locksmith", "Service"] },
    ];

const articles = [
    { image: c("home_article_1_image"), title: c("home_article_1_title", "How our team solves common household repair issues.") },
    { image: c("home_article_2_image"), title: c("home_article_2_title", "When to call a handyman for plumbing maintenance.") },
];

const coupons = [
    { amount: c("home_coupon_1_amount", "KSH 30"), off: c("home_coupon_1_off", "Off"), title: c("home_coupon_1_title", "New Faucet Replacement"), tag: c("home_coupon_1_tag", "All Repair Coupons"), color: "blue" },
    { amount: c("home_coupon_2_amount", "KSH 15"), off: c("home_coupon_2_off", "Off"), title: c("home_coupon_2_title", "Water Filter Installation"), tag: c("home_coupon_2_tag", "All Repair Coupons"), color: "red" },
];

const clients = [
    c("home_client_1", "Endomate"),
    c("home_client_2", "SkyMan"),
    c("home_client_3", "Assate"),
    c("home_client_4", "Dcromin"),
    c("home_client_5", "Amleh"),
];

const statItems = [
    { icon: "fa-solid fa-people-group", number: c("home_stat_1_number", "50+"), label: c("home_stat_1_label", "Team Members") },
    { icon: "fa-solid fa-helmet-safety", number: c("home_stat_2_number", "1700+"), label: c("home_stat_2_label", "Projects Completed") },
    { icon: "fa-regular fa-building", number: c("home_stat_3_number", "20+"), label: c("home_stat_3_label", "Service Branches") },
    { icon: "fa-regular fa-thumbs-up", number: c("home_stat_4_number", "1500+"), label: c("home_stat_4_label", "Satisfied Clients") },
];
</script>

<template>
    <main>
        <section class="hero" id="home" data-reveal>
            <div class="container hero-grid">
                <div class="hero-copy">
                    <span class="section-kicker light">{{ c("home_hero_kicker", "Handyman Expertise") }}</span>
                    <h1>{{ c("home_hero_title", "Have a Household Problem?") }}</h1>
                    <p>{{ c("home_hero_text", "Since we started, we have worked hard to earn a reputation for dependable service, quality repairs, and honest communication.") }}</p>
                    <a class="primary-btn" :href="c('home_hero_btn_url', '/services')">{{ c("home_hero_btn", "View All Services") }} <i class="fa-regular fa-circle-right"></i></a>
                </div>

                <div class="hero-image-wrap image-slider" data-image-slider data-interval="4000" aria-label="Drillpop service professionals">
                    <div class="slider-track">
                        <img v-for="(slide, index) in heroSlides" :key="slide.image" :src="slide.image" :alt="slide.alt" class="image-slide" :class="{ active: index === 0 }" data-slide :aria-hidden="index === 0 ? 'false' : 'true'">
                    </div>
                    <div class="slider-dots" aria-label="Choose an image">
                        <button v-for="(_, index) in heroSlides" :key="index" type="button" :class="{ active: index === 0 }" data-slider-dot :aria-label="`Show image ${index + 1}`" :aria-current="index === 0 ? 'true' : 'false'"></button>
                    </div>
                </div>

                <aside class="appointment-panel" id="appointment" aria-label="Schedule an appointment">
                    <h2><span>{{ c("booking_note_kicker", "Schedule") }}</span> {{ c("home_appointment_title", "an Appointment") }}</h2>

                    <div v-if="bookingSuccess" class="alert-success">{{ bookingSuccess }}</div>

                    <form :action="bookingAction" method="POST" class="appointment-form">
                        <input type="hidden" name="_token" :value="csrfToken">
                        <input type="text" name="full_name" :placeholder="c('home_form_name_plh', 'Name:')" :value="fieldValue('full_name')" required>
                        <input type="email" name="email" :placeholder="c('home_form_email_plh', 'Email:')" :value="fieldValue('email')">
                        <input type="text" name="phone" :placeholder="c('home_form_phone_plh', 'Phone:')" :value="fieldValue('phone')" required>
                        <input type="text" name="location" :placeholder="c('home_form_address_plh', 'Address:')" :value="fieldValue('location')" required>
                        <select name="service_id" :value="fieldValue('service_id')" aria-label="Select service" required>
                            <option value="">{{ c("home_form_service_plh", "Select a service") }}</option>
                            <option v-for="service in bookingServices" :key="service.id" :value="service.id">{{ service.name }}</option>
                        </select>
                        <div class="form-row">
                            <input type="date" name="preferred_date" :value="fieldValue('preferred_date')" :aria-label="c('home_form_date_label', 'Preferred date')">
                            <select name="preferred_time" :value="fieldValue('preferred_time')" aria-label="Preferred time">
                                <option value="">{{ c("home_form_time_plh", "Select time") }}</option>
                                <option value="Morning">{{ c("home_form_time_morning", "Morning") }}</option>
                                <option value="Afternoon">{{ c("home_form_time_afternoon", "Afternoon") }}</option>
                                <option value="Evening">{{ c("home_form_time_evening", "Evening") }}</option>
                            </select>
                        </div>
                        <textarea name="message" :placeholder="c('home_form_comments_plh', 'Comments:')" :value="fieldValue('message')"></textarea>
                        <button type="submit">{{ c("home_form_submit", "Make an Appointment") }}</button>
                    </form>

                    <ul v-if="errors.length" class="error-list">
                        <li v-for="error in errors" :key="error">{{ error }}</li>
                    </ul>
                </aside>
            </div>
        </section>

        <section class="about-section" id="about" data-reveal>
            <div class="container about-grid">
                <div class="about-copy">
                    <span class="section-kicker">{{ c("home_about_kicker", "Welcome to Our Company") }}</span>
                    <h2>{{ c("home_about_title", "Trusted Repair Experts for Over 30 Years.") }}</h2>
                    <p class="lead">{{ c("home_about_lead", "Service Area: Northern Virginia, Washington DC, and Maryland") }}</p>
                    <p>{{ c("home_about_text", "Our team helps homeowners keep their spaces safe, comfortable, and working properly with prompt repairs, careful inspections, and clear recommendations.") }}</p>
                    <div class="feature-grid">
                        <span v-for="feature in features" :key="feature">
                            <i class="fa-regular fa-circle-check"></i> {{ feature }}
                        </span>
                    </div>
                    <a class="primary-btn" :href="c('home_about_btn_url', '/services')">{{ c("home_about_btn", "View All Services") }} <i class="fa-regular fa-circle-right"></i></a>
                </div>

                <div class="about-images">
                    <img class="repairman-img" :src="c('home_about_image_1', 'https://images.unsplash.com/photo-1621905252507-b35492cc74b4?auto=format&fit=crop&w=760&q=85')" alt="Handyman repairing a sink">
                    <img class="pipe-img" :src="c('home_about_image_2', 'https://images.unsplash.com/photo-1607472586893-edb57bdc0e39?auto=format&fit=crop&w=520&q=85')" alt="Pipe repair close up">
                    <div class="certified-card">
                        <i class="fa-solid fa-house-circle-check"></i>
                        <span>{{ c("home_feature_cert_title", "Certified Service") }}</span>
                        <strong>{{ c("home_feature_cert_sub", "Approved Handyman Repair") }}</strong>
                    </div>
                </div>
            </div>
        </section>

        <section class="services-section" id="services" data-reveal>
            <div class="container">
                <div class="services-head">
                    <span class="section-kicker">{{ c("home_services_kicker", "Our Services") }}</span>
                    <h2>{{ c("home_services_title", "Services We Offer") }}</h2>
                    <p>{{ c("home_services_text", "From plumbing and electrical work to painting, cleaning, and remodeling, our specialists handle everyday repairs with reliable scheduling and tidy workmanship.") }}</p>
                </div>

                <div class="service-grid">
                    <article v-for="service in homeServices" :key="service.title.join(' ')" class="service-tile">
                        <i :class="service.icon"></i>
                        <h3>{{ service.title[0] }}<br v-if="service.title[1]">{{ service.title[1] || '' }}</h3>
                    </article>
                    <a class="services-all" :href="c('home_services_all_url', '/services')">{{ c("home_services_all_btn", "View All Services") }} <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
        </section>

        <section class="stats-strip" data-reveal>
            <div class="container stats-strip-inner">
                <article v-for="item in statItems" :key="item.label" class="stat-item">
                    <i :class="item.icon"></i>
                    <div>
                        <strong>{{ item.number }}</strong>
                        <span>{{ item.label }}</span>
                    </div>
                </article>
            </div>
        </section>

        <section class="cta-band" data-reveal>
            <div class="container cta-inner">
                <div class="cta-copy">
                    <i class="fa-solid fa-screwdriver-wrench"></i>
                    <div>
                        <p>{{ c("home_cta_text", "You Will be Satisfied With Our Work.") }}</p>
                        <h2>{{ c("home_cta_title", "Contact Us Today and Help Is on the Way") }}</h2>
                    </div>
                </div>
                <a :href="c('home_cta_btn_url', '/booking')">{{ c("home_cta_btn", "Request a Free Estimate") }}</a>
            </div>
        </section>

        <section class="news-section" id="blog" data-reveal>
            <div class="container news-grid">
                <div class="news-intro">
                    <span class="section-kicker blue">{{ c("home_news_kicker", "Company News") }}</span>
                    <h2>{{ c("home_news_title", "Latest Articles & Blogs") }}</h2>
                    <p>{{ c("home_news_text", "Need repair or replacement help? Call 1-800-456-7890 and speak with a Drillpop specialist today.") }}</p>
                    <a :href="c('home_news_btn_url', '/blog')">{{ c("home_news_btn", "Explore More") }} <i class="fa-solid fa-arrow-right"></i></a>
                </div>

                <article v-for="article in articles" :key="article.image" class="article-card">
                    <img :src="article.image" :alt="article.title">
                    <span>{{ c("home_article_tag", "Company Insights") }}{{ c("home_article_date") ? ', ' + c('home_article_date') : '' }}</span>
                    <h3>{{ article.title }}</h3>
                    <a :href="c('home_news_btn_url', '/blog')">{{ c("home_article_link", "Continue Reading") }}</a>
                </article>
            </div>
        </section>

        <section class="coupons-section" data-reveal>
            <div class="container coupons-grid">
                <div class="coupons-copy">
                    <span class="section-kicker">{{ c("home_coupons_kicker", "Discounts & Offers") }}</span>
                    <h2>{{ c("home_coupons_title", "Get Coupons") }}</h2>
                    <p>{{ c("home_coupons_text", "Use our current offers to save on your next home repair visit. Ask our team which coupon applies when you schedule service.") }}</p>
                </div>

                <article v-for="coupon in coupons" :key="coupon.title" :class="['coupon-card', coupon.color]">
                    <strong>{{ coupon.amount }} <span>{{ coupon.off }}</span></strong>
                    <h3>{{ coupon.title }}</h3>
                    <small>{{ coupon.tag }}</small>
                </article>
            </div>
        </section>

        <section class="clients-section" data-reveal>
            <div class="container">
                <span class="clients-kicker">{{ c("home_clients_kicker", "Trusted by Our Clients") }}</span>
                <div class="client-grid">
                    <span v-for="client in clients" :key="client">
                        <i class="fa-solid fa-diamond"></i> {{ client }}
                    </span>
                </div>
            </div>
        </section>
    </main>
</template>
