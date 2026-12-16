@extends('layouts.app')

@section('title', 'Tanzania Daily Tours & Safari — Discover Tanzania')
@section('meta_title', 'Tanzania Daily Tours & Safari — Discover Tanzania')
@section('meta_description', 'Tanzania Daily Tours & Safari — day trips, multi-day wildlife safaris, Kilimanjaro hikes, cultural tours and Zanzibar escapes. Expert local guides, private 4x4 safaris, transparent pricing.')
@section('meta_keywords', 'Tanzania safari, day tours, Serengeti, Ngorongoro, Kilimanjaro, Materuni, Chemka, Marangu, Zanzibar, Tanzania tours')

@php
    $offerTours = \App\Support\SafariContent::buildTours(
        $tours ?? \App\Models\Destination::where('status', 'Published')->get()
    );
    $offerItems = collect($offerTours)
        ->filter(function ($t) { return $t['id'] !== 'custom-safari'; })
        ->values()
        ->map(function ($t) {
            $item = [
                '@type' => 'Offer',
                'itemOffered' => [
                    '@type' => 'TouristTrip',
                    'name' => $t['title'],
                    'description' => mb_substr($t['overview'], 0, 120),
                    'image' => $t['image'],
                ],
                'priceCurrency' => 'USD',
            ];
            if ($t['price'] > 0) { $item['price'] = (string) $t['price']; }
            return $item;
        })
        ->all();
    $travelAgencySchema = [
        '@context' => 'https://schema.org',
        '@type' => 'TravelAgency',
        'name' => 'Tanzania Daily Tours & Safari',
        'url' => 'https://www.tanzaniadailytoursandsafari.com',
        'telephone' => '+255623975934',
        'email' => 'info@tanzaniadailytoursandsafari.com',
        'image' => 'https://res.cloudinary.com/aenplcpl/image/upload/f_auto,q_auto,w_1200/v1782890323/safari-serengeti_agwjrp.jpg',
        'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Moshi', 'addressCountry' => 'TZ'],
        'sameAs' => [
            'https://www.instagram.com/tanzania_dailytours_and_safari/',
            'https://www.facebook.com/tanzaniadailytoursandsafari',
            'https://twitter.com/tanzaniadailytours',
            'https://www.tripadvisor.com/Attraction_Review-g317084-d34526433-Reviews-Tanzania_Daily_Tours_and_Safari-Moshi_Kilimanjaro_Region.html',
        ],
        'description' => 'Day trips, multi-day safaris, Kilimanjaro hikes and Zanzibar escapes in Tanzania.',
        'hasOfferCatalog' => [
            '@type' => 'OfferCatalog',
            'name' => 'Tanzania Tours & Safaris',
            'itemListElement' => $offerItems,
        ],
    ];
@endphp

