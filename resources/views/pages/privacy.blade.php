@extends('layouts.app')

@section('title', 'Privacy Policy - Tanzania Daily Tours & Safari')
@section('meta_title', 'Privacy Policy - Tanzania Daily Tours & Safari')
@section('meta_description', 'Read our privacy policy. Learn how we collect, use, and protect your personal information when booking Tanzania safaris and tours.')
@section('meta_keywords', 'Tanzania safari privacy policy, data protection, GDPR compliance, personal information security')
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
  <img class="hero-bg" src="{{ \App\Support\SafariContent::cld(\App\Support\SafariContent::F['pxParretti'], 1920) }}" alt="Privacy policy" />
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
<section class="page-section">
  <div class="container">
    <div class="prose policy-layout">
      <div class="policy-rows">
      <div class="policy-timeline" aria-hidden="true"><span class="policy-timeline-progress"></span></div>
      <section class="policy-row" id="privacy-collect">
        <h2><a href="#privacy-collect">1. Information We Collect</a></h2>
        <div class="policy-body">
          <p>At Tanzania Daily Tours & Safari, we collect information you provide directly to us when you book a safari, inquire about our services, or subscribe to our newsletter. This includes:</p>
          <ul>
            <li>Name and contact information (email, phone, address)</li>
            <li>Travel preferences and requirements</li>
            <li>Payment information (processed securely through third-party providers)</li>
            <li>Passport details for visa processing</li>
          </ul>
        </div>
      </section>

      <section class="policy-row" id="privacy-use">
        <h2><a href="#privacy-use">2. How We Use Your Information</a></h2>
        <div class="policy-body">
          <p>We use your information to:</p>
          <ul>
            <li>Process your bookings and reservations</li>
            <li>Communicate with you about your safari arrangements</li>
            <li>Provide customer support</li>
            <li>Send you relevant travel information and updates</li>
            <li>Improve our services</li>
          </ul>
        </div>
      </section>

      <section class="policy-row" id="privacy-security">
        <h2><a href="#privacy-security">3. Data Security</a></h2>
        <div class="policy-body">
          <p>We implement appropriate technical and organizational measures to protect your personal data against unauthorized access, alteration, disclosure, or destruction. Your payment information is processed through secure payment gateways and is not stored on our servers.</p>
        </div>
      </section>

      <section class="policy-row" id="privacy-third-party">
        <h2><a href="#privacy-third-party">4. Third-Party Services</a></h2>
        <div class="policy-body">
          <p>We may share your information with trusted third parties who assist us in operating our services, such as hotels, lodges, and transport providers. We only share information necessary for them to provide their services.</p>
        </div>
      </section>

      <section class="policy-row" id="privacy-cookies">
        <h2><a href="#privacy-cookies">5. Cookies</a></h2>
        <div class="policy-body">
          <p>Our website may use "cookies" to enhance your browsing experience. You can choose to set your web browser to refuse cookies, though some parts of the site may not function properly as a result. You can manage your preferences at any time using the <a href="#" data-cookie="manage">Cookie Preferences</a> tool.</p>
        </div>
      </section>

      <section class="policy-row" id="privacy-rights">
        <h2><a href="#privacy-rights">6. Your Rights</a></h2>
        <div class="policy-body">
          <p>You have the right to:</p>
          <ul>
            <li>Access your personal data</li>
            <li>Request correction of inaccurate data</li>
            <li>Request deletion of your personal data</li>
            <li>Opt-out of marketing communications</li>
          </ul>
        </div>
      </section>

      <section class="policy-row" id="privacy-contact">
        <h2><a href="#privacy-contact">7. Contact Us</a></h2>
        <div class="policy-body">
          <p>If you have questions about this privacy policy or your personal data, please contact us at:</p>
          <ul>
            <li><strong>Email:</strong> <a href="mailto:info@tanzaniadailytoursandsafari.com">info@tanzaniadailytoursandsafari.com</a></li>
            <li><strong>Phone:</strong> <a href="tel:+255623975934">+255 623 975 934</a></li>
            <li><strong>Address:</strong> Wakala wa Vipimo Building, Moshi, Kilimanjaro, Tanzania</li>
          </ul>
        </div>
      </section>
      </div>

      <div class="note policy-note">
        This privacy policy is part of our commitment to transparency and protecting your privacy. By using our services, you agree to the collection and use of information as described in this policy.
      </div>
    </div>
  </div>
</section>

@endsection