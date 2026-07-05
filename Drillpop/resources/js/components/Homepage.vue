<script setup>
const props = defineProps({
    bookingAction: {
        type: String,
        required: true,
    },
    csrfToken: {
        type: String,
        required: true,
    },
    bookingSuccess: {
        type: String,
        default: "",
    },
    errors: {
        type: Array,
        default: () => [],
    },
    old: {
        type: Object,
        default: () => ({}),
    },
    bookingServices: {
        type: Array,
        default: () => [],
    },
    heroSlides: {
        type: Array,
        default: () => [],
    },
});

const fieldValue = (name) => props.old?.[name] ?? "";

const company = {
    name: "Drillpop",
    phone: "1-800-456-7890",
    email: "info@drillpop.com",
    serviceArea: "Northern Virginia, Washington DC, and Maryland",
};

const features = [
    "Highly Professional Staff",
    "Accurate Testing Process",
    "100% Satisfaction Guarantee",
    "Unrivaled Workmanship",
    "Quality Control System",
    "Timely Delivery",
];

const services = [
    { icon: "fa-solid fa-faucet-drip", title: ["Plumbing", "Service"] },
    { icon: "fa-regular fa-lightbulb", title: ["Electrician", "Service"] },
    { icon: "fa-regular fa-building", title: ["Door &", "Windows"] },
    { icon: "fa-solid fa-paint-roller", title: ["Home", "Painting"] },
    { icon: "fa-solid fa-spray-can-sparkles", title: ["Cleaning", "Service"] },
    { icon: "fa-solid fa-house-chimney-crack", title: ["Remodeling", "Service"] },
    { icon: "fa-regular fa-snowflake", title: ["Heating &", "Cooling"] },
    { icon: "fa-solid fa-key", title: ["Locksmith", "Service"] },
];

const stats = [
    { icon: "fa-solid fa-people-group", number: "50+", label: "Team Members" },
    { icon: "fa-solid fa-helmet-safety", number: "1700+", label: "Projects Completed" },
    { icon: "fa-regular fa-building", number: "20+", label: "Service Branches" },
    { icon: "fa-regular fa-thumbs-up", number: "1500+", label: "Satisfied Clients" },
];

const articles = [
    {
        image: "https://images.unsplash.com/photo-1607400201515-c2c41c07d307?auto=format&fit=crop&w=760&q=85",
        title: "How our team solves common household repair issues.",
    },
    {
        image: "https://images.unsplash.com/photo-1581578731548-c64695cc6952?auto=format&fit=crop&w=760&q=85",
        title: "When to call a handyman for plumbing maintenance.",
    },
];

const coupons = [
    { amount: "$30", title: "New Faucet Replacement", color: "blue" },
    { amount: "$15", title: "Water Filter Installation", color: "red" },
];

const clients = ["Endomate", "SkyMan", "Assate", "Dcromin", "Amleh"];

</script>

