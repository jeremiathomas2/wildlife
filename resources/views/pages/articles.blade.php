@extends('layouts.app')

@php
    $pageTitle = $contents['articles_page_title']->value ?? 'STORIES & GUIDES';
    $pageIntro = $contents['articles_page_intro']->value ?? 'Travel inspiration, park guides and practical advice from our local safari experts.';
    $bgImage = $contents['bg_articles']->value ?? \App\Support\SafariContent::cld(\App\Support\SafariContent::F['pxStudio'], 1920);
    $fmtDate = fn ($a) => $a->published_at ? $a->published_at->format('d M Y') : '';
@endphp

@section('title', 'Tanzania Safari Articles & Travel Guides - Tanzania Daily Tours & Safari')
@section('meta_title', 'Tanzania Safari Articles & Travel Guides - Tanzania Daily Tours & Safari')
@section('meta_description', 'Safari stories, park guides and practical Tanzania travel advice from our local experts — seasons, wildlife, packing and Kilimanjaro tips.')
@section('meta_keywords', 'Tanzania safari articles, travel guides, Serengeti guides, Kilimanjaro advice, safari tips')
@section('meta_image', $featured->cover_image ?? $bgImage)

@section('structured_data')
@php
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'Blog',
        'name' => 'Tanzania Daily Tours & Safari — Articles',
        'description' => strip_tags($pageIntro),
        'url' => url()->current(),
    ];
@endphp
<script type="application/ld+json">
{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
</script>
@endsection

@section('content')

<!-- PAGE HERO -->
<section class="page-hero">
  <div class="hero-bg" style="background-image:url('{{ $bgImage }}')" role="img" aria-label="Tanzania safari articles"></div>
  <div class="container">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Home</a>
      <span>/</span>
      <span>Articles</span>
    </nav>
    <h1>{{ $pageTitle }}</h1>
    <p class="hero-copy">{{ $pageIntro }}</p>
  </div>
</section>

<!-- ARTICLES -->
<section class="page-section articles-section">
  <div class="container">

    @if($featured)
      <!-- FEATURED ARTICLE -->
      <a href="{{ route('articles.detail', $featured->slug) }}" class="articles-featured reveal">
        <div class="af-media">
          @if($featured->cover_image)
            <img src="{{ $featured->cover_image }}" alt="{{ $featured->title }}" loading="eager" />
          @endif
        </div>
        <div class="af-body">
          <span class="article-tag">{{ $featured->category ?: 'Featured' }}</span>
          <h2>{{ $featured->title }}</h2>
          <p>{{ \Illuminate\Support\Str::limit(strip_tags($featured->excerpt ?: $featured->body), 190) }}</p>
          <div class="article-meta">
            <span><i class="fas fa-user"></i> {{ $featured->author ?: 'Safari Team' }}</span>
            <span><i class="fas fa-calendar"></i> {{ $fmtDate($featured) }}</span>
            @if($featured->read_time)<span><i class="fas fa-clock"></i> {{ $featured->read_time }}</span>@endif
          </div>
          <span class="af-cta">Read the story <i class="fas fa-arrow-right"></i></span>
        </div>
      </a>
    @endif

    @if($categories->isNotEmpty())
      <div class="article-filters reveal" role="tablist" aria-label="Filter articles by category">
        <button type="button" class="article-filter active" data-category="all">All</button>
        @foreach($categories as $cat)
          <button type="button" class="article-filter" data-category="{{ \Illuminate\Support\Str::slug($cat) }}">{{ $cat }}</button>
        @endforeach
      </div>
    @endif

    @if($articles->isEmpty())
      <div class="articles-empty reveal">
        <i class="fas fa-newspaper"></i>
        <h3>No articles yet</h3>
        <p>Our local experts are busy writing stories and guides. Please check back soon.</p>
        <a href="{{ route('contact') }}" class="btn btn-primary">TALK TO AN EXPERT</a>
      </div>
    @else
      <div class="articles-grid">
        @foreach($articles as $article)
          <article class="article-card reveal" data-category="{{ \Illuminate\Support\Str::slug($article->category ?? '') }}">
            <a href="{{ route('articles.detail', $article->slug) }}" class="article-thumb">
              @if($article->cover_image)
                <img src="{{ $article->cover_image }}" alt="{{ $article->title }}" loading="lazy" />
              @endif
              @if($article->category)<span class="article-tag">{{ $article->category }}</span>@endif
            </a>
            <div class="article-body">
              <div class="article-meta">
                <span><i class="fas fa-calendar"></i> {{ $fmtDate($article) }}</span>
                @if($article->read_time)<span><i class="fas fa-clock"></i> {{ $article->read_time }}</span>@endif
              </div>
              <h3><a href="{{ route('articles.detail', $article->slug) }}">{{ $article->title }}</a></h3>
              <p>{{ \Illuminate\Support\Str::limit(strip_tags($article->excerpt ?: $article->body), 130) }}</p>
              <a href="{{ route('articles.detail', $article->slug) }}" class="article-more">Read more <i class="fas fa-arrow-right"></i></a>
            </div>
          </article>
        @endforeach
      </div>
    @endif

  </div>
</section>

<!-- CUSTOM CTA -->
<section class="custom-cta">
  <div class="container">
    <div class="reveal-scale">
      <div class="eyebrow eyebrow-light" style="justify-content:center;display:inline-flex;margin-bottom:18px">READY WHEN YOU ARE</div>
      <h2>LET'S PLAN YOUR<br /><em>TANZANIA TRIP.</em></h2>
      <p>Inspired by what you have read? Our safari experts reply within hours — not days.</p>
      <div class="custom-actions">
        <button class="btn btn-accent" data-custom="true">BUILD MY SAFARI</button>
        <a href="{{ route('contact') }}" class="btn btn-outline">TALK TO AN EXPERT</a>
      </div>
    </div>
  </div>
</section>

<!-- NEWSLETTER -->
<section class="newsletter">
  <div class="container">
    <div class="reveal">
      <h2>TANZANIA TRAVEL STORIES,<br />STRAIGHT TO YOUR INBOX.</h2>
      <p>Safari inspiration, travel tips and seasonal offers — a few times a year, never spam.</p>
      <form class="newsletter-form" id="newsletterForm" novalidate>
        <label for="nlEmail" class="sr-only">Email address</label>
        <input type="email" id="nlEmail" placeholder="Your email address" required />
        <button type="submit" class="btn btn-primary">SUBSCRIBE</button>
      </form>
      <p class="privacy-note">We respect your privacy. Unsubscribe at any time.</p>
    </div>
  </div>
</section>

@if($categories->isNotEmpty())
<script>
  (function () {
    var filters = document.querySelectorAll('.article-filter');
    var cards = document.querySelectorAll('.article-card');
    filters.forEach(function (btn) {
      btn.addEventListener('click', function () {
        filters.forEach(function (b) { b.classList.remove('active'); });
        btn.classList.add('active');
        var cat = btn.dataset.category;
        cards.forEach(function (card) {
          var show = cat === 'all' || card.dataset.category === cat;
          card.style.display = show ? '' : 'none';
        });
      });
    });
  })();
</script>
@endif

@endsection
