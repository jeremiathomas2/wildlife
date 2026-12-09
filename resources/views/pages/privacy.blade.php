@extends('layouts.app')

@section('title', 'Privacy Policy - Tanzania Daily Tours & Safari')
@section('meta_title', 'Privacy Policy - Tanzania Daily Tours & Safari')
@section('meta_description', 'Read our privacy policy. Learn how we collect, use, and protect your personal information when booking Tanzania safaris and tours.')
@section('meta_keywords', 'Tanzania safari privacy policy, data protection, personal information security, cookies policy')
@section('meta_image', 'https://res.cloudinary.com/aenplcpl/image/upload/f_auto,q_auto,w_1920/v1782890323/safari-serengeti_agwjrp.jpg')

@section('structured_data')
@php
    $structuredData = [
        '@context' => 'https://schema.org',
        '@type' => 'WebPage',
        'name' => 'Privacy Policy',
        'description' => 'Read our privacy policy. Learn how we collect, use, and protect your personal information',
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
  <div class="hero-bg" style="background-image:url('{{ $contents['bg_privacy']->value ?? \App\Support\SafariContent::cld(\App\Support\SafariContent::F['pxParretti'], 1920) }}')" role="img" aria-label="Privacy policy"></div>
  <div class="container">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Home</a>
      <span>/</span>
      <span>Privacy Policy</span>
    </nav>
    <h1>PRIVACY POLICY</h1>
    <p class="hero-copy">Last updated: {{ now()->format('F j, Y') }}</p>
  </div>
</section>

<!-- CONTENT -->
<section class="page-section legal-section">
  <div class="container">
    <p class="legal-intro" style="max-width:900px;margin-bottom:44px;">At <strong>Tanzania Daily Tours &amp; Safari</strong>, we respect your privacy and take great care in handling your personal information. When you enquire about a trip, make a booking, or use our website, we may collect information needed to respond to your enquiry, organize your journey, and provide our services. This Privacy Policy explains what information we collect, how we use and share it, how long we keep it, and the choices and rights available to you.</p>

    <div class="legal-grid">

      <aside class="legal-side">
        <nav class="legal-toc" aria-label="On this page">
          <p class="legal-side-label">On this page</p>
          <ol>
            <li><a href="#privacy-who">Who We Are</a></li>
            <li><a href="#privacy-collect">Information We Collect</a></li>
            <li><a href="#privacy-use">How We Use Your Information</a></li>
            <li><a href="#privacy-share">Who We Share Your Information With</a></li>
            <li><a href="#privacy-transfers">International Transfers of Information</a></li>
            <li><a href="#privacy-retention">How Long We Keep Your Information</a></li>
            <li><a href="#privacy-security">How We Protect Your Information</a></li>
            <li><a href="#privacy-cookies">Cookies and Website Technologies</a></li>
            <li><a href="#privacy-rights">Your Choices and Rights</a></li>
            <li><a href="#privacy-children">Children&rsquo;s Information</a></li>
            <li><a href="#privacy-changes">Changes to This Policy</a></li>
            <li><a href="#privacy-contact">Contact Us</a></li>
          </ol>
        </nav>
        <nav class="legal-others" aria-label="Our policies">
          <p class="legal-side-label">Our policies</p>
          <a href="{{ route('terms') }}">Terms and Conditions</a>
          <a href="{{ route('privacy') }}" aria-current="page">Privacy Policy</a>
          <a href="{{ route('cancellation') }}">Cancellation Policy</a>
        </nav>
      </aside>

      <div class="legal-body">
        <section class="legal-sec" id="privacy-who">
          <h2><span>01</span>Who We Are</h2>
          <div class="legal-prose">
            <p>Tanzania Daily Tours &amp; Safari organizes guided Mount Kilimanjaro climbs, wildlife safaris, and other travel experiences in Tanzania and across East Africa. In this Privacy Policy, &ldquo;we&rdquo;, &ldquo;us&rdquo;, and &ldquo;our&rdquo; refer to Tanzania Daily Tours &amp; Safari. This policy applies to personal information we handle through our website, enquiries, bookings, and arrangements for our services.</p>
          </div>
        </section>

        <section class="legal-sec" id="privacy-collect">
          <h2><span>02</span>Information We Collect</h2>
          <div class="legal-prose">
            <p>The information we collect depends on how you interact with us and the services you request. This may include:</p>
            <ul>
              <li><strong>Contact information:</strong> Your name, email address, telephone number, and other details you provide when contacting us.</li>
              <li><strong>Booking and travel information:</strong> Your travel dates, itinerary preferences, accommodation arrangements, booking details, and information about the people traveling with you.</li>
              <li><strong>Travel documents:</strong> Passport or identification details where needed for permits, reservations, travel arrangements, or other legitimate requirements.</li>
              <li><strong>Health and safety information:</strong> Relevant medical, dietary, mobility, or emergency contact information when necessary to prepare for your trip and support your safety.</li>
              <li><strong>Payment and transaction information:</strong> Payment confirmations, transaction references, and records needed to manage bookings and maintain financial records. Payment providers may handle payment details directly.</li>
              <li><strong>Website information:</strong> Technical information such as your browser type, device information, IP address, and website usage data where collected through our website or its technologies.</li>
            </ul>
            <p>We collect information that is relevant to the purpose for which it is needed.</p>
          </div>
        </section>

        <section class="legal-sec" id="privacy-use">
          <h2><span>03</span>How We Use Your Information</h2>
          <div class="legal-prose">
            <p>We use personal information for purposes connected with our services and the operation of our website, including to:</p>
            <ul>
              <li>Respond to enquiries and prepare trip quotations.</li>
              <li>Make, confirm, and manage bookings.</li>
              <li>Arrange mountain permits, accommodation, transport, activities, and other travel services.</li>
              <li>Coordinate guides, support teams, and service providers involved in your trip.</li>
              <li>Prepare for relevant health, dietary, accessibility, and emergency needs.</li>
              <li>Process payments, maintain booking records, and meet applicable legal obligations.</li>
              <li>Communicate important information about your itinerary, booking changes, and travel arrangements.</li>
              <li>Maintain, protect, and improve our website and services where appropriate.</li>
            </ul>
            <p>We process personal information on an appropriate legal basis as required by applicable data protection law. Where consent is required, we will seek it.</p>
          </div>
        </section>

        <section class="legal-sec" id="privacy-share">
          <h2><span>04</span>Who We Share Your Information With</h2>
          <div class="legal-prose">
            <p>We share personal information only where reasonably necessary for the purposes described in this policy, where you have authorized us to do so, or where disclosure is otherwise permitted or required by law. Depending on your arrangements, this may include sharing relevant information with accommodation providers, transport operators, mountain guides and support teams, national park authorities, activity providers, payment services, and other suppliers involved in delivering your trip.</p>
            <p>We may also use website hosting, communications, or technical service providers that process information on our behalf. Where required, we take appropriate steps to ensure that personal information is handled responsibly. We do not sell your personal information.</p>
          </div>
        </section>

        <section class="legal-sec" id="privacy-transfers">
          <h2><span>05</span>International Transfers of Information</h2>
          <div class="legal-prose">
            <p>Some of the service providers or digital systems involved in operating our business may process information outside Tanzania. Where personal information is transferred across borders, we take the steps required by applicable law to ensure that the transfer is handled appropriately and that any required safeguards or approvals are in place.</p>
          </div>
        </section>

        <section class="legal-sec" id="privacy-retention">
          <h2><span>06</span>How Long We Keep Your Information</h2>
          <div class="legal-prose">
            <p>We retain personal information only for as long as reasonably necessary for the purpose for which it was collected, including managing bookings, providing our services, maintaining business and financial records, resolving disputes, and meeting applicable legal requirements.</p>
            <p>The appropriate retention period depends on the type of information and the reason it is held. When information is no longer needed and there is no lawful reason to retain it, we take appropriate steps to delete it or otherwise dispose of it securely.</p>
          </div>
        </section>

        <section class="legal-sec" id="privacy-security">
          <h2><span>07</span>How We Protect Your Information</h2>
          <div class="legal-prose">
            <p>We take reasonable technical and organizational measures to protect personal information against unauthorized access, loss, misuse, alteration, or disclosure.</p>
            <p>Access to personal information is limited to those who need it for relevant business or service-related purposes. We also take care when handling information shared with service providers involved in your trip. No website, electronic transmission, or storage system can be guaranteed to be completely secure; we therefore work to protect your information while recognizing that absolute security cannot be guaranteed.</p>
          </div>
        </section>

        <section class="legal-sec" id="privacy-cookies">
          <h2><span>08</span>Cookies and Website Technologies</h2>
          <div class="legal-prose">
            <p>Our website may use cookies or similar technologies to support its operation, remember preferences, understand website usage, or improve performance depending on the tools enabled on the site.</p>
            <p>You can manage cookies through your browser settings and, where provided, our website&rsquo;s cookie preferences. Disabling certain cookies may affect how some website features work. Where required by applicable law, we will seek consent before using cookies or similar technologies that require it.</p>
          </div>
        </section>

        <section class="legal-sec" id="privacy-rights">
          <h2><span>09</span>Your Choices and Rights</h2>
          <div class="legal-prose">
            <p>Subject to applicable law, you may have the right to request access to the personal information we hold about you, ask us to correct inaccurate information, request deletion where appropriate, object to certain processing, or withdraw consent where processing is based on consent.</p>
            <p>Some information may need to be retained to fulfill legal obligations, complete necessary records, or resolve disputes. Any request will be considered in accordance with applicable law. To exercise your rights or ask a question about how we handle your information, please contact us using the details below. We may need to verify your identity before responding to certain requests.</p>
          </div>
        </section>

        <section class="legal-sec" id="privacy-children">
          <h2><span>10</span>Children&rsquo;s Information</h2>
          <div class="legal-prose">
            <p>Where a trip involves children, we may need relevant information from a parent or legal guardian to manage the booking, make travel arrangements, and address safety requirements.</p>
            <p>We handle children&rsquo;s personal information with appropriate care and in accordance with applicable law. We collect only information reasonably necessary for the relevant purpose.</p>
          </div>
        </section>

        <section class="legal-sec" id="privacy-changes">
          <h2><span>11</span>Changes to This Policy</h2>
          <div class="legal-prose">
            <p>We may update this Privacy Policy from time to time to reflect changes in our services, website, business practices, or legal requirements. The latest version will be published on this page together with its updated date.</p>
          </div>
        </section>

        <section class="legal-sec" id="privacy-contact">
          <h2><span>12</span>Contact Us</h2>
          <div class="legal-prose">
            <p>If you have any questions about this Privacy Policy or wish to exercise your privacy rights, please contact us:</p>
            <ul>
              <li><strong>Tanzania Daily Tours &amp; Safari</strong></li>
              <li><strong>Location:</strong> Moshi, Kilimanjaro, Tanzania</li>
              <li><strong>Phone / WhatsApp:</strong> <a href="tel:+255623975934">+255 623 975 934</a></li>
              <li><strong>Email:</strong> <a href="mailto:info@tanzaniadailytoursandsafari.com">info@tanzaniadailytoursandsafari.com</a></li>
            </ul>
          </div>
        </section>

        <div class="legal-contact">
          <p>This Privacy Policy is part of our commitment to transparency and protecting your privacy. By using our services, you agree to the collection and use of information as described in this policy.</p>
        </div>
      </div>

    </div>
  </div>
</section>

@endsection