<template>
    <main>
        <section class="hero" id="home" data-reveal>
            <div class="container hero-grid">
                <div class="hero-copy">
                    <span class="section-kicker light">Handyman Expertise</span>
                    <h1>Have a Household Problem?</h1>
                    <p>Since we started, we have worked hard to earn a reputation for dependable service, quality repairs, and honest communication.</p>
                    <a class="primary-btn" href="/services">View All Services <i class="fa-regular fa-circle-right"></i></a>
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
                    <h2><span>Schedule</span> an Appointment</h2>

                    <div v-if="bookingSuccess" class="alert-success">{{ bookingSuccess }}</div>

                    <form :action="bookingAction" method="POST" class="appointment-form">
                        <input type="hidden" name="_token" :value="csrfToken">
                        <input type="text" name="full_name" placeholder="Name:" :value="fieldValue('full_name')" required>
                        <input type="email" name="email" placeholder="Email:" :value="fieldValue('email')">
                        <input type="text" name="phone" placeholder="Phone:" :value="fieldValue('phone')" required>
                        <input type="text" name="location" placeholder="Address:" :value="fieldValue('location')" required>
                        <select name="service_id" :value="fieldValue('service_id')" aria-label="Select service" required>
                            <option value="">Select a service</option>
                            <option v-for="service in bookingServices" :key="service.id" :value="service.id">{{ service.name }}</option>
                        </select>
                        <div class="form-row">
                            <input type="date" name="preferred_date" :value="fieldValue('preferred_date')" aria-label="Preferred date">
                            <select name="preferred_time" :value="fieldValue('preferred_time')" aria-label="Preferred time">
                                <option value="">Select time</option>
                                <option value="Morning">Morning</option>
                                <option value="Afternoon">Afternoon</option>
                                <option value="Evening">Evening</option>
                            </select>
                        </div>
                        <textarea name="message" placeholder="Comments:" :value="fieldValue('message')"></textarea>
                        <button type="submit">Make an Appointment</button>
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
                    <span class="section-kicker">Welcome to Our Company</span>
                    <h2>Trusted Repair Experts for Over 30 Years.</h2>
                    <p class="lead">Service Area: {{ company.serviceArea }}</p>
                    <p>Our team helps homeowners keep their spaces safe, comfortable, and working properly with prompt repairs, careful inspections, and clear recommendations.</p>
                    <div class="feature-grid">
                        <span v-for="feature in features" :key="feature">
                            <i class="fa-regular fa-circle-check"></i> {{ feature }}
                        </span>
                    </div>
                    <a class="primary-btn" href="/services">View All Services <i class="fa-regular fa-circle-right"></i></a>
                </div>

                <div class="about-images">
                    <img class="repairman-img" src="https://images.unsplash.com/photo-1621905252507-b35492cc74b4?auto=format&fit=crop&w=760&q=85" alt="Handyman repairing a sink">
                    <img class="pipe-img" src="https://images.unsplash.com/photo-1607472586893-edb57bdc0e39?auto=format&fit=crop&w=520&q=85" alt="Pipe repair close up">
                    <div class="certified-card">
                        <i class="fa-solid fa-house-circle-check"></i>
                        <span>Certified Service</span>
                        <strong>Approved Handyman Repair</strong>
                    </div>
                </div>
            </div>
        </section>

        <section class="services-section" id="services" data-reveal>
            <div class="container">
                <div class="services-head">
                    <span class="section-kicker">Our Services</span>
                    <h2>Services We Offer</h2>
                    <p>From plumbing and electrical work to painting, cleaning, and remodeling, our specialists handle everyday repairs with reliable scheduling and tidy workmanship.</p>
                </div>

                <div class="service-grid">
                    <article v-for="service in services" :key="service.title.join(' ')" class="service-tile">
                        <i :class="service.icon"></i>
                        <h3>{{ service.title[0] }}<br>{{ service.title[1] }}</h3>
                    </article>
                    <a class="services-all" href="/services">View All Services <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
        </section>

        <section class="stats-strip" data-reveal>
            <div class="container stats-strip-inner">
                <article v-for="item in stats" :key="item.label" class="stat-item">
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
                        <p>You Will be Satisfied With Our Work.</p>
                        <h2>Contact Us Today and Help Is on the Way</h2>
                    </div>
                </div>
                <a href="/booking">Request a Free Estimate</a>
            </div>
        </section>

        <section class="news-section" id="blog" data-reveal>
            <div class="container news-grid">
                <div class="news-intro">
                    <span class="section-kicker blue">Company News</span>
                    <h2>Latest Articles & Blogs</h2>
                    <p>Need repair or replacement help? Call {{ company.phone }} and speak with a Drillpop specialist today.</p>
                    <a href="/blog">Explore More <i class="fa-solid fa-arrow-right"></i></a>
                </div>

                <article v-for="article in articles" :key="article.image" class="article-card">
                    <img :src="article.image" :alt="article.title">
                    <span>Company Insights, March 07, 2022</span>
                    <h3>{{ article.title }}</h3>
                    <a href="/blog">Continue Reading</a>
                </article>
            </div>
        </section>

        <section class="coupons-section" data-reveal>
            <div class="container coupons-grid">
                <div class="coupons-copy">
                    <span class="section-kicker">Discounts & Offers</span>
                    <h2>Get Coupons</h2>
                    <p>Use our current offers to save on your next home repair visit. Ask our team which coupon applies when you schedule service.</p>
                </div>

                <article v-for="coupon in coupons" :key="coupon.title" :class="['coupon-card', coupon.color]">
                    <strong>{{ coupon.amount }} <span>Off</span></strong>
                    <h3>{{ coupon.title }}</h3>
                    <small>All Repair Coupons</small>
                </article>
            </div>
        </section>

        <section class="clients-section" data-reveal>
            <div class="container">
                <span class="clients-kicker">Trusted by Our Clients</span>
                <div class="client-grid">
                    <span v-for="client in clients" :key="client">
                        <i class="fa-solid fa-diamond"></i> {{ client }}
                    </span>
                </div>
            </div>
        </section>
    </main>
</template>
