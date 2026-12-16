@extends('layouts.app')

@section('title', 'About Tanzania Daily Tours & Safari - Local Experts Since 2012')
@section('meta_title', 'About Tanzania Daily Tours & Safari - Local Experts Since 2012')
@section('meta_description', 'Learn about Tanzania Daily Tours & Safari - your trusted local tour operator since 2012. Expert guides, authentic experiences, and unforgettable adventures across Tanzania.')
@section('meta_keywords', 'Tanzania tour operator, local safari guides, about Tanzania tours, Tanzania safari company, Arusha tour operator, experienced safari guides, authentic Tanzania experiences')
@section('meta_image', 'https://res.cloudinary.com/aenplcpl/image/upload/f_auto,q_auto,w_1920/v1782890318/about-story_of4wth.jpg')

@section('structured_data')
@php
    $structuredData = [
        '@context' => 'https://schema.org',
        '@type' => 'AboutPage',
        'name' => 'About Tanzania Daily Tours & Safari',
        'description' => 'Learn about Tanzania Daily Tours & Safari - your trusted local tour operator since 2012',
        'url' => url()->current(),
        'mainEntity' => [
            '@type' => 'Organization',
            'name' => 'Tanzania Daily Tours & Safari',
            'foundingDate' => '2012',
            'description' => 'Expert-guided Tanzania safaris, cultural tours, and Kilimanjaro adventures',
            'employee' => [
                '@type' => 'Person',
                'name' => 'Petro Mihambo',
                'jobTitle' => 'Senior Tour Guide',
                'description' => 'Expert Tanzania safari guide with over 10 years of experience',
            ],
        ],
    ];
