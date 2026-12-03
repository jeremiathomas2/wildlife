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
  <div class="hero-bg" style="background-image:url('{{ \App\Support\SafariContent::cld(\App\Support\SafariContent::F['pxParretti'], 1920) }}')" role="img" aria-label="Privacy policy"></div>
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
    <div class="legal-grid">

      <aside class="legal-side">
        <nav class="legal-toc" aria-label="On this page">
          <p class="legal-side-label">On this page</p>
          <ol>
            <li><a href="#privacy-collect">Information We Collect</a></li>
            <li><a href="#privacy-use">How We Use Your Information</a></li>
            <li><a href="#privacy-security">Data Security</a></li>
            <li><a href="#privacy-third-party">Third-Party Services</a></li>
            <li><a href="#privacy-cookies">Cookies</a></li>
            <li><a href="#privacy-rights">Your Rights</a></li>
            <li><a href="#privacy-contact">Contact Us</a></li>
          </ol>
        </nav>
        <nav class="legal-others" aria-label="Our policies">
          <p class="legal-side-label">Our policies</p>
          <a href="{{ route('terms') }}">Terms and Conditions</a>
          <a href="{{ route('privacy') }}" aria-current="page">Privacy Policy</a>
          <a href="{{ route('terms') }}#cancellation">Cancellation Policy</a>
        </nav>
      </aside>

      <div class="legal-body">
        <section class="legal-sec" id="privacy-collect">
          <h2><span>01</span>Information We Collect</h2>
          <div class="legal-prose">
            <p>At Tanzania Daily Tours &amp; Safari, we collect information you provide directly to us when you book a safari, inquire about our services, or subscribe to our newsletter. This includes:</p>
            <ul>
              <li>Name and contact information (email, phone, address)</li>
              <li>Travel preferences and requirements</li>
              <li>Payment information (processed securely through third-party providers)</li>
              <li>Passport details for visa processing</li>
            </ul>
          </div>
        </section>

        <section class="legal-sec" id="privacy-use">
          <h2><span>02</span>How We Use Your Information</h2>
          <div class="legal-prose">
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

        <section class="legal-sec" id="privacy-security">
          <h2><span>03</span>Data Security</h2>
          <div class="legal-prose">
            <p>We implement appropriate technical and organizational measures to protect your personal data against unauthorized access, alteration, disclosure, or destruction. Your payment information is processed through secure payment gateways and is not stored on our servers.</p>
          </div>
        </section>

        <section class="legal-sec" id="privacy-third-party">
          <h2><span>04</span>Third-Party Services</h2>
          <div class="legal-prose">
            <p>We may share your information with trusted third parties who assist us in operating our services, such as hotels, lodges, and transport providers. We only share information necessary for them to provide their services.</p>
          </div>
        </section>

        <section class="legal-sec" id="privacy-cookies">
          <h2><span>05</span>Cookies</h2>
          <div class="legal-prose">
            <p>Our website may use "cookies" to enhance your browsing experience. You can choose to set your web browser to refuse cookies, though some parts of the site may not function properly as a result. You can manage your preferences at any time using the <a href="#" data-cookie="manage">Cookie Preferences</a> tool.</p>
          </div>
        </section>

        <section class="legal-sec" id="privacy-rights">
          <h2><span>06</span>Your Rights</h2>
          <div class="legal-prose">
            <p>You have the right to:</p>
            <ul>
              <li>Access your personal data</li>
              <li>Request correction of inaccurate data</li>
              <li>Request deletion of your personal data</li>
              <li>Opt-out of marketing communications</li>
            </ul>
          </div>
        </section>

        <section class="legal-sec" id="privacy-contact">
          <h2><span>07</span>Contact Us</h2>
          <div class="legal-prose">
            <p>If you have questions about this privacy policy or your personal data, please contact us at:</p>
            <ul>
              <li><strong>Email:</strong> <a href="mailto:info@tanzaniadailytoursandsafari.com">info@tanzaniadailytoursandsafari.com</a></li>
              <li><strong>Phone:</strong> <a href="tel:+255623975934">+255 623 975 934</a></li>
              <li><strong>Address:</strong> Wakala wa Vipimo Building, Moshi, Kilimanjaro, Tanzania</li>
            </ul>
          </div>
        </section>

        <div class="legal-contact">
          <p>This privacy policy is part of our commitment to transparency and protecting your privacy. By using our services, you agree to the collection and use of information as described in this policy.</p>
        </div>
      </div>

    </div>
  </div>
</section>

@endsection