@section('structured_data')
<script type="application/ld+json">
{!! json_encode($travelAgencySchema, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
</script>
@endsection

@section('content')

<!-- HERO -->
<section class="hero" id="hero" aria-label="Featured Tanzania experiences">
  <div class="hero-slides" id="heroSlides"></div>

  <div class="hero-ring" aria-hidden="true"></div>
  <div class="hero-vertical" aria-hidden="true">TANZANIA • EAST AFRICA</div>
  <div class="hero-big-num" aria-hidden="true">01</div>
  <div class="hero-coords" aria-hidden="true">3.3869° S · 36.6830° E</div>

  <div class="container hero-inner">
    <div class="hero-eyebrow">TANZANIA • EAST AFRICA</div>
    <h1 id="heroTitle" style="font-size:clamp(2.3rem,5.3vw,4.5rem);line-height:1.1;max-width:900px;">Explore Tanzania With Trusted Local Experts<br /></h1>
    <div class="hero-sub" id="heroSub">Trusted Local Experts . With Experiences</div>
    <p class="hero-copy" id="heroCopy">Plan a private safari, Kilimanjaro climb, Zanzibar holiday or tailor-made Tanzania journey with professional local guides, reliable 4x4 vehicles and personal support from first inquiry to final departure.</p>
    <div class="hero-actions">
      <a href="#tours" class="btn btn-accent">EXPLORE TOURS</a>
      <button class="btn btn-outline" data-booking="true">PLAN YOUR SAFARI</button>
    </div>
  </div>

  <div class="hero-controls">
    <div class="hero-dots" role="tablist" aria-label="Hero slides">
      @php($heroSlideCount = count(\App\Support\SafariContent::hero()))
      @for($i = 0; $i < $heroSlideCount; $i++)
        <button class="{{ $i === 0 ? 'active' : '' }}" role="tab" aria-selected="{{ $i === 0 ? 'true' : 'false' }}" aria-label="Slide {{ $i + 1 }}" data-go="{{ $i }}"></button>
      @endfor
    </div>
    <div class="hero-counter"><b id="heroCurrent">01</b> / {{ str_pad($heroSlideCount, 2, '0', STR_PAD_LEFT) }}</div>
    <div class="hero-arrows">
      <button id="heroPrev" aria-label="Previous slide"><i class="fas fa-chevron-left"></i></button>
      <button id="heroNext" aria-label="Next slide"><i class="fas fa-chevron-right"></i></button>
    </div>
  </div>
</section>

<!-- TOUR FINDER -->
<div class="tour-finder" id="finder">
  <div class="finder-card">
    <div class="finder-title"><i class="fas fa-compass"></i> FIND YOUR TANZANIA EXPERIENCE</div>
    <div class="field">
      <label for="fDest">Destination</label>
      <select id="fDest">
        <option>Tanzania (All)</option>
        <option>Serengeti</option>
        <option>Ngorongoro</option>
        <option>Tarangire</option>
        <option>Lake Manyara</option>
        <option>Kilimanjaro</option>
        <option>Arusha</option>
        <option>Moshi</option>
        <option>Zanzibar</option>
      </select>
    </div>
    <div class="field">
      <label for="fType">Tour Type</label>
      <select id="fType">
        <option>Any Experience</option>
        <option>Safari</option>
        <option>Day Trip</option>
        <option>Cultural</option>
        <option>Kilimanjaro</option>
        <option>Beach</option>
      </select>
    </div>
    <div class="field">
      <label for="fDur">Duration</label>
      <select id="fDur">
        <option>Any Duration</option>
        <option>1 Day</option>
        <option>2–3 Days</option>
        <option>4–7 Days</option>
        <option>8+ Days</option>
      </select>
    </div>
    <div class="field">
      <label for="fTrav">Travelers</label>
      <select id="fTrav">
        <option>2 Adults</option>
        <option>1 Adult</option>
        <option>Family</option>
        <option>Group (4+)</option>
      </select>
    </div>
    <button class="btn btn-primary" id="finderBtn">FIND MY TOUR</button>
  </div>
</div>

<!-- INTRO -->
<section class="intro section-lg" id="about">
  <div class="container">
    <div class="intro-text reveal-left">
      <span class="intro-big-num" aria-hidden="true">01</span>
      <div class="eyebrow">THE TANZANIA DAILY STORY</div>
      <h2 class="display-lg">TANZANIA,<br /><em>BEYOND EXPECTATIONS.</em></h2>
      <p>Tanzania Daily Tours & Safari offers experiences that range from single unforgettable day trips to fully guided multi-day wildlife safaris. From the Materuni waterfall and the warm waters of Chemka, to the Ngorongoro Crater and the endless Serengeti plains — we design journeys that stay with you long after you leave.</p>
      <p>Our local guides are born and based in Tanzania, so every route, viewpoint and cultural encounter is delivered with genuine insight.</p>
      <a href="{{ route('about') }}" class="btn btn-primary">DISCOVER OUR STORY</a>
    </div>
    <div class="intro-imgs reveal-right">
      <img class="intro-img-main" src="{{ \App\Support\SafariContent::cld(\App\Support\SafariContent::F['pxClark'], 800) }}" alt="Campfire evening under the Tanzania sky" loading="lazy" />
      <img class="intro-img-sub" src="{{ \App\Support\SafariContent::cld(\App\Support\SafariContent::F['pxNing'], 600) }}" alt="Serengeti dawn" loading="lazy" />
      <div class="intro-deco" aria-hidden="true"></div>
      <div class="intro-badge">15+ Years<small>Local Expertise</small></div>
    </div>
  </div>
</section>

<!-- CATEGORIES — sticky backdrop, cards scroll over it -->
<section class="categories" id="categories">
  <div class="categories-bg" aria-hidden="true">
    <img src="https://res.cloudinary.com/aenplcpl/image/upload/v1790003333/download_34_jzg9ti.jpg" alt="" loading="lazy" decoding="async" />
  </div>
  <div class="container categories-inner">
    <div class="section-head light reveal">
      <div class="eyebrow eyebrow-light">CHOOSE YOUR ADVENTURE</div>
      <h2 class="display-lg light">EXPLORE BY CATEGORY</h2>
      <p>Six ways to experience Tanzania — from a single day to a once-in-a-lifetime journey.</p>
    </div>
    <div class="cat-grid">
      <article class="cat-card reveal-scale" data-filter="safari">
        <div class="cat-head">
          <span class="cat-num">01</span>
          <span class="cat-icon"><i class="fas fa-binoculars"></i></span>
        </div>
        <h3>MULTI-DAY SAFARIS</h3>
        <p>3, 4, 5, 7 &amp; 10+ day journeys through the northern circuit.</p>
        <span class="cat-link">VIEW SAFARIS <i class="fas fa-arrow-right"></i></span>
      </article>
      <article class="cat-card reveal-scale" data-filter="day-trip">
        <div class="cat-head">
          <span class="cat-num">02</span>
          <span class="cat-icon"><i class="fas fa-water"></i></span>
        </div>
        <h3>DAY TRIPS</h3>
        <p>Waterfalls, hot springs and cultural tours from Moshi or Arusha.</p>
        <span class="cat-link">VIEW DAY TRIPS <i class="fas fa-arrow-right"></i></span>
      </article>
      <article class="cat-card reveal-scale" data-filter="kilimanjaro">
        <div class="cat-head">
          <span class="cat-num">03</span>
          <span class="cat-icon"><i class="fas fa-mountain"></i></span>
        </div>
        <h3>KILIMANJARO</h3>
        <p>Day hikes and full summit expeditions on Africa's highest peak.</p>
        <span class="cat-link">EXPLORE KILIMANJARO <i class="fas fa-arrow-right"></i></span>
      </article>
      <article class="cat-card reveal-scale" data-filter="cultural">
        <div class="cat-head">
          <span class="cat-num">04</span>
          <span class="cat-icon"><i class="fas fa-people-group"></i></span>
        </div>
        <h3>CULTURAL TOURS</h3>
        <p>Chagga and Maasai communities, coffee farms and village life.</p>
        <span class="cat-link">DISCOVER CULTURE <i class="fas fa-arrow-right"></i></span>
      </article>
      <article class="cat-card reveal-scale" data-filter="beach">
        <div class="cat-head">
          <span class="cat-num">05</span>
          <span class="cat-icon"><i class="fas fa-umbrella-beach"></i></span>
        </div>
        <h3>ZANZIBAR</h3>
        <p>Beach escapes, Stone Town, spice tours and snorkelling.</p>
        <span class="cat-link">DISCOVER ZANZIBAR <i class="fas fa-arrow-right"></i></span>
      </article>
      <article class="cat-card reveal-scale" data-filter="custom">
        <div class="cat-head">
          <span class="cat-num">06</span>
          <span class="cat-icon"><i class="fas fa-wand-magic-sparkles"></i></span>
        </div>
        <h3>CUSTOM SAFARIS</h3>
        <p>Tell us your dream and we'll design the perfect Tanzania itinerary.</p>
        <span class="cat-link">BUILD MY SAFARI <i class="fas fa-arrow-right"></i></span>
      </article>
    </div>
  </div>
</section>

<!-- TOURS -->
<section class="tours-section section-lg tight-top" id="tours">
  <div class="container">
    <div class="section-head reveal head-white">
      <div class="eyebrow">OUR TOURS & SAFARIS</div>
      <h2 class="display-lg">DAY TRIPS & SAFARIS</h2>
      <p>Complete, transparent itineraries — from a single day at Materuni to a multi-day Serengeti safari.</p>
    </div>

    <div class="filter-bar reveal">
      <div class="filter-tabs" role="tablist">
        <button class="active" data-filter="all">All Tours</button>
        <button data-filter="day-trip">Day Trips</button>
        <button data-filter="safari">Safaris</button>
        <button data-filter="kilimanjaro">Kilimanjaro</button>
        <button data-filter="cultural">Cultural</button>
        <button data-filter="beach">Beach</button>
      </div>
      <div class="sort-select">
        <label for="sortSel">Sort:</label>
        <select id="sortSel">
          <option value="popular">Popular</option>
          <option value="price-asc">Price: Low → High</option>
          <option value="price-desc">Price: High → Low</option>
          <option value="duration">Duration</option>
        </select>
      </div>
    </div>

    <div class="tours-grid" id="toursGrid" data-limit="6"></div>
    <div class="tours-more">
      <a class="btn btn-primary" href="{{ route('destinations') }}">EXPLORE MORE TOURS <i class="fas fa-arrow-right"></i></a>
    </div>
  </div>
</section>

<!-- DESTINATIONS -->
@php($showcaseDestinations = \App\Support\SafariContent::showcaseDestinations())
@php($publishedSlugs = ($tours ?? collect())->pluck('slug')->all())
<section class="destinations" id="destinations">
  <div class="dest-bg" aria-hidden="true">
    <img src="https://res.cloudinary.com/aenplcpl/image/upload/v1792653096/Nature-Experience_eqwfyj.jpg" alt="" loading="lazy" decoding="async" />
  </div>
  <div class="container">
    <div class="section-head light reveal">
      <div class="eyebrow eyebrow-light">WHERE TO GO</div>
      <h2 class="display-lg light">ICONIC DESTINATIONS</h2>
      <p>From the endless plains of the Serengeti to the spice-scented shores of Zanzibar.</p>
    </div>

    <div class="dest-rows">
      @foreach($showcaseDestinations as $i => $d)
        @php($imageLeft = $i % 2 === 0)
        @php($detailSlug = ($d['slug'] && in_array($d['slug'], $publishedSlugs, true)) ? $d['slug'] : null)
        <article class="dest-row {{ $imageLeft ? 'is-left' : 'is-right' }}">
          <div class="dest-media reveal-{{ $imageLeft ? 'left' : 'right' }}">
            <img src="{{ $d['image_url'] ?? \App\Support\SafariContent::cld(\App\Support\SafariContent::F[$d['image']], 1200) }}"
                 alt="{{ $d['imageAlt'] }}" loading="lazy" decoding="async" width="1200" height="900" />
            <span class="dest-badge">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
          </div>

          <div class="dest-body reveal-{{ $imageLeft ? 'right' : 'left' }}">
            <div class="eyebrow eyebrow-light">{{ $d['eyebrow'] }}</div>
            <h3 class="dest-title">{{ $d['heading'] }}</h3>
            @foreach($d['body'] as $paragraph)
              <p class="dest-text">{{ $paragraph }}</p>
            @endforeach

            <ul class="dest-highlights">
              @foreach($d['highlights'] as $highlight)
                <li><i class="fas fa-check" aria-hidden="true"></i>{{ $highlight }}</li>
              @endforeach
            </ul>

            <a class="btn btn-accent dest-cta"
               href="{{ $detailSlug ? route('destination.detail', $detailSlug) : route('destinations') }}"
               aria-label="Explore {{ $d['title'] }}">
              EXPLORE DESTINATION <i class="fas fa-arrow-right" aria-hidden="true"></i>
            </a>
          </div>
        </article>
      @endforeach
    </div>
  </div>
</section>

<!-- WHY US -->
<section class="why" id="why">
  <div class="container">
    <div class="section-head reveal">
      <div class="eyebrow">WHY BOOK WITH US</div>
      <h2 class="display-lg">THE TANZANIA DAILY DIFFERENCE</h2>
    </div>
    <div class="why-grid">
      <div class="why-item reveal">
        <div class="why-icon"><i class="fas fa-truck-monster"></i></div>
        <h4>Private 4x4 Safaris</h4>
        <p>Custom safari vehicles with pop-up roofs, large windows and guaranteed window seats for every guest.</p>
      </div>
      <div class="why-item reveal">
        <div class="why-icon"><i class="fas fa-user-tie"></i></div>
        <h4>Expert Local Guides</h4>
        <p>Born and based in Tanzania, our guides know every route, watering hole and cultural encounter.</p>
      </div>
      <div class="why-item reveal">
        <div class="why-icon"><i class="fas fa-tag"></i></div>
        <h4>Transparent Pricing</h4>
        <p>Clear inclusions, exclusions and pricing. No hidden fees — what you see is what you pay.</p>
      </div>
      <div class="why-item reveal">
        <div class="why-icon"><i class="fas fa-calendar-check"></i></div>
        <h4>Flexible Booking</h4>
        <p>Free date changes on most bookings. We work around your travel plans, not the other way around.</p>
      </div>
      <div class="why-item reveal">
        <div class="why-icon"><i class="fas fa-headset"></i></div>
        <h4>Local Support</h4>
        <p>Real people, based in Tanzania, ready to help before, during and after your journey.</p>
      </div>
      <div class="why-item reveal">
        <div class="why-icon"><i class="fas fa-clock"></i></div>
        <h4>24/7 On-Ground Assistance</h4>
        <p>From arrival to departure, our team is only a phone call away — day or night.</p>
      </div>
    </div>
  </div>
</section>

<!-- KILIMANJARO -->
<section class="kili" id="kilimanjaro">
  <img class="bg" src="{{ \App\Support\SafariContent::cld(\App\Support\SafariContent::F['safariKilimanjaro'], 1800) }}" alt="Mount Kilimanjaro" loading="lazy" />
  <div class="kili-overlay"></div>
  <div class="container">
    <div class="kili-content reveal-left">
      <div class="kili-label">MOUNT KILIMANJARO • 5,895 M</div>
      <h2>CONQUER<br /><em>AFRICA'S ROOF.</em></h2>
      <p>From a single-day hike to Mandara Hut on the Marangu Route, to a full Machame summit expedition — we'll help you prepare, acclimatise and reach the top safely.</p>
      <div class="kili-features">
        <span><i class="fas fa-check"></i> Marangu Day Hike</span>
        <span><i class="fas fa-check"></i> Machame Route</span>
        <span><i class="fas fa-check"></i> Expert Mountain Crews</span>
        <span><i class="fas fa-check"></i> Full Gear Support</span>
      </div>
      <a class="btn btn-accent" href="{{ route('destination.detail', 'kilimanjaro-day-hike') }}">EXPLORE KILIMANJARO</a>
    </div>
  </div>
</section>

<!-- ZANZIBAR -->
<section class="zanzibar" id="zanzibar">
  <div class="container">
    <div class="zanzibar-imgs reveal-left">
    <img class="zanzibar-img-sub" src="{{ \App\Support\SafariContent::cld(\App\Support\SafariContent::F['pxKeegan'], 600) }}" alt="From safari to sea — game viewing on the way to the coast" loading="lazy" />  
    <img class="zanzibar-img-main" src="{{ \App\Support\SafariContent::cld(\App\Support\SafariContent::F['zanzibarMain'], 800) }}" alt="Zanzibar beach" loading="lazy" />
    </div>
    <div class="zanzibar-text reveal-right">
      <div class="eyebrow">ZANZIBAR ESCAPES</div>
      <h2 class="display-lg">FROM SAVANNAH<br /><em>TO SEA.</em></h2>
      <p>After the plains and the crater, unwind on Zanzibar's powder-white beaches. Explore historic Stone Town, tour spice farms, snorkel the reefs and watch the sunset from a traditional dhow.</p>
      <div class="zanzibar-list">
        <span>Stone Town</span>
        <span>Spice Tours</span>
        <span>Snorkelling</span>
        <span>Sunset Dhow</span>
        <span>Beach Resorts</span>
      </div>
      <a class="btn btn-primary" href="{{ route('destination.detail', 'zanzibar-day-trip') }}">DISCOVER ZANZIBAR</a>
    </div>
  </div>
</section>

<!-- CUSTOM CTA -->
<section class="custom-cta">
  <div class="container">
    <div class="reveal-scale">
      <div class="eyebrow eyebrow-light" style="justify-content:center;display:inline-flex;margin-bottom:18px">TAILOR-MADE JOURNEYS</div>
      <h2>YOUR TANZANIA.<br /><em>YOUR WAY.</em></h2>
      <p>Tell us what you want to experience and our safari experts will help design a journey around your time, interests and travel style.</p>
      <div class="custom-actions">
        <button class="btn btn-accent" data-custom="true">BUILD MY SAFARI</button>
        <button class="btn btn-outline" data-booking="true">TALK TO AN EXPERT</button>
      </div>
    </div>
  </div>
</section>

<!-- STATS -->
<section class="stats">
  <div class="container">
    <div class="stats-grid">
      <div class="stat reveal">
        <span class="stat-num" data-count="15">0</span>
        <div class="stat-label">Years Experience</div>
        <div class="stat-note">Local operator</div>
      </div>
      <div class="stat reveal">
        <span class="stat-num" data-count="10000" data-suffix="+">0</span>
        <div class="stat-label">Happy Travelers</div>
        <div class="stat-note">Since 2009</div>
      </div>
      <div class="stat reveal">
        <span class="stat-num" data-count="50" data-suffix="+">0</span>
        <div class="stat-label">Expert Guides</div>
        <div class="stat-note">Across Tanzania</div>
      </div>
      <div class="stat reveal">
        <span class="stat-num" data-count="100" data-suffix="%">0</span>
        <div class="stat-label">Satisfaction</div>
        <div class="stat-note">Guest feedback</div>
      </div>
    </div>
  </div>
</section>

@endsection