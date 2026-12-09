@extends('layouts.app')

@section('title', 'Cancellation Policy - Tanzania Daily Tours & Safari')
@section('meta_title', 'Cancellation Policy - Tanzania Daily Tours & Safari')
@section('meta_description', 'Read our cancellation policy for Tanzania safaris and Kilimanjaro climbs. How to cancel a booking, how cancellation charges are calculated, date changes and refunds.')
@section('meta_keywords', 'Tanzania safari cancellation policy, safari refund policy, Kilimanjaro cancellation, booking changes Tanzania, safari deposit refund')
@section('meta_image', 'https://res.cloudinary.com/aenplcpl/image/upload/f_auto,q_auto,w_1920/v1782890323/safari-serengeti_agwjrp.jpg')

@section('structured_data')
@php
    $structuredData = [
        '@context' => 'https://schema.org',
        '@type' => 'WebPage',
        'name' => 'Cancellation Policy',
        'description' => 'How to cancel a booking with Tanzania Daily Tours & Safari, how cancellation charges are calculated, and how refunds are handled',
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
  <div class="hero-bg" style="background-image:url('{{ $contents['bg_cancellation']->value ?? \App\Support\SafariContent::cld(\App\Support\SafariContent::F['clipC7'], 1920) }}')" role="img" aria-label="Cancellation policy"></div>
  <div class="container">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Home</a>
      <span>/</span>
      <span>Cancellation Policy</span>
    </nav>
    <h1>CANCELLATION POLICY</h1>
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
            <li><a href="#cancellation-how">How to Cancel</a></li>
            <li><a href="#cancellation-charges">If You Cancel Your Trip</a></li>
            <li><a href="#cancellation-nonrefundable">Non-Refundable Costs</a></li>
            <li><a href="#cancellation-date-change">Changing Your Travel Dates</a></li>
            <li><a href="#cancellation-early-leave">Leaving a Trip Early or Not Attending</a></li>
            <li><a href="#cancellation-we-cancel">If We Cancel Your Trip</a></li>
            <li><a href="#cancellation-events">Events Outside Our Control</a></li>
            <li><a href="#cancellation-refunds">How Refunds Are Paid</a></li>
            <li><a href="#cancellation-insurance">Travel Insurance</a></li>
          </ol>
        </nav>
        <nav class="legal-others" aria-label="Our policies">
          <p class="legal-side-label">Our policies</p>
          <a href="{{ route('terms') }}">Terms and Conditions</a>
          <a href="{{ route('privacy') }}">Privacy Policy</a>
          <a href="{{ route('cancellation') }}" aria-current="page">Cancellation Policy</a>
        </nav>
      </aside>

      <div class="legal-body">
        <p class="legal-intro">{!! $contents['cancellation_intro']->value ?? 'We understand that plans can change. This policy explains how to cancel a booking with <strong>Tanzania Daily Tours &amp; Safari</strong>, how cancellation charges are calculated, and what happens if you need to change your travel dates or if a trip cannot go ahead as planned.' !!}</p>

        <section class="legal-sec" id="cancellation-how">
          <h2><span>01</span>How to Cancel</h2>
          <div class="legal-prose">
            {!! $contents['cancellation_how_html']->value ?? '<p>If you need to cancel your trip, please notify us in writing by email or through the official WhatsApp contact provided in your booking confirmation.</p><p>Your cancellation takes effect when we receive your written notice. The date we receive it determines the applicable cancellation charge. Please include your full name, booking reference, and scheduled departure date so we can identify your booking and explain the next steps.</p>' !!}
          </div>
        </section>

        <section class="legal-sec" id="cancellation-charges">
          <h2><span>02</span>If You Cancel Your Trip</h2>
          <div class="legal-prose">
            {!! $contents['cancellation_charges_html']->value ?? '<p>Once a booking has been confirmed, we begin making arrangements for your trip and may commit funds to accommodation, transport, park fees, guides, and other services. If you cancel, a cancellation charge will apply according to how far in advance we receive your written notice.</p><p>The cancellation charge is calculated as a percentage of the total price of the cancelled trip using the following schedule:</p><table class="legal-table"><thead><tr><th>Notice Received Before Departure</th><th>Cancellation Charge</th></tr></thead><tbody><tr><td>60 days or more</td><td>10% of the total trip price</td></tr><tr><td>30 &ndash; 59 days</td><td>30% of the total trip price</td></tr><tr><td>15 &ndash; 29 days</td><td>50% of the total trip price</td></tr><tr><td>14 days or less</td><td>100% of the total trip price</td></tr></tbody></table><p>The 30% booking deposit forms part of the total trip price and is not an additional charge on top of the cancellation fee. If you have paid more than the applicable cancellation charge, the remaining amount will be refunded in accordance with this policy. If the amount already paid is less than the applicable cancellation charge, the outstanding balance may remain payable subject to applicable law and the terms of your booking.</p>' !!}
          </div>
        </section>

        <section class="legal-sec" id="cancellation-nonrefundable">
          <h2><span>03</span>Non-Refundable Costs</h2>
          <div class="legal-prose">
            {!! $contents['cancellation_nonrefundable_html']->value ?? '<p>Some bookings involve payments or commitments to third-party suppliers that cannot be recovered once arrangements have been made. These may include specific accommodations, domestic flights, transport, permits, park fees, and other pre-booked services.</p><p>The cancellation schedule in Section 02 is the applicable cancellation charge for your trip; we will not charge the same cost twice. If a particular service has separate, stricter cancellation or refund conditions imposed by a supplier, we will explain those conditions to you in writing before you confirm that service or booking.</p>' !!}
          </div>
        </section>

        <section class="legal-sec" id="cancellation-date-change">
          <h2><span>04</span>Changing Your Travel Dates</h2>
          <div class="legal-prose">
            {!! $contents['cancellation_date_change_html']->value ?? '<p>If you would like to change your travel dates instead of cancelling, please contact us as soon as possible. We will do our best to accommodate the change, depending on availability and the arrangements already made.</p><p>A date change is not automatically guaranteed and may involve additional costs, including supplier charges, revised permits, accommodation changes, transport adjustments, or seasonal differences in the price of the trip. We will explain any applicable costs before confirming the change. If a date change cannot be accommodated and you choose to cancel, the cancellation schedule in Section 02 will apply.</p>' !!}
          </div>
        </section>

        <section class="legal-sec" id="cancellation-early-leave">
          <h2><span>05</span>Leaving a Trip Early or Not Attending</h2>
          <div class="legal-prose">
            {!! $contents['cancellation_early_leave_html']->value ?? '<p>If you arrive late, do not attend a scheduled activity, choose to leave a trip early, or decide not to use part of the services included in your booking, we generally cannot refund the unused portion of the trip.</p><p>For Mount Kilimanjaro climbs and other adventure activities, safety decisions may require changes to the itinerary or an early return. Where a change is necessary for safety, we will act in the best interests of the traveller and the team. Any refund for unused services will depend on the circumstances, the services already provided, and whether any costs can be recovered from suppliers.</p>' !!}
          </div>
        </section>

        <section class="legal-sec" id="cancellation-we-cancel">
          <h2><span>06</span>If We Cancel Your Trip</h2>
          <div class="legal-prose">
            {!! $contents['cancellation_we_cancel_html']->value ?? '<p>If we cancel a trip before departure, we will inform you as soon as reasonably possible and discuss the available options. Depending on the circumstances, these may include an alternative travel date, an alternative arrangement of comparable standard, or a refund for payments received for services we are unable to provide.</p><p>If a trip cannot proceed because of circumstances outside our reasonable control, Section 07 will apply. We will explain the options available and any costs or supplier restrictions that affect the outcome.</p>' !!}
          </div>
        </section>

        <section class="legal-sec" id="cancellation-events">
          <h2><span>07</span>Events Outside Our Control</h2>
          <div class="legal-prose">
            {!! $contents['cancellation_events_html']->value ?? '<p>Some circumstances beyond our reasonable control may affect or prevent a trip from going ahead. These may include extreme weather, natural disasters, epidemics, government restrictions, park closures, civil unrest, transport disruptions, or other events that make travel unsafe or impracticable.</p><p>The safety of our travellers and team remains our top priority. We may need to change, postpone, or cancel part of an itinerary in response to such circumstances. Where possible, we will work with you to find a practical alternative. Refunds or additional costs will depend on the circumstances, the services already provided, and the refund conditions of the suppliers involved. We will communicate these details clearly rather than promise a refund that we are unable to recover from a supplier.</p>' !!}
          </div>
        </section>

        <section class="legal-sec" id="cancellation-refunds">
          <h2><span>08</span>How Refunds Are Paid</h2>
          <div class="legal-prose">
            {!! $contents['cancellation_refunds_html']->value ?? '<p>Where a refund is due, we will confirm the amount in writing and arrange payment using an agreed payment method. The time required to process a refund may depend on the payment provider, bank, or third-party supplier involved.</p><p>Any applicable bank charges, payment-processing fees, or currency-conversion costs will be explained where relevant. We will not deduct fees that have not been disclosed or that cannot lawfully be charged.</p>' !!}
          </div>
        </section>

        <section class="legal-sec" id="cancellation-insurance">
          <h2><span>09</span>Travel Insurance</h2>
          <div class="legal-prose">
            {!! $contents['cancellation_insurance_html']->value ?? '<p>We strongly recommend that all travellers arrange comprehensive travel insurance before departure. Your policy should cover trip cancellation and interruption, medical expenses, emergency evacuation, and activities relevant to your itinerary.</p><p>For Mount Kilimanjaro climbs and high-altitude treks, make sure your insurance specifically covers high-altitude trekking and emergency evacuation at the altitude involved. Please check the policy terms and exclusions carefully, as not all policies provide the same level of cover. Travel insurance may help protect you against costs arising from circumstances covered by your policy, but it does not automatically guarantee reimbursement.</p>' !!}
          </div>
        </section>

        <div class="legal-contact">
          <p class="legal-side-label">Contact for Cancellations &amp; Amendments</p>
          <p>Tanzania Daily Tours &amp; Safari<br>
            Phone / WhatsApp: <a href="tel:+255623975934">+255 623 975 934</a><br>
            Email: <a href="mailto:info@tanzaniadailytoursandsafari.com">info@tanzaniadailytoursandsafari.com</a>
          </p>
          <a href="{{ route('contact') }}" class="legal-contact-link">Contact us <i class="fa-solid fa-arrow-right-long"></i></a>
        </div>
      </div>

    </div>
  </div>
</section>

@endsection
