@extends('layouts.app')

@section('title', 'Terms & Conditions - Tanzania Daily Tours & Safari')
@section('meta_title', 'Terms & Conditions - Tanzania Daily Tours & Safari')
@section('meta_description', 'Read our terms and conditions for booking Tanzania safaris. Booking and payment terms, itinerary changes, cancellations, travel insurance, liability and more.')
@section('meta_keywords', 'Tanzania safari terms, safari booking conditions, cancellation policy Tanzania, safari payment terms, Tanzania tour terms and conditions')
@section('meta_image', 'https://res.cloudinary.com/aenplcpl/image/upload/f_auto,q_auto,w_1920/v1782890323/safari-serengeti_agwjrp.jpg')

@section('structured_data')
@php
    $structuredData = [
        '@context' => 'https://schema.org',
        '@type' => 'TermsPage',
        'name' => 'Terms and Conditions',
        'description' => 'Read our terms and conditions for booking Tanzania safaris',
        'url' => url()->current(),
    ];
@endphp
<script type="application/ld+json">
{!! json_encode($structuredData, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
</script>
@endsection

@section('content')

<!-- PAGE HERO -->
<section class="page-hero">
  <div class="hero-bg" style="background-image:url('{{ $contents['bg_terms']->value ?? \App\Support\SafariContent::cld(\App\Support\SafariContent::F['clipC7'], 1920) }}')" role="img" aria-label="Terms and conditions"></div>
  <div class="container">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Home</a>
      <span>/</span>
      <span>Terms & Conditions</span>
    </nav>
    <h1>Terms & Conditions</h1>
    <p class="hero-copy"><strong>Last Updated:</strong> {{ $contents['terms_updated']->value ?? 'December 2026' }}</p>
  </div>
</section>

<!-- CONTENT -->
<section class="page-section legal-section">
  <div class="container">
    <div class="legal-grid">

      <aside class="legal-side">
        <nav class="legal-toc" aria-label="On this page">
          <p class="legal-side-label">On this page</p>
          <ol>
            <li><a href="#terms-about">About These Terms</a></li>
            <li><a href="#terms-booking">Booking and Confirmation</a></li>
            <li><a href="#terms-prices">Prices and What Is Included</a></li>
            <li><a href="#terms-payments">Payments</a></li>
            <li><a href="#terms-changes">Changes Requested by You</a></li>
            <li><a href="#terms-itinerary">Changes to Your Itinerary</a></li>
            <li><a href="#terms-insurance">Travel Insurance and Emergency Evacuation</a></li>
            <li><a href="#terms-passports">Passports, Visas, and Health Requirements</a></li>
            <li><a href="#terms-fitness">Fitness and Mountain Safety</a></li>
            <li><a href="#terms-responsibilities">Your Responsibilities</a></li>
            <li><a href="#terms-our-responsibilities">Our Responsibilities</a></li>
            <li><a href="#terms-suppliers">Third-Party Suppliers</a></li>
            <li><a href="#terms-force-majeure">Circumstances Beyond Our Reasonable Control</a></li>
            <li><a href="#terms-complaints">Complaints and Resolving Problems</a></li>
            <li><a href="#terms-liability">Liability and Applicable Law</a></li>
            <li><a href="#terms-personal-info">Personal Information</a></li>
          </ol>
        </nav>
        <nav class="legal-others" aria-label="Our policies">
          <p class="legal-side-label">Our policies</p>
          <a href="{{ route('terms') }}" aria-current="page">Terms and Conditions</a>
          <a href="{{ route('privacy') }}">Privacy Policy</a>
          <a href="{{ route('cancellation') }}">Cancellation Policy</a>
        </nav>
      </aside>

      <div class="legal-body">
        <p class="legal-intro">{!! $contents['terms_intro']->value ?? 'These Terms and Conditions explain the arrangements, responsibilities, and conditions that apply when booking a trip with <strong>Tanzania Daily Tours &amp; Safari</strong>. Please read them alongside our Cancellation Policy and Privacy Policy before confirming your booking.' !!}</p>

        <section class="legal-sec" id="terms-about">
          <h2><span>01</span>About These Terms</h2>
          <div class="legal-prose">
            {!! $contents['terms_about_html']->value ?? '<p>These Terms and Conditions form the agreement between you, the lead traveller making the booking, and Tanzania Daily Tours &amp; Safari (&ldquo;we&rdquo;, &ldquo;us&rdquo;, or &ldquo;our&rdquo;), a locally operated Tanzania tour operator.</p><p>By paying a deposit or confirming your booking in writing, you acknowledge that you have read and accepted these terms on behalf of yourself and, where authorized, the other travellers included in your booking.</p><p>These terms should be read together with our Cancellation Policy and Privacy Policy, as well as your written quotation, confirmed itinerary, and booking details.</p>' !!}
          </div>
        </section>

        <section class="legal-sec" id="terms-booking">
          <h2><span>02</span>Booking and Confirmation</h2>
          <div class="legal-prose">
            {!! $contents['terms_booking_html']->value ?? '<p>Your booking is confirmed once we receive the required deposit and send you written confirmation of your trip and agreed itinerary. Please check your confirmation carefully and let us know promptly if any details need correcting.</p><p>Your confirmation, agreed itinerary, and these Terms and Conditions form the basis of our agreement. Any special arrangements agreed in writing will also apply.</p>' !!}
          </div>
        </section>

        <section class="legal-sec" id="terms-prices">
          <h2><span>03</span>Prices and What Is Included</h2>
          <div class="legal-prose">
            {!! $contents['terms_prices_html']->value ?? '<p>Our prices are quoted in US Dollars (USD) per person on a shared basis unless stated otherwise. Your quotation and itinerary specify the services included and excluded from your package.</p><p>A quotation is valid for the period stated on it. Once your booking is confirmed, we will honor the agreed price except where an adjustment is permitted under these terms.</p><p>If government authorities introduce new or increased park fees, taxes, or mandatory charges after your booking, we will explain the change and its cost before requesting any additional payment. Any adjustment will be limited to the applicable increase and supported by relevant information.</p>' !!}
          </div>
        </section>

        <section class="legal-sec" id="terms-payments">
          <h2><span>04</span>Payments</h2>
          <div class="legal-prose">
            {!! $contents['terms_payments_html']->value ?? '<p>A 30% deposit is required to confirm your booking, with the remaining 70% balance due at least 30 days prior to departure (unless otherwise agreed in writing on your invoice). For bookings where a balance is agreed to be payable upon arrival, the outstanding amount must be settled at the agreed time before services commence. If advance payment is required earlier for particular services (such as flights or specific lodges), we will explain this before you confirm your booking.</p><p>Payments may be made using the methods specified on your invoice. Any applicable bank or transaction charges must be covered by the sender so that the agreed amount reaches us in full. If you anticipate difficulty meeting a payment deadline, please contact us as early as possible. If payment remains outstanding without an agreed arrangement, we may need to review or cancel the booking in accordance with these terms and the applicable Cancellation Policy.</p>' !!}
          </div>
        </section>

        <section class="legal-sec" id="terms-changes">
          <h2><span>05</span>Changes Requested by You</h2>
          <div class="legal-prose">
            {!! $contents['terms_changes_html']->value ?? '<p>If you would like to change your travel dates, accommodation, activities, or other arrangements after booking, please contact us as early as possible. We will do our best to accommodate your request, subject to availability and the conditions set by the relevant suppliers. Any additional costs or cancellation charges arising from the change will be explained to you before the change is confirmed.</p>' !!}
          </div>
        </section>

        <section class="legal-sec" id="terms-itinerary">
          <h2><span>06</span>Changes to Your Itinerary</h2>
          <div class="legal-prose">
            {!! $contents['terms_itinerary_html']->value ?? '<p>We plan each trip carefully, but circumstances may occasionally require adjustments to routes, accommodation, activities, or schedules. If a change becomes necessary, we will inform you as soon as reasonably possible and seek a suitable alternative. Where replacement accommodation is needed, we will aim to provide an option of a comparable standard, subject to availability.</p><p>If a significant change affects an essential part of your booking before departure, we will explain the available alternatives and any applicable refund for services that cannot be provided. Any refund or other remedy will be determined in accordance with these terms and applicable law.</p>' !!}
          </div>
        </section>

        <section class="legal-sec" id="terms-insurance">
          <h2><span>07</span>Travel Insurance and Emergency Evacuation</h2>
          <div class="legal-prose">
            {!! $contents['terms_insurance_html']->value ?? '<p>Comprehensive travel insurance is strongly recommended for all our trips and is mandatory for mountain climbs and adventure activities where appropriate medical evacuation cover is required. Your policy should cover the activities you intend to undertake, including trip cancellation or interruption, emergency medical treatment, evacuation, repatriation, and loss or damage to belongings as applicable. For Mount Kilimanjaro, Mount Meru, and Ol Doinyo Lengai, check that your policy specifically covers trekking at the intended altitude and emergency evacuation from remote or mountainous areas. Ordinary travel insurance may exclude high-altitude trekking or certain adventure activities.</p><p>We also encourage mountain travellers to investigate specialist evacuation services such as Global Rescue as an additional layer of preparation. Before purchasing, check the exact membership benefits, altitude provisions, evacuation conditions, geographical limitations, and exclusions applicable to your trip. Please note that a rescue membership is not necessarily a substitute for comprehensive travel insurance. Global Rescue describes its services as a membership offering rather than conventional insurance, so travellers should understand what each product does and does not cover. We cannot guarantee that helicopter evacuation will be available in every emergency; weather, location, aircraft availability, and operational restrictions may affect the response. Your guide will follow appropriate safety procedures and arrange the most suitable available assistance. You are responsible for checking your cover before departure and carrying the relevant policy or membership details.</p>' !!}
          </div>
        </section>

        <section class="legal-sec" id="terms-passports">
          <h2><span>08</span>Passports, Visas, and Health Requirements</h2>
          <div class="legal-prose">
            {!! $contents['terms_passports_html']->value ?? '<p>You are responsible for ensuring that you have a valid passport, the appropriate visa, and any other documents or health certificates required for your journey. We can provide general guidance on entry requirements, but requirements may change and final decisions regarding entry rest with the relevant authorities.</p><p>Please inform us before travel of any medical conditions, allergies, dietary requirements, or other needs that may affect your trip. This allows us to consider suitable arrangements in advance. Sharing this information does not guarantee that every request can be accommodated, particularly in remote areas.</p>' !!}
          </div>
        </section>

        <section class="legal-sec" id="terms-fitness">
          <h2><span>09</span>Fitness and Mountain Safety</h2>
          <div class="legal-prose">
            {!! $contents['terms_fitness_html']->value ?? '<p>Mountain climbs and treks involve physical exertion, altitude, changing weather, and other inherent risks. You are responsible for assessing your fitness for the planned activity and seeking appropriate medical advice where necessary. Our guides are responsible for managing the trek and making safety-related decisions within their role. These decisions may include adjusting the pace, changing the route, stopping an ascent, or arranging a descent if conditions or a participant&rsquo;s health make continuing unsafe.</p><p>Safety decisions made by the guide must be respected. No summit or activity can be guaranteed. If you cannot complete an activity because of illness, injury, or a safety decision, unused services are not automatically refundable. Any refund will depend on the circumstances, the services recoverable, the applicable cancellation terms, and any rights you have under the law.</p>' !!}
          </div>
        </section>

        <section class="legal-sec" id="terms-responsibilities">
          <h2><span>10</span>Your Responsibilities</h2>
          <div class="legal-prose">
            {!! $contents['terms_responsibilities_html']->value ?? '<p>To help your trip run smoothly, you agree to provide accurate booking and travel information, follow reasonable safety instructions, and respect local laws, communities, wildlife, and the environment. You are also responsible for arriving at agreed meeting times, bringing the personal equipment specified for your trip, and informing us promptly of any issue that may affect your participation.</p><p>If your actions cause additional expenses, damage, or disruption, you may be responsible for the resulting reasonable costs where permitted by law.</p>' !!}
          </div>
        </section>

        <section class="legal-sec" id="terms-our-responsibilities">
          <h2><span>11</span>Our Responsibilities</h2>
          <div class="legal-prose">
            {!! $contents['terms_our_responsibilities_html']->value ?? '<p>Tanzania Daily Tours &amp; Safari will use reasonable care and skill in planning, coordinating, and delivering the services included in your confirmed booking. We will provide information about your itinerary and included services, coordinate relevant arrangements, and communicate material changes as promptly as reasonably possible.</p><p>If a problem arises during your trip, we ask that you inform your guide or our office immediately so that we can assess the situation and work towards a practical solution. We cannot guarantee that every service will be unaffected by circumstances outside our reasonable control, but we will take reasonable steps to address problems within our responsibility.</p>' !!}
          </div>
        </section>

        <section class="legal-sec" id="terms-suppliers">
          <h2><span>12</span>Third-Party Suppliers</h2>
          <div class="legal-prose">
            {!! $contents['terms_suppliers_html']->value ?? '<p>Some services included in your trip may be provided by independent businesses such as accommodation providers, airlines, transport operators, or activity providers. We will coordinate these arrangements as agreed in your booking; where a supplier&rsquo;s own terms apply, those terms may affect changes, cancellations, or refunds.</p><p>The responsibilities of Tanzania Daily Tours &amp; Safari and those of the relevant supplier will depend on the booking arrangements and applicable law. Nothing in this section removes any responsibility that we are legally required to fulfill.</p>' !!}
          </div>
        </section>

        <section class="legal-sec" id="terms-force-majeure">
          <h2><span>13</span>Circumstances Beyond Our Reasonable Control</h2>
          <div class="legal-prose">
            {!! $contents['terms_force_majeure_html']->value ?? '<p>Some events cannot reasonably be prevented or controlled by us. These may include severe weather, natural disasters, epidemics, government restrictions, civil unrest, strikes, major transport disruptions, or other events that affect the safe delivery of your trip. If such an event affects your arrangements, we will communicate the situation and consider reasonable alternatives, taking your safety and the availability of services into account.</p><p>Additional accommodation, transport, or other expenses may arise when plans change unexpectedly; we will explain the options and relevant costs as clearly as possible. Refunds for services that cannot be provided will depend on the circumstances, recoverable supplier payments, the agreed booking terms, and applicable law. Nothing in this section excludes a remedy that you are legally entitled to receive.</p>' !!}
          </div>
        </section>

        <section class="legal-sec" id="terms-complaints">
          <h2><span>14</span>Complaints and Resolving Problems</h2>
          <div class="legal-prose">
            {!! $contents['terms_complaints_html']->value ?? '<p>If something does not meet the agreed arrangements during your trip, please tell your guide or contact our office as soon as possible. Early communication gives us the best opportunity to investigate the issue and address it while your trip is still underway.</p><p>If the matter remains unresolved, please send us a written complaint within 30 days of the end of your trip explaining what happened and including any relevant supporting information. We will review your complaint fairly and respond within a reasonable time. This process does not remove any legal rights or statutory deadlines that may apply.</p>' !!}
          </div>
        </section>

        <section class="legal-sec" id="terms-liability">
          <h2><span>15</span>Liability and Applicable Law</h2>
          <div class="legal-prose">
            {!! $contents['terms_liability_html']->value ?? '<p>Tanzania Daily Tours &amp; Safari accepts the responsibilities that apply to the services we agree to provide under your booking. Liability for injury, loss, damage, delays, or additional expenses will depend on the circumstances, the services involved, and applicable law. We are not responsible for matters for which we have no legal responsibility, including certain events beyond our reasonable control.</p><p>Nothing in these terms excludes or limits liability where such exclusion or limitation is prohibited by law. These Terms and Conditions are governed by the laws of the United Republic of Tanzania. Disputes will be addressed through the appropriate courts or other competent dispute-resolution bodies in Tanzania, subject to applicable law.</p>' !!}
          </div>
        </section>

        <section class="legal-sec" id="terms-personal-info">
          <h2><span>16</span>Personal Information</h2>
          <div class="legal-prose">
            {!! $contents['terms_personal_info_html']->value ?? '<p>We use the personal information you provide to manage your booking, coordinate travel arrangements, communicate with you, and address relevant safety or operational needs. Where necessary, information may be shared with the service providers involved in your trip. We handle personal information in accordance with applicable data-protection requirements and our Privacy Policy.</p>' !!}
          </div>
        </section>

        <div class="legal-contact">
          <p class="legal-side-label">Questions about these terms?</p>
          <p>Tanzania Daily Tours &amp; Safari, Moshi, Kilimanjaro, Tanzania<br>
            <a href="mailto:info@tanzaniadailytoursandsafari.com">info@tanzaniadailytoursandsafari.com</a><br>
            <a href="tel:+255623975934">+255 623 975 934</a>
          </p>
          <a href="{{ route('contact') }}" class="legal-contact-link">Contact us <i class="fa-solid fa-arrow-right-long"></i></a>
        </div>
      </div>

    </div>
  </div>
</section>

@endsection