@endphp
<script type="application/ld+json">
{!! json_encode($structuredData, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
</script>
@endsection

@section('content')

<!-- PAGE HERO -->
<section class="page-hero">
  <div class="hero-bg" style="background-image:url('{{ $contents['bg_about']->value ?? 'https://res.cloudinary.com/aenplcpl/image/upload/f_auto,q_auto,w_1920/v1782890320/about-hero_dbeshf.jpg' }}')" role="img" aria-label="About Tanzania Daily Tours & Safari"></div>
  <div class="container">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Home</a>
      <span>/</span>
      <span>About</span>
    </nav>
    <h1>{{ $contents['about_page_title']->value ?? 'ABOUT OUR STORY' }}</h1>
    <p class="hero-copy">Born and based in Tanzania — expert guides, authentic experiences and unforgettable adventures since 2012.</p>
  </div>
</section>

<!-- WHO WE ARE -->
<section class="page-section">
  <div class="container">
    <div class="section-head reveal">
      <div class="eyebrow">{{ $contents['about_who_label']->value ?? 'Who We Are' }}</div>
      <h2 class="display-lg">{{ $contents['about_who_title']->value ?? 'ABOUT TANZANIA DAILY TOURS & SAFARI' }}</h2>
    </div>
    <div class="about-prose reveal">
      {!! $contents['about_who_html']->value ?? '<p>Tanzania Daily Tours &amp; Safari is a locally operated Tanzania travel company based in Northern Tanzania, curating seamless adventures across Tanzania &middot; Kenya &middot; Uganda &middot; Rwanda. From Kilimanjaro climbs and iconic safaris to gorilla trekking and Zanzibar escapes, we combine genuine local expertise, personalized planning, and dedicated on-the-ground support across East Africa.</p><h3>Travel Planning with Direct Destination Knowledge</h3><p>Based in Moshi, Kilimanjaro, Tanzania Daily Tours &amp; Safari arranges private safaris, small-group departures, Mount Kilimanjaro climbs, Zanzibar beach holidays, day trips, and seamless East Africa combinations. Our role is to connect every traveller&rsquo;s dates and budget with realistic routing, handpicked accommodation, and experienced local guides.</p><p>We coordinate smooth arrivals and departures from Kilimanjaro International Airport (JRO), Arusha, Moshi, Zanzibar, Nairobi, Entebbe, and Kigali. Every confirmed itinerary clearly outlines all included transport, accommodation, national park fees, meals, transfers, and optional activities&mdash;ensuring complete transparency from day one.</p><ul class="about-list"><li><strong>Local Operations:</strong> Headquartered at the foot of Mount Kilimanjaro with firsthand regional expertise.</li><li><strong>Private &amp; Group Travel:</strong> Flexible itineraries tailored for solo travellers, couples, families, and small groups.</li><li><strong>Clear Booking Support:</strong> Honest advice, realistic routing, and straightforward pricing with zero hidden surprises.</li></ul>' !!}
    </div>
  </div>
</section>

<!-- OUR STORY -->
<section class="intro page-section">
  <div class="container">
    <div class="intro-text reveal-left">
      <span class="intro-big-num" aria-hidden="true">01</span>
      <div class="eyebrow">{{ $contents['about_story_label']->value ?? 'Our Story & Origins' }}</div>
      <h2 class="display-lg">{{ $contents['about_story_title']->value ?? 'INSPIRED BY THE SPIRIT OF KILIMANJARO.' }}</h2>
      <div class="story-prose prose">
        {!! $contents['about_story_text']->value ?? '<p>Our inspiration is rooted in the familiar wildlife and birds that thrive on the slopes of Mount Kilimanjaro&mdash;resilient, adaptable, and deeply connected to the mountain environment we call home.</p><p>Just as these native mountain birds belong naturally to Kilimanjaro&rsquo;s changing landscapes, Tanzania Daily Tours &amp; Safari was born out of our deep familiarity with the mountain and our desire to build an authentic, locally owned company of our own.</p><p>Having spent years working on the mountain and across Tanzania&rsquo;s wilderness, we understand that a successful expedition depends on far more than simply reaching the summit or ticking off a checklist. It takes thorough preparation, experienced leadership, a dependable support team, and genuine respect for every porter, guide, driver, and host who makes the journey possible.</p><p>These are the exact principles we carry into our daily work. They shape how we design every itinerary, how we care for our guests and crew, and the kind of trusted East African travel company we continue to build&mdash;where your dream Tanzanian memories begin.</p>' !!}
      </div>
    </div>
    <div class="story-media reveal-right">
      <div class="story-frame">
        <img src="https://res.cloudinary.com/aenplcpl/image/upload/f_auto,q_auto,w_800/v1783621533/Tanzania_Daily_Tours_and_Safari_guide-Picsart-AiImageEnhancer_qisc5z.png" alt="{{ $contents['about_story_label']->value ?? 'Our Story' }}" />
        <span class="story-badge"><strong>15+</strong>Years of Trust</span>
      </div>
    </div>
  </div>
</section>

<!-- VALUES -->
<section class="page-section alt">
  <div class="container">
    <div class="section-head reveal">
      <div class="eyebrow">{{ $contents['about_values_label']->value ?? 'Our Values' }}</div>
      <h2 class="display-lg">{{ $contents['about_values_title']->value ?? 'WHAT DRIVES US' }}</h2>
    </div>
    <div class="page-info-grid">
      <div class="info-item reveal">
        <i class="fas fa-earth-africa"></i>
        <h4>Sustainability</h4>
        <p>We practice responsible tourism that protects wildlife and supports local communities.</p>
      </div>
      <div class="info-item reveal">
        <i class="fas fa-heart"></i>
        <h4>Authenticity</h4>
        <p>Real experiences with real people. No staged cultural performances.</p>
      </div>
      <div class="info-item reveal">
        <i class="fas fa-award"></i>
        <h4>Excellence</h4>
        <p>From our vehicles to our guides, we settle for nothing less than the best.</p>
      </div>
    </div>
  </div>
</section>

<!-- HOW WE OPERATE -->
<section class="page-section">
  <div class="container">
    <div class="section-head reveal">
      <div class="eyebrow">{{ $contents['about_operate_label']->value ?? 'How We Operate' }}</div>
      <h2 class="display-lg">{{ $contents['about_operate_title']->value ?? 'THE STANDARDS BEHIND EVERY JOURNEY' }}</h2>
      <p>{!! $contents['about_operate_intro']->value ?? 'At <strong>Tanzania Daily Tours &amp; Safari</strong>, we believe the quality of a journey is determined long before it begins&mdash;through the thoughtful decisions we make, the trusted people we work with, and the full responsibility we take from your first inquiry to your final departure day.' !!}</p>
    </div>
    <div class="about-steps">
      @foreach ([
        ['Thoughtful, Realistic Planning', 'Great trips are never rushed or overcrowded. We design itineraries based on actual driving times, seasonal wildlife movements, and proper acclimatization schedules on Mount Kilimanjaro&mdash;so your journey flows naturally without unnecessary fatigue.'],
        ['Experienced Local Crews & Ethical Treatment', 'A safari or mountain climb is only as strong as the team behind it. We work with licensed, knowledgeable local guides, skilled drivers, and dedicated mountain crews who receive fair wages, proper gear, and genuine respect on every expedition.'],
        ['Vetted Accommodation & Reliable Logistics', 'From mountain camps and bush lodges to coastal resorts in Zanzibar and cross-border connections across East Africa, every partner and 4x4 safari vehicle is carefully selected for safety, comfort, and dependability.'],
        ['Accountability from Start to Finish', 'Because we are locally based in Moshi, Kilimanjaro, you are never handed off to distant third parties. Our team monitors every stage of your trip on the ground, offering responsive communication, clear pre-trip preparation, and 24/7 local support until you safely head home.'],
      ] as $i => $step)
        <div class="about-step reveal">
          <span class="step-num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
          <h4>{{ $step[0] }}</h4>
          <p>{{ $step[1] }}</p>
        </div>
      @endforeach
    </div>
  </div>
</section>

<!-- OUR PROMISE -->
<section class="page-section alt">
  <div class="container">
    <div class="section-head reveal">
      <div class="eyebrow">{{ $contents['about_promise_label']->value ?? 'Our Promise' }}</div>
      <h2 class="display-lg">{{ $contents['about_promise_title']->value ?? 'WHAT YOU CAN COUNT ON' }}</h2>
      <p>{!! $contents['about_promise_intro']->value ?? 'At <strong>Tanzania Daily Tours &amp; Safari</strong>, trust is built through clarity, consistency, and accountability. When you travel with us, here is what you can always rely on.' !!}</p>
    </div>
    <div class="about-steps">
      @foreach ([
        ['Personal Communication', 'Your questions deserve thoughtful, human answers&mdash;not automated templates. We take the time to listen, understand what you truly want from your trip, and offer honest, practical advice to help you make informed decisions.'],
        ['Clear, Honest Pricing', 'You should know exactly what your trip costs&mdash;and what that price covers&mdash;before you commit. We outline all inclusions, exclusions, and potential additional expenses upfront so there are no avoidable surprises along the way.'],
        ['Support from Planning to Departure', 'Our commitment goes far beyond the initial booking. We stay actively involved as your departure approaches, coordinating every detail and keeping communication open before, during, and after your journey.'],
        ['A Dedicated Team on the Ground', 'Based right here in Tanzania, our team handles the practical logistics that make each trip run smoothly. From mountain climbs to cross-border safari arrangements, we take full responsibility for our plans and respond quickly whenever circumstances change.'],
      ] as $i => $promise)
        <div class="about-step reveal">
          <span class="step-num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
          <h4>{{ $promise[0] }}</h4>
          <p>{{ $promise[1] }}</p>
        </div>
      @endforeach
    </div>
  </div>
</section>

<!-- TEAM -->
<section class="page-section">
  <div class="container">
    <div class="section-head reveal">
      <div class="eyebrow">Your Host</div>
      <h2 class="display-lg">MEET THE EXPERT</h2>
    </div>
    <div class="reveal-scale" style="max-width:560px;margin:0 auto;">
      <div class="detail-card" style="text-align:center;margin-bottom:0;">
        <div style="width:150px;height:150px;border-radius:50%;overflow:hidden;margin:0 auto 22px;border:4px solid var(--secondary);">
          <img src="https://res.cloudinary.com/aenplcpl/image/upload/f_auto,q_auto,w_400/v1796562308/_DII2201.jpg_kgvcak.jpg" alt="Petro Mihambo" style="width:100%;height:100%;object-fit:cover;" loading="lazy" />
        </div>
        <div class="eyebrow" style="justify-content:center;color:var(--secondary);">Senior Tour Guide</div>
        <h2 style="color:var(--primary);margin:12px 0 6px;">PETRO MIHAMBO</h2>
        <p style="font-size:1.05rem;color:var(--dark);">Let us plan your dream safari journey.</p>
        <p style="font-size:.9rem;color:var(--muted);margin-top:8px;">Enquire now and our travel expert will get back to you within 24 hours.</p>
        <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap;margin-top:24px;">
          <a href="{{ route('contact') }}" class="btn btn-primary">HELP ME PLAN</a>
          <a href="https://wa.me/255623975934" target="_blank" rel="noopener noreferrer" class="btn" style="background:#25D366;border-color:#25D366;color:#fff;"><i class="fab fa-whatsapp"></i> WHATSAPP</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- STATS -->
<section class="stats">
  <div class="container">
    <div class="stats-grid">
      <div class="stat reveal">
        <span class="stat-num" data-count="10" data-suffix="+">0</span>
        <div class="stat-label">Years of Experience</div>
        <div class="stat-note">Local operator</div>
      </div>
      <div class="stat reveal">
        <span class="stat-num" data-count="5000" data-suffix="+">0</span>
        <div class="stat-label">Happy Travelers</div>
        <div class="stat-note">Since 2012</div>
      </div>
      <div class="stat reveal">
        <span class="stat-num" data-count="12">0</span>
        <div class="stat-label">National Parks</div>
        <div class="stat-note">Across Tanzania</div>
      </div>
      <div class="stat reveal">
        <span class="stat-num" data-count="100" data-suffix="%">0</span>
        <div class="stat-label">Local Team</div>
        <div class="stat-note">Born & based in TZ</div>
      </div>
    </div>
  </div>
</section>

@endsection