@extends('layouts.app')

@section('title', 'Terms & Conditions - Tanzania Daily Tours & Safari')
@section('meta_title', 'Terms & Conditions - Tanzania Daily Tours & Safari')
@section('meta_description', 'Read our terms and conditions for booking Tanzania safaris. Cancellation policy, payment terms, booking requirements, and travel insurance information.')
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
  <div class="hero-bg" style="background-image:url('{{ \App\Support\SafariContent::cld(\App\Support\SafariContent::F['clipC7'], 1920) }}')" role="img" aria-label="Terms and conditions"></div>
  <div class="container">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Home</a>
      <span>/</span>
      <span>Terms & Conditions</span>
    </nav>
    <h1>Terms & Conditions</h1>
    <p class="hero-copy"><strong>Last Updated:</strong> December 2026</p>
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
            <li><a href="#terms-booking">Booking and Deposit</a></li>
            <li><a href="#terms-cancellation">Cancellation &amp; Refund Policy</a></li>
            <li><a href="#terms-insurance">Travel Insurance</a></li>
            <li><a href="#terms-alteration">Alteration of Tours</a></li>
            <li><a href="#terms-liability">Liability</a></li>
          </ol>
        </nav>
        <nav class="legal-others" aria-label="Our policies">
          <p class="legal-side-label">Our policies</p>
          <a href="{{ route('terms') }}" aria-current="page">Terms and Conditions</a>
          <a href="{{ route('privacy') }}">Privacy Policy</a>
          <a href="{{ route('terms') }}#cancellation">Cancellation Policy</a>
        </nav>
      </aside>

      <div class="legal-body">
        <p class="legal-intro">Welcome to Tanzania Daily Tours &amp; Safari. These terms and conditions outline the rules and regulations for the use of our services and website. By booking a tour with us, you agree to be bound by the following terms:</p>

        <section class="legal-sec" id="terms-booking">
          <h2><span>01</span>Booking and Deposit</h2>
          <div class="legal-prose">
            <ul>
              <li>A deposit of 30% is required at the time of booking to secure your reservation.</li>
              <li>The remaining balance must be paid at least 30 days before the commencement of the tour.</li>
              <li>For bookings made within 30 days of departure, full payment is required immediately.</li>
            </ul>
          </div>
        </section>

        <section class="legal-sec" id="terms-cancellation">
          <span class="legal-anchor" id="cancellation" aria-hidden="true"></span>
          <h2><span>02</span>Cancellation &amp; Refund Policy</h2>
          <div class="legal-prose">
            <p>Cancellations must be submitted in writing. The following fees apply based on when the notice is received:</p>
            <ul>
              <li>60+ days before arrival: 10% of the total cost is retained.</li>
              <li>30-59 days before arrival: 50% of the total cost is retained.</li>
              <li>Less than 30 days before arrival: 100% of the total cost is retained (No refund).</li>
            </ul>
          </div>
        </section>

        <section class="legal-sec" id="terms-insurance">
          <h2><span>03</span>Travel Insurance</h2>
          <div class="legal-prose">
            <p>Tanzania Daily Tours &amp; Safari does not provide travel insurance. It is a mandatory requirement for all clients to have comprehensive travel insurance covering medical expenses, emergency repatriation, personal accident, and trip cancellation.</p>
          </div>
        </section>

        <section class="legal-sec" id="terms-alteration">
          <h2><span>04</span>Alteration of Tours</h2>
          <div class="legal-prose">
            <p>The company reserves the right to alter arrangements or cancel a route due to logistical reasons, safety concerns, or weather conditions. In such cases, we will provide an alternative of similar value.</p>
          </div>
        </section>

        <section class="legal-sec" id="terms-liability">
          <h2><span>05</span>Liability</h2>
          <div class="legal-prose">
            <p>While we take every precaution to ensure your safety, the company is not liable for personal injury, loss of luggage, or delays caused by circumstances beyond our control (Force Majeure).</p>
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