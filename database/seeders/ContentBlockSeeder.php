<?php

namespace Database\Seeders;

use App\Models\ContentBlock;
use Illuminate\Database\Seeder;

class ContentBlockSeeder extends Seeder
{
    private array $blocks = [
        // ─── Site Settings ───────────────────────────────────────
        ['site_name', 'Site Name', 'site', 'text', 'Drillpop'],
        ['brand_name', 'Brand Name', 'site', 'text', 'DRILLPOP'],
        ['brand_subtitle', 'Brand Subtitle', 'site', 'text', 'SOLUTIONS'],
        ['logo_image', 'Logo Image', 'site', 'image', ''],
        ['favicon_image', 'Favicon Image', 'site', 'image', ''],
        ['site_phone', 'Phone Number', 'site', 'text', '1-800-456-7890'],
        ['site_email', 'Email Address', 'site', 'text', 'info@drillpop.com'],
        ['site_address', 'Street Address', 'site', 'text', '548 Talabari Town, Suite 2323, London, LA 252204'],
        ['site_service_area', 'Service Area', 'site', 'text', 'Northern Virginia, Washington DC, and Maryland'],
        ['footer_copyright', 'Footer Copyright', 'site', 'text', '&copy; 2026 Drillpop. All rights reserved.'],
        ['footer_privacy', 'Footer Privacy / Terms', 'site', 'text', 'Privacy Policy | Terms and Conditions'],

        // ─── Navigation ──────────────────────────────────────────
        ['nav_home', 'Nav — Home', 'nav', 'text', 'Home'],
        ['nav_about', 'Nav — About Us', 'nav', 'text', 'About Us'],
        ['nav_services', 'Nav — Services', 'nav', 'text', 'Services'],
        ['nav_shop', 'Nav — Shop', 'nav', 'text', 'Shop'],
        ['nav_projects', 'Nav — Projects', 'nav', 'text', 'Projects'],
        ['nav_booking', 'Nav — Booking', 'nav', 'text', 'Booking'],
        ['nav_blog', 'Nav — Blog', 'nav', 'text', 'Blog'],
        ['nav_contact', 'Nav — Contact Us', 'nav', 'text', 'Contact Us'],

        // ─── Header ──────────────────────────────────────────────
        ['header_email_label', 'Header — Email Label', 'header', 'text', 'Email Us:'],
        ['header_phone_label', 'Header — Phone Label', 'header', 'text', 'Call Us Today:'],
        ['header_book_btn', 'Header — Book Appointment Btn', 'header', 'text', 'Book Appointment'],
        ['header_cart_label', 'Header — Cart Label', 'header', 'text', 'Your order'],
        ['header_cart_title', 'Header — Cart Title', 'header', 'text', 'Shopping cart'],
        ['header_cart_empty', 'Header — Cart Empty Text', 'header', 'textarea', 'Your cart is ready'],
        ['header_cart_empty_sub', 'Header — Cart Empty Subtext', 'header', 'textarea', 'Add a few dependable tools and they will show up here.'],
        ['header_cart_subtotal', 'Header — Cart Subtotal Label', 'header', 'text', 'Subtotal'],
        ['header_cart_taxes', 'Header — Cart Tax Notice', 'header', 'textarea', 'Taxes and delivery are confirmed with your order.'],
        ['header_cart_checkout', 'Header — Cart Checkout Btn', 'header', 'text', 'Request order'],

        // ─── Homepage — Hero ────────────────────────────────────
        ['home_hero_kicker', 'Home — Hero Kicker', 'home', 'text', 'Handyman Expertise'],
        ['home_hero_title', 'Home — Hero Title', 'home', 'text', 'Have a Household Problem?'],
        ['home_hero_text', 'Home — Hero Text', 'home', 'textarea', 'Since we started, we have worked hard to earn a reputation for dependable service, quality repairs, and honest communication.'],
        ['home_hero_btn', 'Home — Hero Button', 'home', 'text', 'View All Services'],
        ['home_hero_btn_url', 'Home — Hero Button URL', 'home', 'text', '/services'],
        ['home_hero_slide_1_image', 'Home — Hero Slide 1 Image', 'home', 'text', 'images/slides/home-electrician.png'],
        ['home_hero_slide_1_alt', 'Home — Hero Slide 1 Alt Text', 'home', 'text', 'Electrician ready for a home service visit'],
        ['home_hero_slide_2_image', 'Home — Hero Slide 2 Image', 'home', 'text', 'images/slides/home-painter.png'],
        ['home_hero_slide_2_alt', 'Home — Hero Slide 2 Alt Text', 'home', 'text', 'Professional painter working in a home'],
        ['home_hero_slide_3_image', 'Home — Hero Slide 3 Image', 'home', 'text', 'images/slides/home-technician.png'],
        ['home_hero_slide_3_alt', 'Home — Hero Slide 3 Alt Text', 'home', 'text', 'Home maintenance technician at work'],

        // ─── Homepage — Appointment Form ────────────────────────
        ['home_appointment_title', 'Home — Appointment Title', 'home', 'text', 'Schedule an Appointment'],
        ['home_form_name_plh', 'Home — Form Name Placeholder', 'home', 'text', 'Name:'],
        ['home_form_email_plh', 'Home — Form Email Placeholder', 'home', 'text', 'Email:'],
        ['home_form_phone_plh', 'Home — Form Phone Placeholder', 'home', 'text', 'Phone:'],
        ['home_form_address_plh', 'Home — Form Address Placeholder', 'home', 'text', 'Address:'],
        ['home_form_service_plh', 'Home — Form Service Placeholder', 'home', 'text', 'Select a service'],
        ['home_form_date_label', 'Home — Form Date Label', 'home', 'text', 'Preferred date'],
        ['home_form_time_plh', 'Home — Form Time Placeholder', 'home', 'text', 'Select time'],
        ['home_form_time_morning', 'Home — Form Time Morning', 'home', 'text', 'Morning'],
        ['home_form_time_afternoon', 'Home — Form Time Afternoon', 'home', 'text', 'Afternoon'],
        ['home_form_time_evening', 'Home — Form Time Evening', 'home', 'text', 'Evening'],
        ['home_form_comments_plh', 'Home — Form Comments Placeholder', 'home', 'text', 'Comments:'],
        ['home_form_submit', 'Home — Form Submit Btn', 'home', 'text', 'Make an Appointment'],

        // ─── Homepage — About ───────────────────────────────────
        ['home_about_kicker', 'Home — About Kicker', 'home', 'text', 'Welcome to Our Company'],
        ['home_about_title', 'Home — About Title', 'home', 'text', 'Trusted Repair Experts for Over 30 Years.'],
        ['home_about_lead', 'Home — About Lead', 'home', 'text', 'Service Area: Northern Virginia, Washington DC, and Maryland'],
        ['home_about_text', 'Home — About Text', 'home', 'textarea', 'Our team helps homeowners keep their spaces safe, comfortable, and working properly with prompt repairs, careful inspections, and clear recommendations.'],
        ['home_about_btn', 'Home — About Button', 'home', 'text', 'View All Services'],
        ['home_about_btn_url', 'Home — About Button URL', 'home', 'text', '/services'],
        ['home_about_image_1', 'Home — About Image 1 URL', 'home', 'text', 'https://images.unsplash.com/photo-1621905252507-b35492cc74b4?auto=format&fit=crop&w=760&q=85'],
        ['home_about_image_2', 'Home — About Image 2 URL', 'home', 'text', 'https://images.unsplash.com/photo-1607472586893-edb57bdc0e39?auto=format&fit=crop&w=520&q=85'],

        // ─── Homepage — Features ────────────────────────────────
        ['home_feature_1', 'Home — Feature 1', 'home', 'text', 'Highly Professional Staff'],
        ['home_feature_2', 'Home — Feature 2', 'home', 'text', 'Accurate Testing Process'],
        ['home_feature_3', 'Home — Feature 3', 'home', 'text', '100% Satisfaction Guarantee'],
        ['home_feature_4', 'Home — Feature 4', 'home', 'text', 'Unrivaled Workmanship'],
        ['home_feature_5', 'Home — Feature 5', 'home', 'text', 'Quality Control System'],
        ['home_feature_6', 'Home — Feature 6', 'home', 'text', 'Timely Delivery'],
        ['home_feature_cert_title', 'Home — Certified Card Title', 'home', 'text', 'Certified Service'],
        ['home_feature_cert_sub', 'Home — Certified Card Subtitle', 'home', 'text', 'Approved Handyman Repair'],

        // ─── Homepage — Services ────────────────────────────────
        ['home_services_kicker', 'Home — Services Kicker', 'home', 'text', 'Our Services'],
        ['home_services_title', 'Home — Services Title', 'home', 'text', 'Services We Offer'],
        ['home_services_text', 'Home — Services Text', 'home', 'textarea', 'From plumbing and electrical work to painting, cleaning, and remodeling, our specialists handle everyday repairs with reliable scheduling and tidy workmanship.'],
        ['home_services_all_btn', 'Home — Services All Btn', 'home', 'text', 'View All Services'],
        ['home_services_all_url', 'Home — Services All URL', 'home', 'text', '/services'],

        // ─── Homepage — Stats ────────────────────────────────────
        ['home_stat_1_number', 'Home — Stat 1 Number', 'home', 'text', '50+'],
        ['home_stat_1_label', 'Home — Stat 1 Label', 'home', 'text', 'Team Members'],
        ['home_stat_2_number', 'Home — Stat 2 Number', 'home', 'text', '1700+'],
        ['home_stat_2_label', 'Home — Stat 2 Label', 'home', 'text', 'Projects Completed'],
        ['home_stat_3_number', 'Home — Stat 3 Number', 'home', 'text', '20+'],
        ['home_stat_3_label', 'Home — Stat 3 Label', 'home', 'text', 'Service Branches'],
        ['home_stat_4_number', 'Home — Stat 4 Number', 'home', 'text', '1500+'],
        ['home_stat_4_label', 'Home — Stat 4 Label', 'home', 'text', 'Satisfied Clients'],

        // ─── Homepage — CTA ─────────────────────────────────────
        ['home_cta_text', 'Home — CTA Text', 'home', 'text', 'You Will be Satisfied With Our Work.'],
        ['home_cta_title', 'Home — CTA Title', 'home', 'text', 'Contact Us Today and Help Is on the Way'],
        ['home_cta_btn', 'Home — CTA Button', 'home', 'text', 'Request a Free Estimate'],
        ['home_cta_btn_url', 'Home — CTA Button URL', 'home', 'text', '/booking'],

        // ─── Homepage — Blog / News ─────────────────────────────
        ['home_news_kicker', 'Home — News Kicker', 'home', 'text', 'Company News'],
        ['home_news_title', 'Home — News Title', 'home', 'text', 'Latest Articles & Blogs'],
        ['home_news_text', 'Home — News Text', 'home', 'textarea', 'Need repair or replacement help? Call 1-800-456-7890 and speak with a Drillpop specialist today.'],
        ['home_news_btn', 'Home — News Button', 'home', 'text', 'Explore More'],
        ['home_news_btn_url', 'Home — News Button URL', 'home', 'text', '/blog'],
        ['home_article_1_image', 'Home — Article 1 Image', 'home', 'text', 'https://images.unsplash.com/photo-1607400201515-c2c41c07d307?auto=format&fit=crop&w=760&q=85'],
        ['home_article_1_title', 'Home — Article 1 Title', 'home', 'text', 'How our team solves common household repair issues.'],
        ['home_article_2_image', 'Home — Article 2 Image', 'home', 'text', 'https://images.unsplash.com/photo-1581578731548-c64695cc6952?auto=format&fit=crop&w=760&q=85'],
        ['home_article_2_title', 'Home — Article 2 Title', 'home', 'text', 'When to call a handyman for plumbing maintenance.'],
        ['home_article_tag', 'Home — Article Tag', 'home', 'text', 'Company Insights'],
        ['home_article_date', 'Home — Article Date', 'home', 'text', 'March 07, 2022'],
        ['home_article_link', 'Home — Article Link Text', 'home', 'text', 'Continue Reading'],

        // ─── Homepage — Coupons ─────────────────────────────────
        ['home_coupons_kicker', 'Home — Coupons Kicker', 'home', 'text', 'Discounts & Offers'],
        ['home_coupons_title', 'Home — Coupons Title', 'home', 'text', 'Get Coupons'],
        ['home_coupons_text', 'Home — Coupons Text', 'home', 'textarea', 'Use our current offers to save on your next home repair visit. Ask our team which coupon applies when you schedule service.'],
        ['home_coupon_1_amount', 'Home — Coupon 1 Amount', 'home', 'text', '$30'],
        ['home_coupon_1_off', 'Home — Coupon 1 Off Label', 'home', 'text', 'Off'],
        ['home_coupon_1_title', 'Home — Coupon 1 Title', 'home', 'text', 'New Faucet Replacement'],
        ['home_coupon_1_tag', 'Home — Coupon 1 Tag', 'home', 'text', 'All Repair Coupons'],
        ['home_coupon_2_amount', 'Home — Coupon 2 Amount', 'home', 'text', '$15'],
        ['home_coupon_2_off', 'Home — Coupon 2 Off Label', 'home', 'text', 'Off'],
        ['home_coupon_2_title', 'Home — Coupon 2 Title', 'home', 'text', 'Water Filter Installation'],
        ['home_coupon_2_tag', 'Home — Coupon 2 Tag', 'home', 'text', 'All Repair Coupons'],

        // ─── Homepage — Clients ─────────────────────────────────
        ['home_clients_kicker', 'Home — Clients Kicker', 'home', 'text', 'Trusted by Our Clients'],
        ['home_client_1', 'Home — Client 1', 'home', 'text', 'Endomate'],
        ['home_client_2', 'Home — Client 2', 'home', 'text', 'SkyMan'],
        ['home_client_3', 'Home — Client 3', 'home', 'text', 'Assate'],
        ['home_client_4', 'Home — Client 4', 'home', 'text', 'Dcromin'],
        ['home_client_5', 'Home — Client 5', 'home', 'text', 'Amleh'],

        // ─── About Page ─────────────────────────────────────────
        ['about_hero_kicker', 'About — Hero Kicker', 'about', 'text', 'About Drillpop'],
        ['about_hero_title', 'About — Hero Title', 'about', 'text', 'Reliable repair crews for busy homes.'],
        ['about_hero_text', 'About — Hero Text', 'about', 'textarea', 'We bring organized scheduling, careful workmanship, and practical repair advice to every visit.'],
        ['about_hero_btn', 'About — Hero Button', 'about', 'text', 'Book a Visit'],
        ['about_hero_image', 'About — Hero Image URL', 'about', 'text', 'https://images.unsplash.com/photo-1621905252507-b35492cc74b4?auto=format&fit=crop&w=760&q=85'],
        ['about_standard_kicker', 'About — Standard Kicker', 'about', 'text', 'Our Standard'],
        ['about_standard_title', 'About — Standard Title', 'about', 'text', 'Clear quotes, tidy work, and repairs that hold up.'],
        ['about_standard_text', 'About — Standard Text', 'about', 'textarea', 'Drillpop handles plumbing, electrical, painting, door, window, cleaning, and maintenance tasks with trained specialists who respect your time and your space.'],
        ['about_card_1_title', 'About — Card 1 Title', 'about', 'text', 'Prepared Crews'],
        ['about_card_1_text', 'About — Card 1 Text', 'about', 'textarea', 'Every job starts with the right materials, notes, and schedule.'],
        ['about_card_2_title', 'About — Card 2 Title', 'about', 'text', 'Home First'],
        ['about_card_2_text', 'About — Card 2 Text', 'about', 'textarea', 'We protect floors, clean work areas, and explain next steps clearly.'],
        ['about_card_3_title', 'About — Card 3 Title', 'about', 'text', 'Fast Support'],
        ['about_card_3_text', 'About — Card 3 Text', 'about', 'textarea', 'Our office keeps appointments moving and follow-ups simple.'],
        ['about_card_4_title', 'About — Card 4 Title', 'about', 'text', 'Broad Skillset'],
        ['about_card_4_text', 'About — Card 4 Text', 'about', 'textarea', 'One trusted team for the small repairs that keep homes working.'],

        // ─── Services Page ──────────────────────────────────────
        ['services_hero_kicker', 'Services — Hero Kicker', 'services', 'text', 'Our Services'],
        ['services_hero_title', 'Services — Hero Title', 'services', 'text', 'One team for everyday repairs.'],
        ['services_hero_text', 'Services — Hero Text', 'services', 'textarea', 'Choose the service you need and we will match the right Drillpop specialist to your home.'],
        ['services_hero_image', 'Services — Hero Image URL', 'services', 'text', 'https://images.unsplash.com/photo-1607400201515-c2c41c07d307?auto=format&fit=crop&w=760&q=85'],

        // ─── Projects Page ──────────────────────────────────────
        ['projects_hero_kicker', 'Projects — Hero Kicker', 'projects', 'text', 'Projects'],
        ['projects_hero_title', 'Projects — Hero Title', 'projects', 'text', 'Finished work with practical results.'],
        ['projects_hero_text', 'Projects — Hero Text', 'projects', 'textarea', 'Browse examples of the home repair, maintenance, and improvement jobs our team handles every week.'],
        ['projects_hero_image', 'Projects — Hero Image URL', 'projects', 'text', 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=760&q=85'],

        // ─── Blog Page ──────────────────────────────────────────
        ['blog_hero_kicker', 'Blog — Hero Kicker', 'blog', 'text', 'Company News'],
        ['blog_hero_title', 'Blog — Hero Title', 'blog', 'text', 'Helpful repair notes from Drillpop.'],
        ['blog_hero_text', 'Blog — Hero Text', 'blog', 'textarea', 'Short guides for preventing common home issues and knowing when it is time to call a specialist.'],
        ['blog_hero_image', 'Blog — Hero Image URL', 'blog', 'text', 'https://images.unsplash.com/photo-1591955506264-3f5a6834570a?auto=format&fit=crop&w=760&q=85'],
        ['blog_article_1_image', 'Blog — Article 1 Image', 'blog', 'text', 'https://images.unsplash.com/photo-1607400201515-c2c41c07d307?auto=format&fit=crop&w=760&q=85'],
        ['blog_article_1_title', 'Blog — Article 1 Title', 'blog', 'text', 'How we solve common household repair problems.'],
        ['blog_article_1_text', 'Blog — Article 1 Text', 'blog', 'textarea', 'A look at how simple preparation helps technicians finish work faster and cleaner.'],
        ['blog_article_2_image', 'Blog — Article 2 Image', 'blog', 'text', 'https://images.unsplash.com/photo-1581578731548-c64695cc6952?auto=format&fit=crop&w=760&q=85'],
        ['blog_article_2_title', 'Blog — Article 2 Title', 'blog', 'text', 'When to call for plumbing maintenance.'],
        ['blog_article_2_text', 'Blog — Article 2 Text', 'blog', 'textarea', 'The early signs that a leak, clog, or fixture issue needs professional attention.'],
        ['blog_article_3_image', 'Blog — Article 3 Image', 'blog', 'text', 'https://images.unsplash.com/photo-1621905252507-b35492cc74b4?auto=format&fit=crop&w=760&q=85'],
        ['blog_article_3_title', 'Blog — Article 3 Title', 'blog', 'text', 'What to prepare before a handyman visit.'],
        ['blog_article_3_text', 'Blog — Article 3 Text', 'blog', 'textarea', 'A quick checklist that helps homeowners get the most from a scheduled appointment.'],
        ['blog_article_tag', 'Blog — Article Tag', 'blog', 'text', 'Company Insights'],
        ['blog_article_link', 'Blog — Article Link Text', 'blog', 'text', 'Ask Drillpop'],

        // ─── Contact Page ───────────────────────────────────────
        ['contact_hero_kicker', 'Contact — Hero Kicker', 'contact', 'text', 'Contact Us'],
        ['contact_hero_title', 'Contact — Hero Title', 'contact', 'text', 'Talk to the Drillpop team.'],
        ['contact_hero_text', 'Contact — Hero Text', 'contact', 'textarea', 'Call, email, or schedule a visit. We will help route your request to the right repair specialist.'],
        ['contact_hero_btn', 'Contact — Hero Button', 'contact', 'text', 'Request Service'],
        ['contact_hero_image', 'Contact — Hero Image URL', 'contact', 'text', 'https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=760&q=85'],
        ['contact_card_1_title', 'Contact — Card 1 Title', 'contact', 'text', 'Call Us Today'],
        ['contact_card_1_value', 'Contact — Card 1 Value', 'contact', 'text', '1-800-456-7890'],
        ['contact_card_2_title', 'Contact — Card 2 Title', 'contact', 'text', 'Email Us'],
        ['contact_card_2_value', 'Contact — Card 2 Value', 'contact', 'text', 'info@drillpop.com'],
        ['contact_card_3_title', 'Contact — Card 3 Title', 'contact', 'text', 'Service Area'],
        ['contact_card_3_value', 'Contact — Card 3 Value', 'contact', 'text', 'Northern Virginia, Washington DC, and Maryland'],

        // ─── Booking Page ───────────────────────────────────────
        ['booking_hero_kicker', 'Booking — Hero Kicker', 'booking', 'text', 'Booking'],
        ['booking_hero_title', 'Booking — Hero Title', 'booking', 'text', 'Schedule a Drillpop appointment.'],
        ['booking_hero_text', 'Booking — Hero Text', 'booking', 'textarea', 'Tell us what needs attention and our team will call you to confirm timing, access, and service details.'],
        ['booking_hero_image', 'Booking — Hero Image URL', 'booking', 'text', 'https://images.unsplash.com/photo-1581578731548-c64695cc6952?auto=format&fit=crop&w=760&q=85'],
        ['booking_note_kicker', 'Booking — Note Kicker', 'booking', 'text', 'Fast Estimate'],
        ['booking_note_title', 'Booking — Note Title', 'booking', 'text', 'Help is on the way.'],
        ['booking_note_text', 'Booking — Note Text', 'booking', 'textarea', 'Use the form and include any useful details, such as fixture type, room, urgency, parking, or access notes.'],

        // ─── Shop Page ──────────────────────────────────────────
        ['shop_eyebrow', 'Shop — Eyebrow', 'shop', 'text', 'Tools selected by tradespeople'],
        ['shop_title', 'Shop — Title', 'shop', 'text', 'Good work starts with the right tools.'],
        ['shop_text', 'Shop — Text', 'shop', 'textarea', 'Reliable tools and workshop essentials picked by the Drillpop crew for everyday home repairs and projects.'],
        ['shop_perk_1', 'Shop — Perk 1', 'shop', 'text', 'Fast delivery'],
        ['shop_perk_2', 'Shop — Perk 2', 'shop', 'text', '30-day returns'],
        ['shop_perk_3', 'Shop — Perk 3', 'shop', 'text', '1-year cover'],
        ['shop_catalog_title', 'Shop — Catalog Title', 'shop', 'text', 'Built to get it done'],
        ['shop_catalog_subtitle', 'Shop — Catalog Subtitle', 'shop', 'text', 'Shop our essentials'],
        ['shop_support_title', 'Shop — Support Title', 'shop', 'text', 'Need a little help?'],
        ['shop_support_text', 'Shop — Support Text', 'shop', 'textarea', 'Ask someone who uses the tools.'],
        ['shop_slide_1_image', 'Shop — Slide 1 Image', 'shop', 'text', 'images/slides/shop-power-tools.png'],
        ['shop_slide_1_alt', 'Shop — Slide 1 Alt Text', 'shop', 'text', 'Professional power tools'],
        ['shop_slide_1_price', 'Shop — Slide 1 Price', 'shop', 'text', 'KSH 89'],
        ['shop_slide_2_image', 'Shop — Slide 2 Image', 'shop', 'text', 'images/slides/shop-drill.png'],
        ['shop_slide_2_alt', 'Shop — Slide 2 Alt Text', 'shop', 'text', 'Cordless drill ready for use'],
        ['shop_slide_2_price', 'Shop — Slide 2 Price', 'shop', 'text', 'KSH 129'],
        ['shop_slide_3_image', 'Shop — Slide 3 Image', 'shop', 'text', 'images/slides/shop-toolkit.png'],
        ['shop_slide_3_alt', 'Shop — Slide 3 Alt Text', 'shop', 'text', 'Professional hand tool collection'],
        ['shop_slide_3_price', 'Shop — Slide 3 Price', 'shop', 'text', 'KSH 54'],

        // ─── Footer ─────────────────────────────────────────────
        ['footer_newsletter_label', 'Footer — Newsletter Label', 'footer', 'text', 'Subscribe to our newsletter'],
        ['footer_useful_links_title', 'Footer — Useful Links Title', 'footer', 'text', 'Useful Links'],
        ['footer_services_title', 'Footer — Services Title', 'footer', 'text', 'Services'],
        ['footer_link_home', 'Footer — Link Home', 'footer', 'text', 'Home'],
        ['footer_link_about', 'Footer — Link About', 'footer', 'text', 'About Us'],
        ['footer_link_shop', 'Footer — Link Shop', 'footer', 'text', 'Shop Tools'],
        ['footer_link_booking', 'Footer — Link Booking', 'footer', 'text', 'Schedule an Appointment'],
        ['footer_link_projects', 'Footer — Link Testimonials', 'footer', 'text', 'Testimonials'],
        ['footer_link_contact', 'Footer — Link Contact', 'footer', 'text', 'Contact Us'],
        ['footer_service_1', 'Footer — Service 1', 'footer', 'text', 'Home Maintenance'],
        ['footer_service_2', 'Footer — Service 2', 'footer', 'text', 'Electrical Service'],
        ['footer_service_3', 'Footer — Service 3', 'footer', 'text', 'Plumbing Service'],
        ['footer_service_4', 'Footer — Service 4', 'footer', 'text', 'Garden Service'],
        ['footer_service_5', 'Footer — Service 5', 'footer', 'text', 'Painting Service'],
    ];

    public function run(): void
    {
        $sort = 0;

        foreach ($this->blocks as [$key, $label, $page, $type, $value]) {
            ContentBlock::updateOrCreate(
                ['key' => $key],
                [
                    'label' => $label,
                    'page' => $page,
                    'type' => $type,
                    'value' => $value,
                    'sort_order' => $sort++,
                    'is_active' => true,
                ]
            );
        }
    }
}
