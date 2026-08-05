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
        ['site_phone', 'Phone Number', 'site', 'text', '0797 339764'],
        ['site_email', 'Email Address', 'site', 'text', 'info@drillpop.co.ke'],
        ['site_address', 'Street Address', 'site', 'text', 'kijabe Streets, Norfolk Towers'],
        ['site_service_area', 'Service Area', 'site', 'text', 'kijabe Streets, Norfolk Towers'],
        ['footer_copyright', 'Footer Copyright', 'site', 'text', '&copy; 2026 Drillpop. All rights reserved.'],
        ['footer_privacy', 'Footer Privacy / Terms', 'site', 'text', 'Privacy Policy | Terms and Conditions'],

        ['home_meta_title', 'Home SEO Title', 'seo', 'text', 'Drillpop Solutions | Starlink, CCTV, Access Control & Network Installation'],
        ['home_meta_description', 'Home SEO Description', 'seo', 'textarea', 'Book Drillpop Solutions for Starlink installation, CCTV, biometric access control, gate intercoms, TV mounting, internet extension, and network boosters.'],
        ['about_meta_title', 'About SEO Title', 'seo', 'text', 'About Drillpop Solutions | Security & Connectivity Installers'],
        ['about_meta_description', 'About SEO Description', 'seo', 'textarea', 'Learn about Drillpop Solutions, a security and connectivity installation team for Starlink, CCTV, access control, intercoms, TV mounting, internet extension, and network boosters.'],
        ['services_meta_title', 'Services SEO Title', 'seo', 'text', 'Installation Services | Starlink, CCTV, Access Control & Networks'],
        ['services_meta_description', 'Services SEO Description', 'seo', 'textarea', 'Explore Drillpop installation services including Starlink setup, CCTV installation, biometric access control, gate intercoms, TV mounting, internet extension, and network boosters.'],
        ['projects_meta_title', 'Projects SEO Title', 'seo', 'text', 'Drillpop Projects | Starlink, TV Mounting, CCTV & Network Work'],
        ['projects_meta_description', 'Projects SEO Description', 'seo', 'textarea', 'View Drillpop project examples across Starlink installation, TV mounting, network setup, CCTV, access control, and gate intercom systems.'],
        ['booking_meta_title', 'Booking SEO Title', 'seo', 'text', 'Book an Installation Visit | Drillpop Solutions'],
        ['booking_meta_description', 'Booking SEO Description', 'seo', 'textarea', 'Schedule a Drillpop installation visit for Starlink, CCTV, biometric access control, gate intercoms, TV mounting, internet extension, or network booster work.'],
        ['contact_meta_title', 'Contact SEO Title', 'seo', 'text', 'Contact Drillpop Solutions | Installation Support'],
        ['contact_meta_description', 'Contact SEO Description', 'seo', 'textarea', 'Contact Drillpop Solutions for Starlink, CCTV, access control, intercom, TV mounting, internet extension, and network booster installation support in kijabe Streets, Norfolk Towers.'],
        ['shop_meta_title', 'Shop SEO Title', 'seo', 'text', 'Shop Installation Equipment | Drillpop Solutions'],
        ['shop_meta_description', 'Shop SEO Description', 'seo', 'textarea', 'Shop selected installation essentials for security, connectivity, Starlink, CCTV, access control, intercoms, TV mounting, internet extension, and network booster work.'],

        // ─── Navigation ──────────────────────────────────────────
        ['nav_home', 'Nav — Home', 'nav', 'text', 'Home'],
        ['nav_about', 'Nav — About Us', 'nav', 'text', 'About Us'],
        ['nav_services', 'Nav — Services', 'nav', 'text', 'Services'],
        ['nav_shop', 'Nav — Shop', 'nav', 'text', 'Shop'],
        ['nav_projects', 'Nav — Projects', 'nav', 'text', 'Projects'],
        ['nav_booking', 'Nav — Booking', 'nav', 'text', 'Booking'],
        ['nav_contact', 'Nav — Contact Us', 'nav', 'text', 'Contact Us'],

        // ─── Header ──────────────────────────────────────────────
        ['header_email_label', 'Header — Email Label', 'header', 'text', 'Email Us:'],
        ['header_phone_label', 'Header — Phone Label', 'header', 'text', 'Call Us Today:'],
        ['header_book_btn', 'Header — Book Appointment Btn', 'header', 'text', 'Book Appointment'],
        ['header_cart_label', 'Header — Cart Label', 'header', 'text', 'Your order'],
        ['header_cart_title', 'Header — Cart Title', 'header', 'text', 'Shopping cart'],
        ['header_cart_empty', 'Header — Cart Empty Text', 'header', 'textarea', 'Your cart is ready'],
        ['header_cart_empty_sub', 'Header — Cart Empty Subtext', 'header', 'textarea', 'Add a few installation essentials and they will show up here.'],
        ['header_cart_subtotal', 'Header — Cart Subtotal Label', 'header', 'text', 'Subtotal'],
        ['header_cart_taxes', 'Header — Cart Tax Notice', 'header', 'textarea', 'Taxes and delivery are confirmed with your order.'],
        ['header_cart_checkout', 'Header — Cart Checkout Btn', 'header', 'text', 'Request order'],
        ['header_cart_subject', 'Header — Cart Email Subject', 'header', 'text', 'Drillpop product order'],
        ['header_cart_email_intro', 'Header — Cart Email Intro', 'header', 'textarea', 'Hello Drillpop, I would like to order:'],
        ['header_cart_email_total', 'Header — Cart Email Total Label', 'header', 'text', 'Estimated subtotal:'],
        ['header_cart_added_suffix', 'Header — Cart Added Toast Suffix', 'header', 'text', 'added to your cart'],

        // ─── Homepage — Hero ────────────────────────────────────
        ['home_hero_kicker', 'Home — Hero Kicker', 'home', 'text', 'Starlink Installation'],
        ['home_hero_title', 'Home — Hero Title', 'home', 'text', 'Reliable Starlink Setup for Homes and Businesses'],
        ['home_hero_text', 'Home — Hero Text', 'home', 'textarea', 'Get professional Starlink mounting, open-sky positioning, cable routing, and connection setup from the Drillpop team.'],
        ['home_hero_btn', 'Home — Hero Button', 'home', 'text', 'View All Services'],
        ['home_hero_btn_url', 'Home — Hero Button URL', 'home', 'text', '/services'],
        ['home_hero_slide_1_image', 'Home — Hero Slide 1 Image', 'home', 'text', 'images/projects/hero-starlink-coastal-installation.webp'],
        ['home_hero_slide_1_alt', 'Home — Hero Slide 1 Alt Text', 'home', 'text', 'Starlink installed on a coastal rooftop'],
        ['home_hero_slide_2_image', 'Home — Hero Slide 2 Image', 'home', 'text', 'images/projects/service-biometric-access-control.webp'],
        ['home_hero_slide_2_alt', 'Home — Hero Slide 2 Alt Text', 'home', 'text', 'Finger touching a biometric access control reader'],
        ['home_hero_slide_2_label', 'Home — Hero Slide 2 Label', 'home', 'text', 'Biometric Access Control'],
        ['home_hero_slide_2_title', 'Home — Hero Slide 2 Title', 'home', 'text', 'Secure Entry With Biometric Access Control'],
        ['home_hero_slide_2_text', 'Home — Hero Slide 2 Text', 'home', 'textarea', 'Install fingerprint, card, and PIN access systems for offices, apartments, gates, and controlled rooms.'],
        ['home_hero_slide_3_image', 'Home — Hero Slide 3 Image', 'home', 'text', 'images/projects/hero-cctv-installation.webp'],
        ['home_hero_slide_3_alt', 'Home — Hero Slide 3 Alt Text', 'home', 'text', 'Technician installing a CCTV camera'],
        ['home_hero_slide_3_label', 'Home — Hero Slide 3 Label', 'home', 'text', 'CCTV Installation'],
        ['home_hero_slide_3_title', 'Home — Hero Slide 3 Title', 'home', 'text', 'CCTV Cameras Installed for Clear Monitoring'],
        ['home_hero_slide_3_text', 'Home — Hero Slide 3 Text', 'home', 'textarea', 'We position cameras, run cabling, connect recording systems, and configure viewing for reliable property monitoring.'],
        ['home_hero_slide_4_image', 'Home — Hero Slide 4 Image', 'home', 'text', 'images/projects/service-gate-intercom-system.webp'],
        ['home_hero_slide_4_alt', 'Home — Hero Slide 4 Alt Text', 'home', 'text', 'Gate video intercom system at an entrance'],
        ['home_hero_slide_4_label', 'Home — Hero Slide 4 Label', 'home', 'text', 'Gate Intercom Systems'],
        ['home_hero_slide_4_title', 'Home — Hero Slide 4 Title', 'home', 'text', 'Gate Intercom System Installation'],
        ['home_hero_slide_4_text', 'Home — Hero Slide 4 Text', 'home', 'textarea', 'Gate audio and video intercom systems installed neatly for entrances and access points.'],
        ['home_hero_slide_5_image', 'Home — Hero Slide 5 Image', 'home', 'text', 'images/projects/service-tv-mounting-media-wall.webp'],
        ['home_hero_slide_5_alt', 'Home — Hero Slide 5 Alt Text', 'home', 'text', 'Modern media wall prepared for TV mounting'],
        ['home_hero_slide_5_label', 'Home — Hero Slide 5 Label', 'home', 'text', 'TV Mounting'],
        ['home_hero_slide_5_title', 'Home — Hero Slide 5 Title', 'home', 'text', 'Clean TV Mounting for Modern Walls'],
        ['home_hero_slide_5_text', 'Home — Hero Slide 5 Text', 'home', 'textarea', 'We install brackets, align screens, and organize cables for clean TV setups in homes, offices, lounges, and workspaces.'],
        ['home_hero_slide_6_image', 'Home — Hero Slide 6 Image', 'home', 'text', 'images/projects/service-internet-extension.webp'],
        ['home_hero_slide_6_alt', 'Home — Hero Slide 6 Alt Text', 'home', 'text', 'Ethernet cable connected to an internet port'],
        ['home_hero_slide_6_label', 'Home — Hero Slide 6 Label', 'home', 'text', 'Internet Extension'],
        ['home_hero_slide_6_title', 'Home — Hero Slide 6 Title', 'home', 'text', 'Extend Internet Coverage Where You Need It'],
        ['home_hero_slide_6_text', 'Home — Hero Slide 6 Text', 'home', 'textarea', 'Improve connectivity across rooms, offices, and outdoor spaces with neat cabling, router extension, and access point setup.'],
        ['home_hero_slide_7_image', 'Home — Hero Slide 7 Image', 'home', 'text', 'images/projects/service-network-boosters.webp'],
        ['home_hero_slide_7_alt', 'Home — Hero Slide 7 Alt Text', 'home', 'text', 'Network cables connected to a switch'],
        ['home_hero_slide_7_label', 'Home — Hero Slide 7 Label', 'home', 'text', 'Network Boosters'],
        ['home_hero_slide_7_title', 'Home — Hero Slide 7 Title', 'home', 'text', 'Stronger Network Coverage Across Your Property'],
        ['home_hero_slide_7_text', 'Home — Hero Slide 7 Text', 'home', 'textarea', 'Fix weak signal zones with practical booster placement, network equipment setup, and tidy connectivity work.'],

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
        ['home_about_title', 'Home — About Title', 'home', 'text', 'Trusted Installation Experts for Modern Properties.'],
        ['home_about_lead', 'Home — About Lead', 'home', 'text', 'Service Area: kijabe Streets, Norfolk Towers'],
        ['home_about_text', 'Home — About Text', 'home', 'textarea', 'Our team helps homes and businesses improve security, connectivity, and everyday convenience with careful installation work and clear recommendations.'],
        ['home_about_btn', 'Home — About Button', 'home', 'text', 'View All Services'],
        ['home_about_btn_url', 'Home — About Button URL', 'home', 'text', '/services'],
        ['home_about_image_1', 'Home — About Image 1 URL', 'home', 'text', 'images/projects/network-power-equipment-setup.webp'],
        ['home_about_image_2', 'Home — About Image 2 URL', 'home', 'text', 'https://images.unsplash.com/photo-1607472586893-edb57bdc0e39?auto=format&fit=crop&w=520&q=85'],

        // ─── Homepage — Features ────────────────────────────────
        ['home_feature_1', 'Home — Feature 1', 'home', 'text', 'Highly Professional Staff'],
        ['home_feature_2', 'Home — Feature 2', 'home', 'text', 'Accurate Testing Process'],
        ['home_feature_3', 'Home — Feature 3', 'home', 'text', '100% Satisfaction Guarantee'],
        ['home_feature_4', 'Home — Feature 4', 'home', 'text', 'Unrivaled Workmanship'],
        ['home_feature_5', 'Home — Feature 5', 'home', 'text', 'Quality Control System'],
        ['home_feature_6', 'Home — Feature 6', 'home', 'text', 'Timely Delivery'],
        ['home_feature_cert_title', 'Home — Certified Card Title', 'home', 'text', 'Certified Service'],
        ['home_feature_cert_sub', 'Home — Certified Card Subtitle', 'home', 'text', 'Approved Security and Connectivity Installer'],

        // ─── Homepage — Services ────────────────────────────────
        ['home_services_kicker', 'Home — Services Kicker', 'home', 'text', 'Our Services'],
        ['home_services_title', 'Home — Services Title', 'home', 'text', 'Services We Offer'],
        ['home_services_text', 'Home — Services Text', 'home', 'textarea', 'From biometric access control and CCTV to intercoms, TV mounting, internet extension, Starlink, and network boosters, our technicians install practical systems with clean workmanship.'],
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

        // ─── Homepage — Coupons ─────────────────────────────────
        ['home_coupons_kicker', 'Home — Coupons Kicker', 'home', 'text', 'Discounts & Offers'],
        ['home_coupons_title', 'Home — Coupons Title', 'home', 'text', 'Get Coupons'],
        ['home_coupons_text', 'Home — Coupons Text', 'home', 'textarea', 'Use our current offers to save on your next installation visit. Ask our team which coupon applies when you schedule service.'],
        ['home_coupon_1_amount', 'Home — Coupon 1 Amount', 'home', 'text', '$30'],
        ['home_coupon_1_off', 'Home — Coupon 1 Off Label', 'home', 'text', 'Off'],
        ['home_coupon_1_title', 'Home — Coupon 1 Title', 'home', 'text', 'New CCTV Installation'],
        ['home_coupon_1_tag', 'Home — Coupon 1 Tag', 'home', 'text', 'All Installation Coupons'],
        ['home_coupon_2_amount', 'Home — Coupon 2 Amount', 'home', 'text', '$15'],
        ['home_coupon_2_off', 'Home — Coupon 2 Off Label', 'home', 'text', 'Off'],
        ['home_coupon_2_title', 'Home — Coupon 2 Title', 'home', 'text', 'Network Booster Installation'],
        ['home_coupon_2_tag', 'Home — Coupon 2 Tag', 'home', 'text', 'All Installation Coupons'],

        // ─── Homepage — Clients ─────────────────────────────────
        ['home_clients_kicker', 'Home — Clients Kicker', 'home', 'text', 'Trusted by Our Clients'],
        ['home_client_1', 'Home — Client 1', 'home', 'text', 'Endomate'],
        ['home_client_2', 'Home — Client 2', 'home', 'text', 'SkyMan'],
        ['home_client_3', 'Home — Client 3', 'home', 'text', 'Assate'],
        ['home_client_4', 'Home — Client 4', 'home', 'text', 'Dcromin'],
        ['home_client_5', 'Home — Client 5', 'home', 'text', 'Amleh'],

        // ─── About Page ─────────────────────────────────────────
        ['about_hero_kicker', 'About — Hero Kicker', 'about', 'text', 'About Drillpop'],
        ['about_hero_title', 'About - Hero Title', 'about', 'text', 'Security and connectivity installations done cleanly.'],
        ['about_hero_text', 'About - Hero Text', 'about', 'textarea', 'Drillpop helps homes, offices, apartments, and businesses stay connected and protected with Starlink, CCTV, biometric access control, gate intercoms, TV mounting, internet extension, and network booster installations.'],
        ['about_hero_btn', 'About — Hero Button', 'about', 'text', 'Book a Visit'],
        ['about_hero_image', 'About - Hero Image URL', 'about', 'text', 'images/projects/hero-starlink-coastal-installation.webp'],
        ['about_hero_image_2', 'About - Hero Image 2 URL', 'about', 'text', 'images/projects/service-cctv-system.webp'],
        ['about_hero_image_3', 'About - Hero Image 3 URL', 'about', 'text', 'images/projects/service-gate-intercom-system.webp'],
        ['about_hero_image_4', 'About - Hero Image 4 URL', 'about', 'text', 'images/projects/service-tv-mounting-media-wall.webp'],
        ['about_standard_kicker', 'About - Standard Kicker', 'about', 'text', 'Why Clients Choose Drillpop'],
        ['about_standard_title', 'About - Standard Title', 'about', 'text', 'Clean installations, clear advice, and systems that are ready to use.'],
        ['about_standard_text', 'About - Standard Text', 'about', 'textarea', 'Clients call Drillpop when they need practical installation help that connects the full property: reliable Starlink, safer entrances, CCTV coverage, tidy TV mounting, stronger internet reach, and network boosters that are placed where they actually help.'],
        ['about_card_1_title', 'About - Card 1 Title', 'about', 'text', 'Prepared Site Checks'],
        ['about_card_1_text', 'About - Card 1 Text', 'about', 'textarea', 'We review mounting points, cabling routes, signal needs, and access before work begins.'],
        ['about_card_2_title', 'About - Card 2 Title', 'about', 'text', 'Multi-Service Skillset'],
        ['about_card_2_text', 'About - Card 2 Text', 'about', 'textarea', 'One team can handle internet, security, access, and media setup instead of separate installers.'],
        ['about_card_3_title', 'About - Card 3 Title', 'about', 'text', 'Neat Cable Work'],
        ['about_card_3_text', 'About - Card 3 Text', 'about', 'textarea', 'We route and secure cables carefully so the final setup is safe, tidy, and easier to maintain.'],
        ['about_card_4_title', 'About - Card 4 Title', 'about', 'text', 'After-Setup Support'],
        ['about_card_4_text', 'About - Card 4 Text', 'about', 'textarea', 'We confirm the system works and explain the basics before leaving your property.'],

        // ─── Services Page ──────────────────────────────────────
        ['services_hero_kicker', 'Services — Hero Kicker', 'services', 'text', 'Installation Services'],
        ['services_hero_title', 'Services — Hero Title', 'services', 'text', 'Practical security and connectivity services for your property.'],
        ['services_hero_text', 'Services — Hero Text', 'services', 'textarea', 'From Starlink and internet extension to CCTV, biometric access control, gate intercoms, TV mounting, and network boosters, Drillpop installs systems that are neat, usable, and reliable.'],
        ['services_hero_image', 'Services — Hero Image URL', 'services', 'text', 'images/projects/hero-starlink-coastal-installation.webp'],
        ['services_hero_image_2', 'Services — Hero Image 2 URL', 'services', 'text', 'images/projects/service-biometric-access-control.webp'],
        ['services_hero_image_3', 'Services — Hero Image 3 URL', 'services', 'text', 'images/projects/hero-cctv-installation.webp'],
        ['services_hero_image_4', 'Services — Hero Image 4 URL', 'services', 'text', 'images/projects/service-internet-extension.webp'],
        ['services_empty_text', 'Services — Empty Text', 'services', 'text', 'No services available yet.'],

        // ─── Projects Page ──────────────────────────────────────
        ['projects_hero_kicker', 'Projects — Hero Kicker', 'projects', 'text', 'Recent Work'],
        ['projects_hero_title', 'Projects — Hero Title', 'projects', 'text', 'Installed systems you can see and trust.'],
        ['projects_hero_text', 'Projects — Hero Text', 'projects', 'textarea', 'Explore real Drillpop installations, including Starlink mounting, TV mounting, network equipment setup, access systems, and other security and connectivity projects.'],
        ['projects_hero_image', 'Projects — Hero Image URL', 'projects', 'text', 'images/projects/hero-starlink-coastal-installation.webp'],
        ['projects_hero_image_2', 'Projects — Hero Image 2 URL', 'projects', 'text', 'images/projects/featured-tv-bracket-installation.webp'],
        ['projects_hero_image_3', 'Projects — Hero Image 3 URL', 'projects', 'text', 'images/projects/network-power-equipment-setup.webp'],
        ['projects_hero_image_4', 'Projects — Hero Image 4 URL', 'projects', 'text', 'images/projects/service-gate-intercom-system.webp'],
        ['projects_card_label', 'Projects — Card Label', 'projects', 'text', 'Installation Project'],
        ['projects_empty_text', 'Projects — Empty Text', 'projects', 'text', 'No projects available yet.'],

        // ─── Contact Page ───────────────────────────────────────
        ['contact_hero_kicker', 'Contact — Hero Kicker', 'contact', 'text', 'Contact Us'],
        ['contact_hero_title', 'Contact — Hero Title', 'contact', 'text', 'Talk to Drillpop about your installation.'],
        ['contact_hero_text', 'Contact — Hero Text', 'contact', 'textarea', 'Call, email, or book a visit for Starlink, CCTV, access control, intercom, TV mounting, internet extension, or network booster installation support.'],
        ['contact_hero_btn', 'Contact — Hero Button', 'contact', 'text', 'Request Service'],
        ['contact_hero_image', 'Contact — Hero Image URL', 'contact', 'text', 'images/projects/network-power-equipment-setup.webp'],
        ['contact_card_1_title', 'Contact — Card 1 Title', 'contact', 'text', 'Tell Us the Service'],
        ['contact_card_1_value', 'Contact — Card 1 Value', 'contact', 'text', 'Share whether you need Starlink, CCTV, access control, intercom, TV mounting, internet extension, or network boosters.'],
        ['contact_card_2_title', 'Contact — Card 2 Title', 'contact', 'text', 'Share the Site Details'],
        ['contact_card_2_value', 'Contact — Card 2 Value', 'contact', 'text', 'Include your location, property type, mounting point, and any access or cabling details our team should know.'],
        ['contact_card_3_title', 'Contact — Card 3 Title', 'contact', 'text', 'Pick a Preferred Time'],
        ['contact_card_3_value', 'Contact — Card 3 Value', 'contact', 'text', 'Let us know when you are available and Drillpop will follow up to confirm the visit.'],

        // ─── Booking Page ───────────────────────────────────────
        ['booking_hero_kicker', 'Booking — Hero Kicker', 'booking', 'text', 'Booking'],
        ['booking_hero_title', 'Booking — Hero Title', 'booking', 'text', 'Book an installation visit.'],
        ['booking_hero_text', 'Booking — Hero Text', 'booking', 'textarea', 'Tell us the service you need, your location, and your preferred time. Drillpop will confirm the right technician for your Starlink, CCTV, access, TV mounting, internet, or network job.'],
        ['booking_hero_image', 'Booking — Hero Image URL', 'booking', 'text', 'images/projects/hero-tv-mounting-drilling.webp'],
        ['booking_note_kicker', 'Booking — Note Kicker', 'booking', 'text', 'Fast Estimate'],
        ['booking_note_title', 'Booking — Note Title', 'booking', 'text', 'Help is on the way.'],
        ['booking_note_text', 'Booking — Note Text', 'booking', 'textarea', 'Use the form and include useful details such as the installation type, property access, mounting location, cabling route, or preferred visit time.'],

        // ─── Shop Page ──────────────────────────────────────────
        ['shop_eyebrow', 'Shop — Eyebrow', 'shop', 'text', 'Installation essentials'],
        ['shop_title', 'Shop — Title', 'shop', 'text', 'Equipment for secure and connected spaces.'],
        ['shop_text', 'Shop — Text', 'shop', 'textarea', 'Browse installation essentials selected for Starlink, CCTV, access control, intercoms, TV mounting, internet extension, and network booster work.'],
        ['shop_perk_1', 'Shop — Perk 1', 'shop', 'text', 'Fast delivery'],
        ['shop_perk_2', 'Shop — Perk 2', 'shop', 'text', '30-day returns'],
        ['shop_perk_3', 'Shop — Perk 3', 'shop', 'text', '1-year cover'],
        ['shop_hero_action', 'Shop — Hero Action', 'shop', 'text', 'Shop the collection'],
        ['shop_featured_from', 'Shop — Featured From Label', 'shop', 'text', 'Featured from'],
        ['shop_catalog_title', 'Shop — Catalog Title', 'shop', 'text', 'Built for secure, connected spaces'],
        ['shop_catalog_subtitle', 'Shop — Catalog Subtitle', 'shop', 'text', 'Shop installation essentials'],
        ['shop_all_tools', 'Shop — All Equipment Filter', 'shop', 'text', 'All equipment'],
        ['shop_search_placeholder', 'Shop — Search Placeholder', 'shop', 'text', 'Search products'],
        ['shop_empty_title', 'Shop — Empty Title', 'shop', 'text', 'No equipment found'],
        ['shop_empty_text', 'Shop — Empty Text', 'shop', 'textarea', 'Try a different search or browse the complete collection.'],
        ['shop_empty_button', 'Shop — Empty Button', 'shop', 'text', 'View all products'],
        ['shop_product_view', 'Shop — Product View Label', 'shop', 'text', 'View product'],
        ['shop_support_title', 'Shop — Support Title', 'shop', 'text', 'Need a little help?'],
        ['shop_support_text', 'Shop — Support Text', 'shop', 'textarea', 'Ask someone who understands security and connectivity installations.'],
        ['shop_support_button', 'Shop — Support Button', 'shop', 'text', 'Talk to an expert'],
        ['product_quantity_label', 'Product — Quantity Label', 'shop', 'text', 'Quantity'],
        ['product_add_to_cart', 'Product — Add To Cart Button', 'shop', 'text', 'Add to cart'],
        ['product_stock_prefix', 'Product — Stock Prefix', 'shop', 'text', 'In stock'],
        ['product_stock_suffix', 'Product — Stock Suffix', 'shop', 'text', 'ready to dispatch'],
        ['product_reviews_label', 'Product — Reviews Label', 'shop', 'text', 'verified reviews'],
        ['product_assurance_delivery', 'Product — Delivery Assurance', 'shop', 'text', 'Tracked to your door'],
        ['product_assurance_returns_title', 'Product — Returns Title', 'shop', 'text', 'Easy returns'],
        ['product_assurance_returns_text', 'Product — Returns Text', 'shop', 'text', '30-day return window'],
        ['product_assurance_guarantee', 'Product — Guarantee Assurance', 'shop', 'text', 'Drillpop guarantee'],
        ['product_related_kicker', 'Product — Related Kicker', 'shop', 'text', 'More to explore'],
        ['product_related_title', 'Product — Related Title', 'shop', 'text', 'Related products'],
        ['product_related_button', 'Product — Related Button', 'shop', 'text', 'View category'],
        ['shop_slide_1_image', 'Shop — Slide 1 Image', 'shop', 'text', 'images/projects/hero-starlink-coastal-installation.webp'],
        ['shop_slide_1_alt', 'Shop — Slide 1 Alt Text', 'shop', 'text', 'Installation equipment for connectivity work'],
        ['shop_slide_1_price', 'Shop — Slide 1 Price', 'shop', 'text', 'KSH 89'],
        ['shop_slide_2_image', 'Shop — Slide 2 Image', 'shop', 'text', 'images/projects/network-power-equipment-setup.webp'],
        ['shop_slide_2_alt', 'Shop — Slide 2 Alt Text', 'shop', 'text', 'Mounting equipment for installation work'],
        ['shop_slide_2_price', 'Shop — Slide 2 Price', 'shop', 'text', 'KSH 129'],
        ['shop_slide_3_image', 'Shop — Slide 3 Image', 'shop', 'text', 'images/projects/coastal-starlink-installation.webp'],
        ['shop_slide_3_alt', 'Shop — Slide 3 Alt Text', 'shop', 'text', 'Security and network installation equipment'],
        ['shop_slide_3_price', 'Shop — Slide 3 Price', 'shop', 'text', 'KSH 54'],

        // ─── Footer ─────────────────────────────────────────────
        ['footer_newsletter_label', 'Footer — Newsletter Label', 'footer', 'text', 'Subscribe to our newsletter'],
        ['footer_useful_links_title', 'Footer — Useful Links Title', 'footer', 'text', 'Useful Links'],
        ['footer_services_title', 'Footer — Services Title', 'footer', 'text', 'Services'],
        ['footer_link_home', 'Footer — Link Home', 'footer', 'text', 'Home'],
        ['footer_link_about', 'Footer — Link About', 'footer', 'text', 'About Us'],
        ['footer_link_shop', 'Footer — Link Shop', 'footer', 'text', 'Shop Equipment'],
        ['footer_link_booking', 'Footer — Link Booking', 'footer', 'text', 'Schedule an Appointment'],
        ['footer_link_projects', 'Footer — Link Testimonials', 'footer', 'text', 'Testimonials'],
        ['footer_link_contact', 'Footer — Link Contact', 'footer', 'text', 'Contact Us'],
        ['footer_service_1', 'Footer — Service 1', 'footer', 'text', 'Starlink Installation'],
        ['footer_service_2', 'Footer — Service 2', 'footer', 'text', 'Biometric Access Control Installation'],
        ['footer_service_3', 'Footer — Service 3', 'footer', 'text', 'CCTV Installation'],
        ['footer_service_4', 'Footer — Service 4', 'footer', 'text', 'Gate Intercom System Installation'],
        ['footer_service_5', 'Footer — Service 5', 'footer', 'text', 'TV Mounting'],
        ['footer_service_6', 'Footer — Service 6', 'footer', 'text', 'Internet Extension'],
        ['footer_service_7', 'Footer — Service 7', 'footer', 'text', 'Network Boosters Installation'],
        ['social_whatsapp_url', 'Social - WhatsApp URL', 'footer', 'text', '#'],
        ['social_facebook_url', 'Social - Facebook URL', 'footer', 'text', '#'],
        ['social_instagram_url', 'Social - Instagram URL', 'footer', 'text', '#'],
        ['social_x_url', 'Social - X URL', 'footer', 'text', '#'],
        ['social_linkedin_url', 'Social - LinkedIn URL', 'footer', 'text', '#'],
        ['social_telegram_url', 'Social - Telegram URL', 'footer', 'text', '#'],
    ];

    public function run(): void
    {
        $sort = 0;

        foreach ($this->blocks as [$key, $label, $page, $type, $value]) {
            $block = ContentBlock::firstOrNew(['key' => $key]);

            $block->label = $label;
            $block->page = $page;
            $block->type = $type;
            $block->sort_order = min($sort++, 250);

            if (! $block->exists) {
                $block->value = $value;
                $block->is_active = true;
            }

            $block->save();
        }
    }
}
