@extends('layouts.app')

@section('title', 'Tanzania Safari Reviews - What Our Travelers Say')
@section('meta_title', 'Tanzania Safari Reviews - What Our Travelers Say')
@section('meta_description', 'Read genuine Tanzania safari reviews from our travelers. See why people choose us for Serengeti safaris, Kilimanjaro treks, and Moshi day trips.')
@section('meta_keywords', 'Tanzania safari reviews, Tanzania tour operator reviews, Serengeti safari reviews, Kilimanjaro climb reviews, Zanzibar tour reviews, customer testimonials Tanzania')
@section('meta_image', 'https://res.cloudinary.com/aenplcpl/image/upload/f_auto,q_auto,w_1920/v1782890322/safari-ngorongoro_j04gqg.jpg')

@section('structured_data')
@php
    $reviews = collect($testimonials ?? []);
    $reviewCount = $reviews->count();
    $avgRating = $reviewCount > 0 ? round($reviews->avg('rating'), 1) : 0;

    $mainEntity = [
        '@type' => 'TravelAgency',
        'name' => 'Tanzania Daily Tours & Safari',
    ];
    if ($reviewCount > 0) {
        $mainEntity['aggregateRating'] = [
            '@type' => 'AggregateRating',
            'ratingValue' => (string) $avgRating,
            'reviewCount' => (string) $reviewCount,
            'bestRating' => '5',
            'worstRating' => '1',
        ];
    }
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'ReviewPage',
        'name' => 'Tanzania Safari Reviews',
        'description' => 'Read genuine Tanzania safari reviews from our travelers',
        'url' => url()->current(),
        'mainEntity' => $mainEntity,
    ];
@endphp
<script type="application/ld+json">{!! json_encode($schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) !!}</script>
@endsection

@section('content')

<!-- PAGE HERO -->
<section class="page-hero">
  <div class="hero-bg" style="background-image:url('{{ $contents['bg_reviews']->value ?? 'https://res.cloudinary.com/aenplcpl/image/upload/f_auto,q_auto,w_1920/v1782890322/reviews-header_wnccc3.jpg' }}')" role="img" aria-label="Traveler reviews"></div>
  <div class="container">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Home</a>
      <span>/</span>
      <span>Reviews</span>
    </nav>
    <h1>{{ $contents['reviews_page_title']->value ?? 'TRAVELER REVIEWS' }}</h1>
    <p class="hero-copy">
      @for($i = 1; $i <= 5; $i++)
        <i class="fas fa-star" style="color:var(--accent);{{ $i <= round($avgRating) ? '' : 'opacity:.35' }}"></i>
      @endfor
      {{ $reviewCount > 0 ? number_format($avgRating, 1) : '—' }}
      <span style="color:rgba(255,255,255,.7);"> ({{ $reviewCount }} reviews)</span>
    </p>
  </div>
</section>

<!-- REVIEWS SLIDER -->
<section class="reviews page-section" id="reviews" style="padding:60px 0 50px;">
  <div class="container">
    <div class="section-head light reveal" style="margin-bottom:32px;">
      <div class="eyebrow eyebrow-light">TRAVELER STORIES</div>
      <h2 class="display-lg light">WHAT OUR GUESTS SAY</h2>
    </div>
    @php
      $displayReviews = collect($testimonials ?? [])->filter(fn($r) => !empty($r->name) && !empty($r->text))->values();
    @endphp
    <div class="reviews-slider" id="reviewsSlider">
      @forelse($displayReviews as $i => $r)
        @php
          $stars = max(1, min(5, (int) ($r->rating ?? 5)));
          $meta = !empty($r->tour) ? ucwords($r->tour) . ' Tour' : 'Tanzania Tour';
        @endphp
        <div class="review-card {{ $i === 0 ? 'active' : '' }}" data-rev="{{ $i }}">
          <div class="review-quote">"</div>
          <div class="review-stars">{{ str_repeat('★', $stars) }}</div>
          <blockquote>{{ $r->text }}</blockquote>
          <div class="review-author">{{ $r->name }}<span class="review-meta">{{ $meta }}</span></div>
        </div>
      @empty
        <div class="review-card active" data-rev="0">
          <div class="review-quote">"</div>
          <div class="review-stars">★★★★★</div>
          <blockquote>No published reviews yet. Check back soon for traveler stories.</blockquote>
          <div class="review-author">Tanzania Daily Tours &amp; Safari<span class="review-meta">Traveler Stories</span></div>
        </div>
      @endforelse
    </div>
    <div class="review-dots" id="revDots" role="tablist" aria-label="Reviews">
      @foreach($displayReviews as $i => $r)
        <button class="{{ $i === 0 ? 'active' : '' }}" data-revdot="{{ $i }}" aria-label="Show review {{ $i + 1 }}"></button>
      @endforeach
    </div>
    <div class="review-nav">
      <button id="revPrev" aria-label="Previous review"><i class="fas fa-chevron-left"></i></button>
      <button id="revNext" aria-label="Next review"><i class="fas fa-chevron-right"></i></button>
    </div>
    <p class="review-note" id="reviewsNote">{{ $displayReviews->count() > 0 ? 'Trusted by travelers — verified published reviews.' : 'Published reviews will appear here.' }}</p>
  </div>
