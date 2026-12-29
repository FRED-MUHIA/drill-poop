<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $fields = [
            ['home_section_hero_visible', 'Show Hero Section', 'section', '1'],
            ['home_section_services_visible', 'Show Services Section', 'section', '1'],
            ['home_section_recent_visible', 'Show Recent Jobs Section', 'section', '1'],
            ['home_section_equipment_visible', 'Show Equipment Section', 'section', '1'],
            ['home_section_why_choose_visible', 'Show Why Choose Us Section', 'section', '1'],
            ['home_section_booking_visible', 'Show Booking Form Section', 'section', '1'],
            ['home_section_trust_visible', 'Show Trust Highlights Section', 'section', '1'],
            ['home_section_about_visible', 'Show About Section', 'section', '1'],
            ['home_section_testimonials_visible', 'Show Testimonials Section', 'section', '1'],
            ['home_section_bottom_cta_visible', 'Show Final Call to Action', 'section', '1'],

            ['home_hero_secondary_btn', 'Home — Hero WhatsApp Button Label', 'text', 'WhatsApp'],
            ['home_hero_slide_1_alt', 'Home — Hero Slide 1 Alt Text', 'text', 'Starlink installation completed on a Kenyan rooftop'],
            ['home_hero_service_1_title', 'Home — Hero Service 1 Title', 'text', 'Starlink'],
            ['home_hero_service_1_text', 'Home — Hero Service 1 Detail', 'text', 'Mounting, setup & WiFi'],
            ['home_hero_service_2_title', 'Home — Hero Service 2 Title', 'text', 'Solar'],
            ['home_hero_service_2_text', 'Home — Hero Service 2 Detail', 'text', 'Panels, inverters & backup'],
            ['home_hero_service_3_title', 'Home — Hero Service 3 Title', 'text', 'CCTV'],
            ['home_hero_service_3_text', 'Home — Hero Service 3 Detail', 'text', 'Cameras & phone viewing'],
            ['home_hero_service_4_title', 'Home — Hero Service 4 Title', 'text', 'WiFi'],
            ['home_hero_service_4_text', 'Home — Hero Service 4 Detail', 'text', 'Home & office networks'],
            ['home_hero_service_5_title', 'Home — Hero Service 5 Title', 'text', 'Electrical'],
            ['home_hero_service_5_text', 'Home — Hero Service 5 Detail', 'text', 'Wiring, lighting & boards'],
            ['home_hero_service_6_title', 'Home — Hero Service 6 Title', 'text', 'All services'],
            ['home_hero_service_6_text', 'Home — Hero Service 6 Detail', 'text', 'Gates, TV mounting, repairs'],
            ['home_hero_proof_1', 'Home — Hero Proof 1', 'text', 'Same-day reply'],
            ['home_hero_proof_2', 'Home — Hero Proof 2', 'text', 'Clear quotation'],
            ['home_hero_proof_3', 'Home — Hero Proof 3', 'text', 'Neat finishing'],
            ['home_hero_proof_4', 'Home — Hero Proof 4', 'text', 'After-service support'],

            ['home_recent_kicker', 'Home — Recent Jobs Kicker', 'text', 'Recent jobs'],
            ['home_recent_title', 'Home — Recent Jobs Title', 'text', 'Recent installations from our team'],
            ['home_recent_text', 'Home — Recent Jobs Description', 'textarea', 'See the care we put into mounting, cabling and finishing work for homes and businesses across Kenya.'],
            ['home_recent_note_title', 'Home — Recent Jobs Note Title', 'text', 'Before we visit'],
            ['home_recent_note_text', 'Home — Recent Jobs Note', 'textarea', 'Send your town, what you need installed and a photo of the site.'],
            ['home_recent_link', 'Home — Recent Jobs Link Label', 'text', 'View installation details'],
            ['home_recent_job_1_title', 'Home — Recent Job 1 Title', 'text', 'Starlink installation on a hillside home'],
            ['home_recent_job_1_category', 'Home — Recent Job 1 Category', 'text', 'Starlink installation'],
            ['home_recent_job_1_image', 'Home — Recent Job 1 Image', 'image', 'images/projects/hillside-starlink-installation.webp'],
            ['home_recent_job_2_title', 'Home — Recent Job 2 Title', 'text', 'Secure rooftop Starlink mounting'],
            ['home_recent_job_2_category', 'Home — Recent Job 2 Category', 'text', 'Rooftop mounting'],
            ['home_recent_job_2_image', 'Home — Recent Job 2 Image', 'image', 'images/projects/residential-roof-starlink-mount.webp'],
            ['home_recent_job_3_title', 'Home — Recent Job 3 Title', 'text', 'Completed residential Starlink setup'],
            ['home_recent_job_3_category', 'Home — Recent Job 3 Category', 'text', 'Residential installation'],
            ['home_recent_job_3_image', 'Home — Recent Job 3 Image', 'image', 'images/projects/residential-starlink-installation-complete.webp'],

            ['home_equipment_kicker', 'Home — Equipment Kicker', 'text', 'Equipment'],
            ['home_equipment_title', 'Home — Equipment Title', 'text', 'Starlink kits, mounts and Wi-Fi extenders'],
            ['home_equipment_text', 'Home — Equipment Description', 'textarea', 'Already have a kit? Ask for installation only. If you need equipment, we confirm availability and list each item separately from labour.'],
            ['home_equipment_btn', 'Home — Equipment Button', 'text', 'Get a kit and installation quote'],
            ['home_equipment_image', 'Home — Equipment Feature Image', 'image', 'images/projects/rooftop-starlink-installation.webp'],
            ['home_equipment_image_alt', 'Home — Equipment Feature Image Alt', 'text', 'Starlink equipment installed on a rooftop'],
            ['home_equipment_stock_note', 'Home — Equipment Stock Note', 'text', 'Confirm current stock'],
            ['home_equipment_whatsapp_btn', 'Home — Equipment WhatsApp Button', 'text', 'Order via WhatsApp'],
            ['home_equipment_call_btn', 'Home — Equipment Call Button', 'text', 'Make a Call Now'],
            ['home_equipment_fallback_1_name', 'Home — Equipment Fallback 1 Name', 'text', 'Starlink Standard Kit Gen 3 (Version 4)'],
            ['home_equipment_fallback_1_category', 'Home — Equipment Fallback 1 Category', 'text', 'Starlink Kits'],
            ['home_equipment_fallback_1_price', 'Home — Equipment Fallback 1 Price', 'text', '55000'],
            ['home_equipment_fallback_1_image', 'Home — Equipment Fallback 1 Image', 'image', 'images/projects/coastal-starlink-installation.webp'],
            ['home_equipment_fallback_2_name', 'Home — Equipment Fallback 2 Name', 'text', 'Starlink Gen 3 Mounting Stand'],
            ['home_equipment_fallback_2_category', 'Home — Equipment Fallback 2 Category', 'text', 'Mounting Equipment & Accessories'],
            ['home_equipment_fallback_2_price', 'Home — Equipment Fallback 2 Price', 'text', '8000'],
            ['home_equipment_fallback_2_image', 'Home — Equipment Fallback 2 Image', 'image', 'images/projects/featured-starlink-chimney-installation.webp'],
            ['home_equipment_fallback_3_name', 'Home — Equipment Fallback 3 Name', 'text', 'TP-Link RE200 AC750 Dual-Band Range Extender'],
            ['home_equipment_fallback_3_category', 'Home — Equipment Fallback 3 Category', 'text', 'Networking WiFi Extenders'],
            ['home_equipment_fallback_3_price', 'Home — Equipment Fallback 3 Price', 'text', '5000'],
            ['home_equipment_fallback_3_image', 'Home — Equipment Fallback 3 Image', 'image', 'images/projects/service-network-boosters.webp'],

            ['home_why_kicker', 'Home — Why Choose Kicker', 'text', 'Built for trust'],
            ['home_why_title', 'Home — Why Choose Title', 'text', 'Why Customers Choose Drillpop'],
            ['home_why_text', 'Home — Why Choose Description', 'textarea', 'Clients want an installer who answers clearly, works neatly and stays reachable after handover. That is how we approach every Starlink, electrical, CCTV and networking job.'],
            ['home_why_card_1_title', 'Home — Why Choose Card 1 Title', 'text', 'One team for power, security and internet'],
            ['home_why_card_1_text', 'Home — Why Choose Card 1 Text', 'textarea', 'Solar, CCTV, Starlink, electrical and networking under one installer reduces confusion and follow-up delays.'],
            ['home_why_card_2_title', 'Home — Why Choose Card 2 Title', 'text', 'Site check before quotation'],
            ['home_why_card_2_text', 'Home — Why Choose Card 2 Text', 'textarea', 'We confirm location, mounting points, power needs and cable routes before recommending a practical scope.'],
            ['home_why_card_3_title', 'Home — Why Choose Card 3 Title', 'text', 'Neat work clients can inspect'],
            ['home_why_card_3_text', 'Home — Why Choose Card 3 Text', 'textarea', 'Clean mounting, labelled wiring, tested systems and a proper handover so the installation is ready for daily use.'],
            ['home_why_card_4_title', 'Home — Why Choose Card 4 Title', 'text', 'Direct WhatsApp and phone support'],
            ['home_why_card_4_text', 'Home — Why Choose Card 4 Text', 'textarea', 'Reach our team for quotations, installation updates and after-service help.'],
            ['home_why_whatsapp_btn', 'Home — Why Choose WhatsApp Button', 'text', 'WhatsApp Free Quote'],
            ['home_why_call_btn', 'Home — Why Choose Call Button', 'text', 'Call'],
            ['home_why_recent_btn', 'Home — Why Choose Recent Work Button', 'text', 'See Recent Work'],

            ['home_booking_kicker', 'Home — Booking Kicker', 'text', 'Fast Estimate'],
            ['home_booking_text', 'Home — Booking Description', 'textarea', 'Tell us what you need, and our team will contact you to confirm availability.'],
            ['home_form_name_label', 'Home — Form Name Label', 'text', 'Full name'],
            ['home_form_email_label', 'Home — Form Email Label', 'text', 'Email'],
            ['home_form_phone_label', 'Home — Form Phone Label', 'text', 'Phone number'],
            ['home_form_address_label', 'Home — Form Address Label', 'text', 'Address'],
            ['home_form_service_label', 'Home — Form Service Label', 'text', 'Service'],
            ['home_form_date_text', 'Home — Form Date Label', 'text', 'Preferred date'],
            ['home_form_time_label', 'Home — Form Time Label', 'text', 'Preferred time'],
            ['home_form_comments_label', 'Home — Form Comments Label', 'text', 'Comments'],
            ['home_form_consent_text', 'Home — Form Consent Text', 'text', 'I agree to be contacted about this service request.'],

            ['home_trust_1', 'Home — Trust Highlight 1', 'text', 'Experienced Professionals'],
            ['home_trust_2', 'Home — Trust Highlight 2', 'text', 'Fast Response'],
            ['home_trust_3', 'Home — Trust Highlight 3', 'text', 'Quality Workmanship'],
            ['home_trust_4', 'Home — Trust Highlight 4', 'text', 'Transparent Pricing'],
            ['home_about_image_alt', 'Home — About Image Alt', 'text', 'Drillpop technician completing a network installation'],
            ['home_testimonials_kicker', 'Home — Testimonials Kicker', 'text', 'Testimonials'],
            ['home_testimonials_title', 'Home — Testimonials Title', 'text', 'What Customers Say About Drillpop'],
            ['home_cta_kicker', 'Home — Final CTA Kicker', 'text', 'Ready When You Are'],
            ['home_cta_call_btn', 'Home — Final CTA Call Button', 'text', 'Call'],
        ];

        $now = now();
        foreach ($fields as $sort => [$key, $label, $type, $value]) {
            DB::table('content_blocks')->insertOrIgnore([
                'key' => $key,
                'label' => $label,
                'page' => 'home',
                'type' => $type,
                'value' => $value,
                'sort_order' => min(180 + $sort, 255),
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        foreach ([
            'home_hero_kicker' => ['Starlink Installation', 'Drillpop installers · Nairobi & across Kenya'],
            'home_hero_title' => ['Reliable Starlink Setup for Homes and Businesses', 'Starlink, CCTV, WiFi & Security Installation in Kenya'],
            'home_hero_text' => ['Get professional Starlink mounting, open-sky positioning, cable routing, and connection setup from the Drillpop team.', 'One installation team for homes and businesses: clear quotations, neat finishing and a tested handover. Send your location and we’ll reply.'],
            'home_hero_btn' => ['View All Services', 'Get Free Quote'],
            'home_services_title' => ['Services We Offer', 'Installation services for homes and businesses'],
            'home_about_title' => ['Trusted Installation Experts for Modern Properties.', 'Reliable Help When Your Property Needs Attention'],
            'home_appointment_title' => ['Schedule an Appointment', 'Schedule a Service Appointment'],
            'home_cta_text' => ['You Will be Satisfied With Our Work.', 'Schedule a convenient appointment and let our team handle the work.'],
            'home_cta_title' => ['Contact Us Today and Help Is on the Way', 'Need Reliable Help With an Installation?'],
            'home_cta_btn' => ['Request a Free Estimate', 'Book Appointment'],
        ] as $key => [$oldDefault, $newDefault]) {
            DB::table('content_blocks')->where('key', $key)->where('value', $oldDefault)->update([
                'value' => $newDefault,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        foreach ([
            'home_hero_kicker' => ['Drillpop installers · Nairobi & across Kenya', 'Starlink Installation'],
            'home_hero_title' => ['Starlink, CCTV, WiFi & Security Installation in Kenya', 'Reliable Starlink Setup for Homes and Businesses'],
            'home_hero_text' => ['One installation team for homes and businesses: clear quotations, neat finishing and a tested handover. Send your location and we’ll reply.', 'Get professional Starlink mounting, open-sky positioning, cable routing, and connection setup from the Drillpop team.'],
            'home_hero_btn' => ['Get Free Quote', 'View All Services'],
            'home_services_title' => ['Installation services for homes and businesses', 'Services We Offer'],
            'home_about_title' => ['Reliable Help When Your Property Needs Attention', 'Trusted Installation Experts for Modern Properties.'],
            'home_appointment_title' => ['Schedule a Service Appointment', 'Schedule an Appointment'],
            'home_cta_text' => ['Schedule a convenient appointment and let our team handle the work.', 'You Will be Satisfied With Our Work.'],
            'home_cta_title' => ['Need Reliable Help With an Installation?', 'Contact Us Today and Help Is on the Way'],
            'home_cta_btn' => ['Book Appointment', 'Request a Free Estimate'],
        ] as $key => [$migratedDefault, $originalDefault]) {
            DB::table('content_blocks')->where('key', $key)->where('value', $migratedDefault)->update([
                'value' => $originalDefault,
                'updated_at' => now(),
            ]);
        }

        DB::table('content_blocks')->where(function ($query): void {
            foreach ([
                'home_section_%', 'home_hero_secondary_btn', 'home_hero_slide_1_alt', 'home_hero_service_%', 'home_hero_proof_%',
                'home_recent_%', 'home_equipment_%', 'home_why_%', 'home_booking_%', 'home_form_%_label',
                'home_form_date_text', 'home_form_consent_text', 'home_trust_%', 'home_about_image_alt',
                'home_testimonials_%', 'home_cta_kicker', 'home_cta_call_btn',
            ] as $pattern) {
                str_contains($pattern, '%')
                    ? $query->orWhere('key', 'like', $pattern)
                    : $query->orWhere('key', $pattern);
            }
        })->delete();
    }
};
