<?php

namespace Database\Seeders;

use App\Models\SiteContent;
use Illuminate\Database\Seeder;

class SiteContentSeeder extends Seeder
{
    public function run(): void
    {
        // General Content
        SiteContent::updateOrCreate(
            ['key' => 'site_title'],
            ['label' => 'Site Title', 'type' => 'text', 'group' => 'general', 'value' => 'TDTS - Tanzania Wild']
        );

        SiteContent::updateOrCreate(
            ['key' => 'site_tagline'],
            ['label' => 'Site Tagline', 'type' => 'text', 'group' => 'general', 'value' => 'Discover Tanzania\'s Wilderness']
        );

        // Home Page Content
        SiteContent::updateOrCreate(
            ['key' => 'home_hero_title'],
            ['label' => 'Hero Title', 'type' => 'text', 'group' => 'home', 'value' => 'Experience the Wild']
        );

        SiteContent::updateOrCreate(
            ['key' => 'home_hero_subtitle'],
            ['label' => 'Hero Subtitle', 'type' => 'text', 'group' => 'home', 'value' => 'We offer a variety of safari packages to suit every budget and interest, from luxury lodges to budget camping trips.']
        );

        SiteContent::updateOrCreate(
            ['key' => 'popular_tours_title'],
            ['label' => 'Popular Tours Title', 'type' => 'text', 'group' => 'home', 'value' => 'Day Trip Adventures']
        );

        SiteContent::updateOrCreate(
            ['key' => 'why_choose_us_title'],
            ['label' => 'Why Choose Us Title', 'type' => 'text', 'group' => 'home', 'value' => 'Your Trusted Safari Partner']
        );

        SiteContent::updateOrCreate(
            ['key' => 'why_choose_us_subtitle'],
            ['label' => 'Why Choose Us Subtitle', 'type' => 'text', 'group' => 'home', 'value' => 'With over a decade of experience, we craft safari experiences that go beyond the ordinary.']
        );

        SiteContent::updateOrCreate(
            ['key' => 'testimonials_title'],
            ['label' => 'Testimonials Title', 'type' => 'text', 'group' => 'home', 'value' => 'What Our Travelers Say']
        );

        SiteContent::updateOrCreate(
            ['key' => 'testimonials_subtitle'],
            ['label' => 'Testimonials Subtitle', 'type' => 'text', 'group' => 'home', 'value' => 'Real experiences from real adventurers']
        );

        // About Page Content
        SiteContent::updateOrCreate(
            ['key' => 'about_title'],
            ['label' => 'About Page Title', 'type' => 'text', 'group' => 'about', 'value' => 'About Us']
        );

        SiteContent::updateOrCreate(
            ['key' => 'about_description'],
            ['label' => 'About Page Description', 'type' => 'html', 'group' => 'about', 'value' => 'Your adventure begins here with TDTS.']
        );

        // Settings - General
        SiteContent::updateOrCreate(
            ['key' => 'default_currency'],
            ['label' => 'Default Currency', 'type' => 'select', 'group' => 'general', 'value' => 'USD ($)']
        );

        SiteContent::updateOrCreate(
            ['key' => 'timezone'],
            ['label' => 'Timezone', 'type' => 'select', 'group' => 'general', 'value' => 'Africa/Dar es Salaam (EAT)']
        );

        // Settings - Brand
        SiteContent::updateOrCreate(
            ['key' => 'logo_brown'],
            ['label' => 'Logo (Brown)', 'type' => 'image', 'group' => 'brand', 'value' => 'https://res.cloudinary.com/aenplcpl/image/upload/v1782890324/safari-logo-brown_d1vgxe.png']
        );

        SiteContent::updateOrCreate(
            ['key' => 'logo_white'],
            ['label' => 'Logo (White)', 'type' => 'image', 'group' => 'brand', 'value' => 'https://res.cloudinary.com/aenplcpl/image/upload/v1782890324/safari-logo-white_bexcal.png']
        );

        // Settings - Contact
        SiteContent::updateOrCreate(
            ['key' => 'contact_phone'],
            ['label' => 'Phone Number', 'type' => 'text', 'group' => 'contact', 'value' => '+255 123 456 789']
        );

        SiteContent::updateOrCreate(
            ['key' => 'contact_whatsapp'],
            ['label' => 'WhatsApp Number', 'type' => 'text', 'group' => 'contact', 'value' => '+255 123 456 789']
        );

        SiteContent::updateOrCreate(
            ['key' => 'contact_email'],
            ['label' => 'Email Address', 'type' => 'email', 'group' => 'contact', 'value' => 'info@tanzaniadailytours.com']
        );

        SiteContent::updateOrCreate(
            ['key' => 'contact_location'],
            ['label' => 'Location', 'type' => 'text', 'group' => 'contact', 'value' => 'Arusha, Tanzania']
        );

        SiteContent::updateOrCreate(
            ['key' => 'social_instagram'],
            ['label' => 'Instagram URL', 'type' => 'text', 'group' => 'contact', 'value' => 'https://instagram.com/tanzaniadailytours']
        );

        // Settings - Notifications
        SiteContent::updateOrCreate(
            ['key' => 'notify_new_booking'],
            ['label' => 'New Booking Alerts', 'type' => 'toggle', 'group' => 'notifications', 'value' => '1']
        );

        SiteContent::updateOrCreate(
            ['key' => 'notify_new_message'],
            ['label' => 'New Message Alerts', 'type' => 'toggle', 'group' => 'notifications', 'value' => '1']
        );

        SiteContent::updateOrCreate(
            ['key' => 'review_moderation'],
            ['label' => 'Review Moderation', 'type' => 'toggle', 'group' => 'notifications', 'value' => '1']
        );

        SiteContent::updateOrCreate(
            ['key' => 'weekly_summary'],
            ['label' => 'Weekly Summary', 'type' => 'toggle', 'group' => 'notifications', 'value' => '0']
        );

        // Home Page - Hero
        SiteContent::updateOrCreate(
            ['key' => 'hero_tagline'],
            ['label' => 'Hero Tagline', 'type' => 'text', 'group' => 'home', 'value' => "Discover Tanzania's Wilderness"]
        );

        SiteContent::updateOrCreate(
            ['key' => 'hero_subtitle'],
            ['label' => 'Hero Subtitle', 'type' => 'textarea', 'group' => 'home', 'value' => 'We offer a variety of safari packages to suit every budget and interest, from luxury lodges to budget camping trips.']
        );

        // Home Page - Popular Tours
        SiteContent::updateOrCreate(
            ['key' => 'popular_tours_label'],
            ['label' => 'Popular Tours Label', 'type' => 'text', 'group' => 'home', 'value' => 'Popular Destinations']
        );

        SiteContent::updateOrCreate(
            ['key' => 'popular_tours_title'],
            ['label' => 'Popular Tours Title', 'type' => 'text', 'group' => 'home', 'value' => 'Day Trip Adventures']
        );

        SiteContent::updateOrCreate(
            ['key' => 'popular_tours_subtitle'],
            ['label' => 'Popular Tours Subtitle', 'type' => 'textarea', 'group' => 'home', 'value' => 'Explore Tanzania\'s most beloved natural wonders in a single day']
        );

        // Home Page - Multi-Day
        SiteContent::updateOrCreate(
            ['key' => 'multi_day_label'],
            ['label' => 'Multi-Day Label', 'type' => 'text', 'group' => 'home', 'value' => 'Extended Adventures']
        );

        SiteContent::updateOrCreate(
            ['key' => 'multi_day_title'],
            ['label' => 'Multi-Day Title', 'type' => 'text', 'group' => 'home', 'value' => 'Multi-Day Safari Packages']
        );

        SiteContent::updateOrCreate(
            ['key' => 'multi_day_description'],
            ['label' => 'Multi-Day Description', 'type' => 'textarea', 'group' => 'home', 'value' => 'Immerse yourself in Tanzania\'s wilderness with our carefully crafted multi-day itineraries. Witness the Great Migration, explore the Ngorongoro Crater, and sleep under the African stars.']
        );

        // Home Page - Why Choose Us
        SiteContent::updateOrCreate(
            ['key' => 'why_choose_label'],
            ['label' => 'Why Choose Label', 'type' => 'text', 'group' => 'home', 'value' => 'Why Travel With Us']
        );

        SiteContent::updateOrCreate(
            ['key' => 'why_choose_title'],
            ['label' => 'Why Choose Title', 'type' => 'text', 'group' => 'home', 'value' => 'Your Trusted Safari Partner']
        );

        SiteContent::updateOrCreate(
            ['key' => 'why_choose_description'],
            ['label' => 'Why Choose Description', 'type' => 'textarea', 'group' => 'home', 'value' => 'With over a decade of experience, we craft safari experiences that go beyond the ordinary. Our expert guides, comfortable 4x4 vehicles, and deep local knowledge ensure every moment is unforgettable.']
        );

        // Home Page - Testimonials
        SiteContent::updateOrCreate(
            ['key' => 'testimonials_label'],
            ['label' => 'Testimonials Label', 'type' => 'text', 'group' => 'home', 'value' => 'Testimonials']
        );

        SiteContent::updateOrCreate(
            ['key' => 'testimonials_title'],
            ['label' => 'Testimonials Title', 'type' => 'text', 'group' => 'home', 'value' => 'What Our Travelers Say']
        );

        SiteContent::updateOrCreate(
            ['key' => 'testimonials_subtitle'],
            ['label' => 'Testimonials Subtitle', 'type' => 'text', 'group' => 'home', 'value' => 'Real experiences from real adventurers']
        );

        // Home Page - Gallery
        SiteContent::updateOrCreate(
            ['key' => 'gallery_label'],
            ['label' => 'Gallery Label', 'type' => 'text', 'group' => 'home', 'value' => 'Photo Gallery']
        );

        SiteContent::updateOrCreate(
            ['key' => 'gallery_title'],
            ['label' => 'Gallery Title', 'type' => 'text', 'group' => 'home', 'value' => 'Moments from the Wild']
        );

        // Home Page - CTA
        SiteContent::updateOrCreate(
            ['key' => 'cta_title'],
            ['label' => 'CTA Title', 'type' => 'text', 'group' => 'home', 'value' => 'Ready for Your African Adventure?']
        );

        SiteContent::updateOrCreate(
            ['key' => 'cta_description'],
            ['label' => 'CTA Description', 'type' => 'textarea', 'group' => 'home', 'value' => 'Let our experts craft the perfect safari itinerary for you. From day trips to multi-week expeditions, we make your dream trip a reality.']
        );

        // About Page
        SiteContent::updateOrCreate(
            ['key' => 'about_page_title'],
            ['label' => 'About Page Title', 'type' => 'text', 'group' => 'about', 'value' => 'About Tanzania Daily Tours']
        );

        SiteContent::updateOrCreate(
            ['key' => 'about_who_label'],
            ['label' => 'About Who We Are Label', 'type' => 'text', 'group' => 'about', 'value' => 'Who We Are']
        );

        SiteContent::updateOrCreate(
            ['key' => 'about_who_title'],
            ['label' => 'About Who We Are Title', 'type' => 'text', 'group' => 'about', 'value' => 'About Tanzania Daily Tours & Safari']
        );

        SiteContent::updateOrCreate(
            ['key' => 'about_who_html'],
            ['label' => 'About Who We Are Body', 'type' => 'html', 'group' => 'about', 'value' => '<p>Tanzania Daily Tours &amp; Safari is a locally operated Tanzania travel company based in Northern Tanzania, curating seamless adventures across Tanzania &middot; Kenya &middot; Uganda &middot; Rwanda. From Kilimanjaro climbs and iconic safaris to gorilla trekking and Zanzibar escapes, we combine genuine local expertise, personalized planning, and dedicated on-the-ground support across East Africa.</p><h3>Travel Planning with Direct Destination Knowledge</h3><p>Based in Moshi, Kilimanjaro, Tanzania Daily Tours &amp; Safari arranges private safaris, small-group departures, Mount Kilimanjaro climbs, Zanzibar beach holidays, day trips, and seamless East Africa combinations. Our role is to connect every traveller&rsquo;s dates and budget with realistic routing, handpicked accommodation, and experienced local guides.</p><p>We coordinate smooth arrivals and departures from Kilimanjaro International Airport (JRO), Arusha, Moshi, Zanzibar, Nairobi, Entebbe, and Kigali. Every confirmed itinerary clearly outlines all included transport, accommodation, national park fees, meals, transfers, and optional activities&mdash;ensuring complete transparency from day one.</p><ul class="about-list"><li><strong>Local Operations:</strong> Headquartered at the foot of Mount Kilimanjaro with firsthand regional expertise.</li><li><strong>Private &amp; Group Travel:</strong> Flexible itineraries tailored for solo travellers, couples, families, and small groups.</li><li><strong>Clear Booking Support:</strong> Honest advice, realistic routing, and straightforward pricing with zero hidden surprises.</li></ul>']
        );

        SiteContent::updateOrCreate(
            ['key' => 'about_story_label'],
            ['label' => 'About Story Label', 'type' => 'text', 'group' => 'about', 'value' => 'Our Story & Origins']
        );

        SiteContent::updateOrCreate(
            ['key' => 'about_story_title'],
            ['label' => 'About Story Title', 'type' => 'text', 'group' => 'about', 'value' => 'Inspired by the Spirit of Kilimanjaro']
        );

        SiteContent::updateOrCreate(
            ['key' => 'about_story_text'],
            ['label' => 'About Story Text', 'type' => 'html', 'group' => 'about', 'value' => '<p>Our inspiration is rooted in the familiar wildlife and birds that thrive on the slopes of Mount Kilimanjaro&mdash;resilient, adaptable, and deeply connected to the mountain environment we call home.</p><p>Just as these native mountain birds belong naturally to Kilimanjaro&rsquo;s changing landscapes, Tanzania Daily Tours &amp; Safari was born out of our deep familiarity with the mountain and our desire to build an authentic, locally owned company of our own.</p><p>Having spent years working on the mountain and across Tanzania&rsquo;s wilderness, we understand that a successful expedition depends on far more than simply reaching the summit or ticking off a checklist. It takes thorough preparation, experienced leadership, a dependable support team, and genuine respect for every porter, guide, driver, and host who makes the journey possible.</p><p>These are the exact principles we carry into our daily work. They shape how we design every itinerary, how we care for our guests and crew, and the kind of trusted East African travel company we continue to build&mdash;where your dream Tanzanian memories begin.</p>']
        );

        SiteContent::updateOrCreate(
            ['key' => 'about_values_label'],
            ['label' => 'About Values Label', 'type' => 'text', 'group' => 'about', 'value' => 'Our Values']
        );

        SiteContent::updateOrCreate(
            ['key' => 'about_values_title'],
            ['label' => 'About Values Title', 'type' => 'text', 'group' => 'about', 'value' => 'What Drives Us']
        );

        SiteContent::updateOrCreate(
            ['key' => 'about_team_label'],
            ['label' => 'About Team Label', 'type' => 'text', 'group' => 'about', 'value' => 'Our Team']
        );

        SiteContent::updateOrCreate(
            ['key' => 'about_team_title'],
            ['label' => 'About Team Title', 'type' => 'text', 'group' => 'about', 'value' => 'Meet the Experts']
        );

        SiteContent::updateOrCreate(
            ['key' => 'about_operate_label'],
            ['label' => 'About How We Operate Label', 'type' => 'text', 'group' => 'about', 'value' => 'How We Operate']
        );

        SiteContent::updateOrCreate(
            ['key' => 'about_operate_title'],
            ['label' => 'About How We Operate Title', 'type' => 'text', 'group' => 'about', 'value' => 'The Standards Behind Every Journey']
        );

        SiteContent::updateOrCreate(
            ['key' => 'about_operate_intro'],
            ['label' => 'About How We Operate Intro', 'type' => 'html', 'group' => 'about', 'value' => 'At <strong>Tanzania Daily Tours &amp; Safari</strong>, we believe the quality of a journey is determined long before it begins&mdash;through the thoughtful decisions we make, the trusted people we work with, and the full responsibility we take from your first inquiry to your final departure day.']
        );

        SiteContent::updateOrCreate(
            ['key' => 'about_promise_label'],
            ['label' => 'About Our Promise Label', 'type' => 'text', 'group' => 'about', 'value' => 'Our Promise']
        );

        SiteContent::updateOrCreate(
            ['key' => 'about_promise_title'],
            ['label' => 'About Our Promise Title', 'type' => 'text', 'group' => 'about', 'value' => 'What You Can Count On']
        );

        SiteContent::updateOrCreate(
            ['key' => 'about_promise_intro'],
            ['label' => 'About Our Promise Intro', 'type' => 'html', 'group' => 'about', 'value' => 'At <strong>Tanzania Daily Tours &amp; Safari</strong>, trust is built through clarity, consistency, and accountability. When you travel with us, here is what you can always rely on.']
        );

        // Contact Page
        SiteContent::updateOrCreate(
            ['key' => 'contact_page_title'],
            ['label' => 'Contact Page Title', 'type' => 'text', 'group' => 'contact', 'value' => 'Get in Touch']
        );

        SiteContent::updateOrCreate(
            ['key' => 'contact_subtitle'],
            ['label' => 'Contact Subtitle', 'type' => 'text', 'group' => 'contact', 'value' => 'Plan Your Perfect Safari']
        );

        SiteContent::updateOrCreate(
            ['key' => 'contact_description'],
            ['label' => 'Contact Description', 'type' => 'textarea', 'group' => 'contact', 'value' => 'Ready to start your adventure? Send us a message and we\'ll get back to you within 24 hours to help plan your personalized Tanzanian experience.']
        );

        // Destinations Page
        SiteContent::updateOrCreate(
            ['key' => 'destinations_page_title'],
            ['label' => 'Destinations Page Title', 'type' => 'text', 'group' => 'destinations', 'value' => 'Our Destinations']
        );

        SiteContent::updateOrCreate(
            ['key' => 'destinations_cta_text'],
            ['label' => 'Destinations CTA Text', 'type' => 'textarea', 'group' => 'destinations', 'value' => 'Can\'t find what you\'re looking for? We create custom itineraries!']
        );

        SiteContent::updateOrCreate(
            ['key' => 'destinations_cta_button'],
            ['label' => 'Destinations CTA Button', 'type' => 'text', 'group' => 'destinations', 'value' => 'Plan a Custom Trip']
        );

        // Gallery Page
        SiteContent::updateOrCreate(
            ['key' => 'gallery_page_title'],
            ['label' => 'Gallery Page Title', 'type' => 'text', 'group' => 'gallery', 'value' => 'Photo Gallery']
        );

        // Reviews Page
        SiteContent::updateOrCreate(
            ['key' => 'reviews_page_title'],
            ['label' => 'Reviews Page Title', 'type' => 'text', 'group' => 'reviews', 'value' => 'Traveler Reviews']
        );

        SiteContent::updateOrCreate(
            ['key' => 'reviews_cta_text'],
            ['label' => 'Reviews CTA Text', 'type' => 'text', 'group' => 'reviews', 'value' => 'Traveled with us? Share your experience!']
        );

        SiteContent::updateOrCreate(
            ['key' => 'reviews_cta_button'],
            ['label' => 'Reviews CTA Button', 'type' => 'text', 'group' => 'reviews', 'value' => 'Write a Review']
        );

        // Destination Detail Page
        SiteContent::updateOrCreate(
            ['key' => 'destination_back_text'],
            ['label' => 'Destination Back Text', 'type' => 'text', 'group' => 'destination', 'value' => 'Back to Destinations']
        );

        SiteContent::updateOrCreate(
            ['key' => 'destination_about_title'],
            ['label' => 'Destination About Title', 'type' => 'text', 'group' => 'destination', 'value' => 'About This Tour']
        );

        SiteContent::updateOrCreate(
            ['key' => 'destination_includes_title'],
            ['label' => 'Destination Includes Title', 'type' => 'text', 'group' => 'destination', 'value' => 'What\'s Included']
        );

        SiteContent::updateOrCreate(
            ['key' => 'destination_related_title'],
            ['label' => 'Destination Related Title', 'type' => 'text', 'group' => 'destination', 'value' => 'You May Also Like']
        );

        // Terms Page
        SiteContent::updateOrCreate(
            ['key' => 'terms_page_title'],
            ['label' => 'Terms Page Title', 'type' => 'text', 'group' => 'terms', 'value' => 'Terms and Conditions']
        );

        SiteContent::updateOrCreate(
            ['key' => 'terms_company_name'],
            ['label' => 'Terms Company Name', 'type' => 'text', 'group' => 'terms', 'value' => 'Tanzania Daily Tours & Safaris']
        );

        SiteContent::updateOrCreate(
            ['key' => 'terms_company_address'],
            ['label' => 'Terms Company Address', 'type' => 'textarea', 'group' => 'terms', 'value' => 'Wakala wa Vipimo Building,\nMoshi, Kilimanjaro,\nUnited Republic of Tanzania']
        );

        SiteContent::updateOrCreate(
            ['key' => 'terms_effective_date'],
            ['label' => 'Terms Effective Date', 'type' => 'text', 'group' => 'terms', 'value' => 'June 2026']
        );

        // Settings - Payments
        SiteContent::updateOrCreate(
            ['key' => 'payment_enabled'],
            ['label' => 'Online Payments Enabled', 'type' => 'toggle', 'group' => 'payment', 'value' => '0']
        );

        SiteContent::updateOrCreate(
            ['key' => 'pesapal_environment'],
            ['label' => 'PesaPal Environment', 'type' => 'select', 'group' => 'payment', 'value' => 'sandbox']
        );

        SiteContent::updateOrCreate(
            ['key' => 'pesapal_consumer_key'],
            ['label' => 'PesaPal Consumer Key', 'type' => 'text', 'group' => 'payment', 'value' => '']
        );

        SiteContent::updateOrCreate(
            ['key' => 'pesapal_consumer_secret'],
            ['label' => 'PesaPal Consumer Secret', 'type' => 'text', 'group' => 'payment', 'value' => '']
        );

        SiteContent::updateOrCreate(
            ['key' => 'pesapal_currency'],
            ['label' => 'PesaPal Currency', 'type' => 'select', 'group' => 'payment', 'value' => 'USD']
        );

        SiteContent::updateOrCreate(
            ['key' => 'pesapal_deposit_percentage'],
            ['label' => 'Deposit Percentage', 'type' => 'number', 'group' => 'payment', 'value' => '30']
        );

        SiteContent::updateOrCreate(
            ['key' => 'pesapal_ipn_url'],
            ['label' => 'PesaPal IPN URL', 'type' => 'text', 'group' => 'payment', 'value' => '']
        );

        SiteContent::updateOrCreate(
            ['key' => 'pesapal_callback_url'],
            ['label' => 'PesaPal Callback URL', 'type' => 'text', 'group' => 'payment', 'value' => '']
        );

        SiteContent::updateOrCreate(
            ['key' => 'pesapal_cancellation_url'],
            ['label' => 'PesaPal Cancellation URL', 'type' => 'text', 'group' => 'payment', 'value' => '']
        );

        // ── Page top background images (public page heroes) ──
        $bg = 'https://res.cloudinary.com/aenplcpl/image/upload/f_auto,q_auto,w_1920/';
        $backgrounds = [
            'bg_about' => ['About page', $bg.'v1782890320/about-hero_dbeshf.jpg'],
            'bg_tours' => ['Tours page', $bg.'v1782890323/safari-serengeti_agwjrp.jpg'],
            'bg_safaris' => ['Safaris page', $bg.'v1782890323/safari-ngorongoro_j04gqg.jpg'],
            'bg_destinations' => ['Destinations page', $bg.'v1783506719/Screenshot_2026-07-08_033102_qp2cgp.png'],
            'bg_gallery' => ['Gallery page', $bg.'v1782890322/gallery-wildlife-2_fnrchg.jpg'],
            'bg_reviews' => ['Reviews page', $bg.'v1782890321/gallery-people-1_q8uyjd.jpg'],
            'bg_contact' => ['Contact page', $bg.'v1782890323/tour-arusha_bzqksh.jpg'],
            'bg_travel_guide' => ['Travel guide page', $bg.'v1789558403/pexels-dxstudiostz-33124583_wibuuw.jpg'],
            'bg_terms' => ['Terms page', $bg.'v1789558912/SaveClip.App_774744584_18342486745271974_9049627129812224249_n_-_Copy_zocqcs.jpg'],
            'bg_cancellation' => ['Cancellation page', $bg.'v1782890322/gallery-wildlife-2_fnrchg.jpg'],
            'bg_privacy' => ['Privacy page', $bg.'v1782890318/gallery-landscape-1_dxdd6x.jpg'],
            'bg_articles' => ['Articles page', $bg.'v1789558530/pexels-alex-ning-523843601-33650622_p5eowd.jpg'],
            'bg_destination' => ['Tour detail page', $bg.'v1782890323/safari-serengeti_agwjrp.jpg'],
        ];
        foreach ($backgrounds as $key => [$label, $value]) {
            SiteContent::updateOrCreate(
                ['key' => $key],
                ['label' => $label.' background image', 'type' => 'image', 'group' => 'backgrounds', 'value' => $value]
            );
        }

        // ── Terms & policies (editable sections) ──
        SiteContent::whereIn('key', ['terms_alteration_html', 'terms_cancellation_html'])->delete();
        SiteContent::updateOrCreate(
            ['key' => 'terms_updated'],
            ['label' => 'Terms - Last Updated', 'type' => 'text', 'group' => 'terms', 'value' => 'December 2026']
        );
        SiteContent::updateOrCreate(
            ['key' => 'terms_intro'],
            ['label' => 'Terms - Intro Paragraph', 'type' => 'textarea', 'group' => 'terms', 'value' => 'These Terms and Conditions explain the arrangements, responsibilities, and conditions that apply when booking a trip with <strong>Tanzania Daily Tours &amp; Safari</strong>. Please read them alongside our Cancellation Policy and Privacy Policy before confirming your booking.']
        );
        SiteContent::updateOrCreate(
            ['key' => 'terms_about_html'],
            ['label' => 'Terms 01 - About These Terms', 'type' => 'html', 'group' => 'terms', 'value' => '<p>These Terms and Conditions form the agreement between you, the lead traveller making the booking, and Tanzania Daily Tours &amp; Safari (&ldquo;we&rdquo;, &ldquo;us&rdquo;, or &ldquo;our&rdquo;), a locally operated Tanzania tour operator.</p><p>By paying a deposit or confirming your booking in writing, you acknowledge that you have read and accepted these terms on behalf of yourself and, where authorized, the other travellers included in your booking.</p><p>These terms should be read together with our Cancellation Policy and Privacy Policy, as well as your written quotation, confirmed itinerary, and booking details.</p>']
        );
        SiteContent::updateOrCreate(
            ['key' => 'terms_booking_html'],
            ['label' => 'Terms 02 - Booking and Confirmation', 'type' => 'html', 'group' => 'terms', 'value' => '<p>Your booking is confirmed once we receive the required deposit and send you written confirmation of your trip and agreed itinerary. Please check your confirmation carefully and let us know promptly if any details need correcting.</p><p>Your confirmation, agreed itinerary, and these Terms and Conditions form the basis of our agreement. Any special arrangements agreed in writing will also apply.</p>']
        );
        SiteContent::updateOrCreate(
            ['key' => 'terms_prices_html'],
            ['label' => 'Terms 03 - Prices and What Is Included', 'type' => 'html', 'group' => 'terms', 'value' => '<p>Our prices are quoted in US Dollars (USD) per person on a shared basis unless stated otherwise. Your quotation and itinerary specify the services included and excluded from your package.</p><p>A quotation is valid for the period stated on it. Once your booking is confirmed, we will honor the agreed price except where an adjustment is permitted under these terms.</p><p>If government authorities introduce new or increased park fees, taxes, or mandatory charges after your booking, we will explain the change and its cost before requesting any additional payment. Any adjustment will be limited to the applicable increase and supported by relevant information.</p>']
        );
        SiteContent::updateOrCreate(
            ['key' => 'terms_payments_html'],
            ['label' => 'Terms 04 - Payments', 'type' => 'html', 'group' => 'terms', 'value' => '<p>A 30% deposit is required to confirm your booking, with the remaining 70% balance due at least 30 days prior to departure (unless otherwise agreed in writing on your invoice). For bookings where a balance is agreed to be payable upon arrival, the outstanding amount must be settled at the agreed time before services commence. If advance payment is required earlier for particular services (such as flights or specific lodges), we will explain this before you confirm your booking.</p><p>Payments may be made using the methods specified on your invoice. Any applicable bank or transaction charges must be covered by the sender so that the agreed amount reaches us in full. If you anticipate difficulty meeting a payment deadline, please contact us as early as possible. If payment remains outstanding without an agreed arrangement, we may need to review or cancel the booking in accordance with these terms and the applicable Cancellation Policy.</p>']
        );
        SiteContent::updateOrCreate(
            ['key' => 'terms_changes_html'],
            ['label' => 'Terms 05 - Changes Requested by You', 'type' => 'html', 'group' => 'terms', 'value' => '<p>If you would like to change your travel dates, accommodation, activities, or other arrangements after booking, please contact us as early as possible. We will do our best to accommodate your request, subject to availability and the conditions set by the relevant suppliers. Any additional costs or cancellation charges arising from the change will be explained to you before the change is confirmed.</p>']
        );
        SiteContent::updateOrCreate(
            ['key' => 'terms_itinerary_html'],
            ['label' => 'Terms 06 - Changes to Your Itinerary', 'type' => 'html', 'group' => 'terms', 'value' => '<p>We plan each trip carefully, but circumstances may occasionally require adjustments to routes, accommodation, activities, or schedules. If a change becomes necessary, we will inform you as soon as reasonably possible and seek a suitable alternative. Where replacement accommodation is needed, we will aim to provide an option of a comparable standard, subject to availability.</p><p>If a significant change affects an essential part of your booking before departure, we will explain the available alternatives and any applicable refund for services that cannot be provided. Any refund or other remedy will be determined in accordance with these terms and applicable law.</p>']
        );
        SiteContent::updateOrCreate(
            ['key' => 'terms_insurance_html'],
            ['label' => 'Terms 07 - Travel Insurance and Emergency Evacuation', 'type' => 'html', 'group' => 'terms', 'value' => '<p>Comprehensive travel insurance is strongly recommended for all our trips and is mandatory for mountain climbs and adventure activities where appropriate medical evacuation cover is required. Your policy should cover the activities you intend to undertake, including trip cancellation or interruption, emergency medical treatment, evacuation, repatriation, and loss or damage to belongings as applicable. For Mount Kilimanjaro, Mount Meru, and Ol Doinyo Lengai, check that your policy specifically covers trekking at the intended altitude and emergency evacuation from remote or mountainous areas. Ordinary travel insurance may exclude high-altitude trekking or certain adventure activities.</p><p>We also encourage mountain travellers to investigate specialist evacuation services such as Global Rescue as an additional layer of preparation. Before purchasing, check the exact membership benefits, altitude provisions, evacuation conditions, geographical limitations, and exclusions applicable to your trip. Please note that a rescue membership is not necessarily a substitute for comprehensive travel insurance. Global Rescue describes its services as a membership offering rather than conventional insurance, so travellers should understand what each product does and does not cover. We cannot guarantee that helicopter evacuation will be available in every emergency; weather, location, aircraft availability, and operational restrictions may affect the response. Your guide will follow appropriate safety procedures and arrange the most suitable available assistance. You are responsible for checking your cover before departure and carrying the relevant policy or membership details.</p>']
        );
        SiteContent::updateOrCreate(
            ['key' => 'terms_passports_html'],
            ['label' => 'Terms 08 - Passports, Visas, and Health Requirements', 'type' => 'html', 'group' => 'terms', 'value' => '<p>You are responsible for ensuring that you have a valid passport, the appropriate visa, and any other documents or health certificates required for your journey. We can provide general guidance on entry requirements, but requirements may change and final decisions regarding entry rest with the relevant authorities.</p><p>Please inform us before travel of any medical conditions, allergies, dietary requirements, or other needs that may affect your trip. This allows us to consider suitable arrangements in advance. Sharing this information does not guarantee that every request can be accommodated, particularly in remote areas.</p>']
        );
        SiteContent::updateOrCreate(
            ['key' => 'terms_fitness_html'],
            ['label' => 'Terms 09 - Fitness and Mountain Safety', 'type' => 'html', 'group' => 'terms', 'value' => '<p>Mountain climbs and treks involve physical exertion, altitude, changing weather, and other inherent risks. You are responsible for assessing your fitness for the planned activity and seeking appropriate medical advice where necessary. Our guides are responsible for managing the trek and making safety-related decisions within their role. These decisions may include adjusting the pace, changing the route, stopping an ascent, or arranging a descent if conditions or a participant&rsquo;s health make continuing unsafe.</p><p>Safety decisions made by the guide must be respected. No summit or activity can be guaranteed. If you cannot complete an activity because of illness, injury, or a safety decision, unused services are not automatically refundable. Any refund will depend on the circumstances, the services recoverable, the applicable cancellation terms, and any rights you have under the law.</p>']
        );
        SiteContent::updateOrCreate(
            ['key' => 'terms_responsibilities_html'],
            ['label' => 'Terms 10 - Your Responsibilities', 'type' => 'html', 'group' => 'terms', 'value' => '<p>To help your trip run smoothly, you agree to provide accurate booking and travel information, follow reasonable safety instructions, and respect local laws, communities, wildlife, and the environment. You are also responsible for arriving at agreed meeting times, bringing the personal equipment specified for your trip, and informing us promptly of any issue that may affect your participation.</p><p>If your actions cause additional expenses, damage, or disruption, you may be responsible for the resulting reasonable costs where permitted by law.</p>']
        );
        SiteContent::updateOrCreate(
            ['key' => 'terms_our_responsibilities_html'],
            ['label' => 'Terms 11 - Our Responsibilities', 'type' => 'html', 'group' => 'terms', 'value' => '<p>Tanzania Daily Tours &amp; Safari will use reasonable care and skill in planning, coordinating, and delivering the services included in your confirmed booking. We will provide information about your itinerary and included services, coordinate relevant arrangements, and communicate material changes as promptly as reasonably possible.</p><p>If a problem arises during your trip, we ask that you inform your guide or our office immediately so that we can assess the situation and work towards a practical solution. We cannot guarantee that every service will be unaffected by circumstances outside our reasonable control, but we will take reasonable steps to address problems within our responsibility.</p>']
        );
        SiteContent::updateOrCreate(
            ['key' => 'terms_suppliers_html'],
            ['label' => 'Terms 12 - Third-Party Suppliers', 'type' => 'html', 'group' => 'terms', 'value' => '<p>Some services included in your trip may be provided by independent businesses such as accommodation providers, airlines, transport operators, or activity providers. We will coordinate these arrangements as agreed in your booking; where a supplier&rsquo;s own terms apply, those terms may affect changes, cancellations, or refunds.</p><p>The responsibilities of Tanzania Daily Tours &amp; Safari and those of the relevant supplier will depend on the booking arrangements and applicable law. Nothing in this section removes any responsibility that we are legally required to fulfill.</p>']
        );
        SiteContent::updateOrCreate(
            ['key' => 'terms_force_majeure_html'],
            ['label' => 'Terms 13 - Circumstances Beyond Our Reasonable Control', 'type' => 'html', 'group' => 'terms', 'value' => '<p>Some events cannot reasonably be prevented or controlled by us. These may include severe weather, natural disasters, epidemics, government restrictions, civil unrest, strikes, major transport disruptions, or other events that affect the safe delivery of your trip. If such an event affects your arrangements, we will communicate the situation and consider reasonable alternatives, taking your safety and the availability of services into account.</p><p>Additional accommodation, transport, or other expenses may arise when plans change unexpectedly; we will explain the options and relevant costs as clearly as possible. Refunds for services that cannot be provided will depend on the circumstances, recoverable supplier payments, the agreed booking terms, and applicable law. Nothing in this section excludes a remedy that you are legally entitled to receive.</p>']
        );
        SiteContent::updateOrCreate(
            ['key' => 'terms_complaints_html'],
            ['label' => 'Terms 14 - Complaints and Resolving Problems', 'type' => 'html', 'group' => 'terms', 'value' => '<p>If something does not meet the agreed arrangements during your trip, please tell your guide or contact our office as soon as possible. Early communication gives us the best opportunity to investigate the issue and address it while your trip is still underway.</p><p>If the matter remains unresolved, please send us a written complaint within 30 days of the end of your trip explaining what happened and including any relevant supporting information. We will review your complaint fairly and respond within a reasonable time. This process does not remove any legal rights or statutory deadlines that may apply.</p>']
        );
        SiteContent::updateOrCreate(
            ['key' => 'terms_liability_html'],
            ['label' => 'Terms 15 - Liability and Applicable Law', 'type' => 'html', 'group' => 'terms', 'value' => '<p>Tanzania Daily Tours &amp; Safari accepts the responsibilities that apply to the services we agree to provide under your booking. Liability for injury, loss, damage, delays, or additional expenses will depend on the circumstances, the services involved, and applicable law. We are not responsible for matters for which we have no legal responsibility, including certain events beyond our reasonable control.</p><p>Nothing in these terms excludes or limits liability where such exclusion or limitation is prohibited by law. These Terms and Conditions are governed by the laws of the United Republic of Tanzania. Disputes will be addressed through the appropriate courts or other competent dispute-resolution bodies in Tanzania, subject to applicable law.</p>']
        );
        SiteContent::updateOrCreate(
            ['key' => 'terms_personal_info_html'],
            ['label' => 'Terms 16 - Personal Information', 'type' => 'html', 'group' => 'terms', 'value' => '<p>We use the personal information you provide to manage your booking, coordinate travel arrangements, communicate with you, and address relevant safety or operational needs. Where necessary, information may be shared with the service providers involved in your trip. We handle personal information in accordance with applicable data-protection requirements and our Privacy Policy.</p>']
        );

        // ── Cancellation policy (editable sections) ──
        SiteContent::updateOrCreate(
            ['key' => 'cancellation_intro'],
            ['label' => 'Cancellation - Intro Paragraph', 'type' => 'textarea', 'group' => 'cancellation', 'value' => 'We understand that plans can change. This policy explains how to cancel a booking with <strong>Tanzania Daily Tours &amp; Safari</strong>, how cancellation charges are calculated, and what happens if you need to change your travel dates or if a trip cannot go ahead as planned.']
        );
        SiteContent::updateOrCreate(
            ['key' => 'cancellation_how_html'],
            ['label' => 'Cancellation 01 - How to Cancel', 'type' => 'html', 'group' => 'cancellation', 'value' => '<p>If you need to cancel your trip, please notify us in writing by email or through the official WhatsApp contact provided in your booking confirmation.</p><p>Your cancellation takes effect when we receive your written notice. The date we receive it determines the applicable cancellation charge. Please include your full name, booking reference, and scheduled departure date so we can identify your booking and explain the next steps.</p>']
        );
        SiteContent::updateOrCreate(
            ['key' => 'cancellation_charges_html'],
            ['label' => 'Cancellation 02 - If You Cancel Your Trip', 'type' => 'html', 'group' => 'cancellation', 'value' => '<p>Once a booking has been confirmed, we begin making arrangements for your trip and may commit funds to accommodation, transport, park fees, guides, and other services. If you cancel, a cancellation charge will apply according to how far in advance we receive your written notice.</p><p>The cancellation charge is calculated as a percentage of the total price of the cancelled trip using the following schedule:</p><table class="legal-table"><thead><tr><th>Notice Received Before Departure</th><th>Cancellation Charge</th></tr></thead><tbody><tr><td>60 days or more</td><td>10% of the total trip price</td></tr><tr><td>30 &ndash; 59 days</td><td>30% of the total trip price</td></tr><tr><td>15 &ndash; 29 days</td><td>50% of the total trip price</td></tr><tr><td>14 days or less</td><td>100% of the total trip price</td></tr></tbody></table><p>The 30% booking deposit forms part of the total trip price and is not an additional charge on top of the cancellation fee. If you have paid more than the applicable cancellation charge, the remaining amount will be refunded in accordance with this policy. If the amount already paid is less than the applicable cancellation charge, the outstanding balance may remain payable subject to applicable law and the terms of your booking.</p>']
        );
        SiteContent::updateOrCreate(
            ['key' => 'cancellation_nonrefundable_html'],
            ['label' => 'Cancellation 03 - Non-Refundable Costs', 'type' => 'html', 'group' => 'cancellation', 'value' => '<p>Some bookings involve payments or commitments to third-party suppliers that cannot be recovered once arrangements have been made. These may include specific accommodations, domestic flights, transport, permits, park fees, and other pre-booked services.</p><p>The cancellation schedule in Section 02 is the applicable cancellation charge for your trip; we will not charge the same cost twice. If a particular service has separate, stricter cancellation or refund conditions imposed by a supplier, we will explain those conditions to you in writing before you confirm that service or booking.</p>']
        );
        SiteContent::updateOrCreate(
            ['key' => 'cancellation_date_change_html'],
            ['label' => 'Cancellation 04 - Changing Your Travel Dates', 'type' => 'html', 'group' => 'cancellation', 'value' => '<p>If you would like to change your travel dates instead of cancelling, please contact us as soon as possible. We will do our best to accommodate the change, depending on availability and the arrangements already made.</p><p>A date change is not automatically guaranteed and may involve additional costs, including supplier charges, revised permits, accommodation changes, transport adjustments, or seasonal differences in the price of the trip. We will explain any applicable costs before confirming the change. If a date change cannot be accommodated and you choose to cancel, the cancellation schedule in Section 02 will apply.</p>']
        );
        SiteContent::updateOrCreate(
            ['key' => 'cancellation_early_leave_html'],
            ['label' => 'Cancellation 05 - Leaving a Trip Early or Not Attending', 'type' => 'html', 'group' => 'cancellation', 'value' => '<p>If you arrive late, do not attend a scheduled activity, choose to leave a trip early, or decide not to use part of the services included in your booking, we generally cannot refund the unused portion of the trip.</p><p>For Mount Kilimanjaro climbs and other adventure activities, safety decisions may require changes to the itinerary or an early return. Where a change is necessary for safety, we will act in the best interests of the traveller and the team. Any refund for unused services will depend on the circumstances, the services already provided, and whether any costs can be recovered from suppliers.</p>']
        );
        SiteContent::updateOrCreate(
            ['key' => 'cancellation_we_cancel_html'],
            ['label' => 'Cancellation 06 - If We Cancel Your Trip', 'type' => 'html', 'group' => 'cancellation', 'value' => '<p>If we cancel a trip before departure, we will inform you as soon as reasonably possible and discuss the available options. Depending on the circumstances, these may include an alternative travel date, an alternative arrangement of comparable standard, or a refund for payments received for services we are unable to provide.</p><p>If a trip cannot proceed because of circumstances outside our reasonable control, Section 07 will apply. We will explain the options available and any costs or supplier restrictions that affect the outcome.</p>']
        );
        SiteContent::updateOrCreate(
            ['key' => 'cancellation_events_html'],
            ['label' => 'Cancellation 07 - Events Outside Our Control', 'type' => 'html', 'group' => 'cancellation', 'value' => '<p>Some circumstances beyond our reasonable control may affect or prevent a trip from going ahead. These may include extreme weather, natural disasters, epidemics, government restrictions, park closures, civil unrest, transport disruptions, or other events that make travel unsafe or impracticable.</p><p>The safety of our travellers and team remains our top priority. We may need to change, postpone, or cancel part of an itinerary in response to such circumstances. Where possible, we will work with you to find a practical alternative. Refunds or additional costs will depend on the circumstances, the services already provided, and the refund conditions of the suppliers involved. We will communicate these details clearly rather than promise a refund that we are unable to recover from a supplier.</p>']
        );
        SiteContent::updateOrCreate(
            ['key' => 'cancellation_refunds_html'],
            ['label' => 'Cancellation 08 - How Refunds Are Paid', 'type' => 'html', 'group' => 'cancellation', 'value' => '<p>Where a refund is due, we will confirm the amount in writing and arrange payment using an agreed payment method. The time required to process a refund may depend on the payment provider, bank, or third-party supplier involved.</p><p>Any applicable bank charges, payment-processing fees, or currency-conversion costs will be explained where relevant. We will not deduct fees that have not been disclosed or that cannot lawfully be charged.</p>']
        );
        SiteContent::updateOrCreate(
            ['key' => 'cancellation_insurance_html'],
            ['label' => 'Cancellation 09 - Travel Insurance', 'type' => 'html', 'group' => 'cancellation', 'value' => '<p>We strongly recommend that all travellers arrange comprehensive travel insurance before departure. Your policy should cover trip cancellation and interruption, medical expenses, emergency evacuation, and activities relevant to your itinerary.</p><p>For Mount Kilimanjaro climbs and high-altitude treks, make sure your insurance specifically covers high-altitude trekking and emergency evacuation at the altitude involved. Please check the policy terms and exclusions carefully, as not all policies provide the same level of cover. Travel insurance may help protect you against costs arising from circumstances covered by your policy, but it does not automatically guarantee reimbursement.</p>']
        );

        // ── Travel guide page ──
        SiteContent::updateOrCreate(
            ['key' => 'travel_guide_title'],
            ['label' => 'Travel Guide - Page Title', 'type' => 'text', 'group' => 'travel_guide', 'value' => 'TRAVEL GUIDE']
        );
        SiteContent::updateOrCreate(
            ['key' => 'travel_guide_hero_copy'],
            ['label' => 'Travel Guide - Hero Copy', 'type' => 'textarea', 'group' => 'travel_guide', 'value' => 'Everything you need to know before you travel to Tanzania — seasons, packing, costs, visas and safety, all in one place.']
        );
        SiteContent::updateOrCreate(
            ['key' => 'travel_guide_intro'],
            ['label' => 'Travel Guide - Intro Line', 'type' => 'textarea', 'group' => 'travel_guide', 'value' => 'Everything you need to know before you travel to Tanzania.']
        );

        // ── Articles page header ──
        SiteContent::updateOrCreate(
            ['key' => 'articles_page_title'],
            ['label' => 'Articles - Page Title', 'type' => 'text', 'group' => 'articles', 'value' => 'STORIES & GUIDES']
        );
        SiteContent::updateOrCreate(
            ['key' => 'articles_page_intro'],
            ['label' => 'Articles - Intro Copy', 'type' => 'textarea', 'group' => 'articles', 'value' => 'Travel inspiration, park guides and practical advice from our local safari experts — everything you need to plan the perfect Tanzania journey.']
        );
    }
}