</section>

<!-- REVIEW CTA + TRIPADVISOR -->
<section class="page-section alt" style="padding-top:70px;padding-bottom:90px;">
  <div class="container">
    <div class="page-detail-grid" style="grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:26px;">
      <div class="detail-card reveal">
        <h2><span class="mm">+</span>{{ $contents['reviews_cta_text']->value ?? 'Traveled with us? Share your experience!' }}</h2>
        <p style="color:var(--muted);margin-bottom:22px;">Your story helps other travelers discover Tanzania with confidence.</p>
        <a href="https://www.tripadvisor.com/Attraction_Review-g317084-d34526433-Reviews-Tanzania_Daily_Tours_and_Safari-Moshi_Kilimanjaro_Region.html" target="_blank" rel="noopener noreferrer" class="btn btn-primary">{{ $contents['reviews_cta_button']->value ?? 'Write a Review' }}</a>
      </div>
      <div class="detail-card reveal">
        <h2 style="display:flex;align-items:center;gap:10px;"><span class="mm">★</span>TripAdvisor</h2>
        <p style="color:var(--muted);margin-bottom:22px;">Share your experience on TripAdvisor and help travelers discover Tanzania with us.</p>
        <div id="TA_rated458" class="TA_rated">
          <ul id="OEQBtiJT1z9h" class="TA_links fjINTJ8nYkf" style="list-style:none;display:flex;gap:16px;align-items:center;">
            <li id="GLvFwnFD" class="0neu5M">
              <a target="_blank" href="https://www.tripadvisor.com/Attraction_Review-g317084-d34526433-Reviews-Tanzania_Daily_Tours_and_Safari-Moshi_Kilimanjaro_Region.html">
                <img src="https://www.tripadvisor.com/img/cdsi/img2/badges/ollie-11424-2.gif" alt="TripAdvisor" loading="lazy" />
              </a>
            </li>
          </ul>
        </div>
        <script async src="https://www.jscache.com/wejs?wtype=rated&uniq=458&locationId=34526433&lang=en_US&display_version=2" data-loadtrk onload="this.loadtrk=true"></script>
      </div>
      <div class="detail-card reveal">
        <h2><i class="fas fa-plane" style="color:var(--accent);margin-right:10px;"></i>GoAfricaBookings</h2>
        <p style="color:var(--muted);margin-bottom:22px;">See our verified operator profile and traveler feedback on GoAfricaBookings.</p>
        <a href="https://goafricabookings.com/operators/tanzania-daily-tours-safari" target="_blank" rel="noopener" title="GoAfricaBookings" style="display:inline-block;">
          <img src="https://api.goafricabookings.com/api/v1/operators/tanzania-daily-tours-safari/badge.svg" width="240" height="90" alt="GoAfricaBookings" loading="lazy" />
        </a>
      </div>
      <div class="detail-card reveal">
        <h2><i class="fab fa-google" style="color:var(--accent);margin-right:10px;"></i>Google Reviews</h2>
        <p style="color:var(--muted);margin-bottom:22px;">Loved your tour? Rate your experience on our Google Business Profile — it helps fellow travelers discover Tanzania with confidence.</p>
        <a href="https://share.google/h8wuXNZvpxZORnFZ3" target="_blank" rel="noopener noreferrer" class="btn btn-primary">Rate us on Google</a>
      </div>
    </div>
  </div>
</section>

@endsection