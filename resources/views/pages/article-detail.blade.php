@extends('layouts.app')

@php
    $heroImage = $article->cover_image ?: ($contents['bg_articles']->value ?? \App\Support\SafariContent::cld(\App\Support\SafariContent::F['pxStudio'], 1920));
    $published = $article->published_at ? $article->published_at->format('d M Y') : ($article->created_at ? $article->created_at->format('d M Y') : '');
    $fmtDate = fn ($a) => $a->published_at ? $a->published_at->format('d M Y') : '';
@endphp

@section('title', ($article->meta_title ?: $article->title).' - Tanzania Daily Tours & Safari')
@section('meta_title', $article->meta_title ?: $article->title)
@section('meta_description', $article->meta_description ?: \Illuminate\Support\Str::limit(strip_tags($article->excerpt ?: $article->body), 160))
@section('meta_keywords', $article->category.', '.$article->title.', Tanzania safari, travel guide')
@section('meta_image', $heroImage)

@section('structured_data')
@php
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'Article',
        'headline' => $article->title,
        'description' => \Illuminate\Support\Str::limit(strip_tags($article->excerpt ?: $article->body), 160),
        'image' => $heroImage,
        'author' => ['@type' => 'Organization', 'name' => $article->author ?: 'Tanzania Daily Tours & Safari'],
        'publisher' => ['@type' => 'Organization', 'name' => 'Tanzania Daily Tours & Safari'],
        'datePublished' => $article->published_at?->toIso8601String(),
        'dateModified' => $article->updated_at?->toIso8601String(),
        'mainEntityOfPage' => url()->current(),
    ];
@endphp
<script type="application/ld+json">
{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
</script>
@endsection

@section('content')

<!-- ARTICLE HERO -->
<section class="page-hero article-hero">
  <div class="hero-bg" style="background-image:url('{{ $heroImage }}')" role="img" aria-label="{{ $article->title }}"></div>
  <div class="container">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Home</a>
      <span>/</span>
      <a href="{{ route('articles.index') }}">Articles</a>
      <span>/</span>
      <span>{{ \Illuminate\Support\Str::limit($article->title, 40) }}</span>
    </nav>
    @if($article->category)<span class="article-tag">{{ $article->category }}</span>@endif
    <h1>{{ $article->title }}</h1>
    <div class="article-meta article-meta-lg">
      <span><i class="fas fa-user"></i> {{ $article->author ?: 'Safari Team' }}</span>
      @if($published)<span><i class="fas fa-calendar"></i> {{ $published }}</span>@endif
      @if($article->read_time)<span><i class="fas fa-clock"></i> {{ $article->read_time }}</span>@endif
    </div>
  </div>
</section>

<!-- ARTICLE BODY -->
<section class="page-section article-section">
  <div class="container">
    <div class="article-layout">

      <article class="article-main">
        @if($article->excerpt)
          <p class="article-lead">{{ $article->excerpt }}</p>
        @endif

        <div class="article-prose">
          {!! $article->body !!}
        </div>

        <div class="article-foot">
          <a href="{{ route('articles.index') }}" class="article-back"><i class="fas fa-arrow-left"></i> All articles</a>
          <div class="article-share">
            <span>Share</span>
            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" rel="noopener" aria-label="Share on Facebook"><i class="fab fa-facebook-f"></i></a>
            <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($article->title) }}" target="_blank" rel="noopener" aria-label="Share on Twitter"><i class="fab fa-twitter"></i></a>
            <a href="https://wa.me/?text={{ urlencode($article->title.' '.url()->current()) }}" target="_blank" rel="noopener" aria-label="Share on WhatsApp"><i class="fab fa-whatsapp"></i></a>
          </div>
        </div>
      </article>

      <aside class="article-side">
        <div class="article-cta-card">
          <h3>Planning a trip?</h3>
          <p>Let our local experts design a safari around your dates, budget and interests.</p>
          <button class="btn btn-accent" data-custom="true">BUILD MY SAFARI</button>
          <a href="{{ route('contact') }}" class="btn btn-outline-dark">TALK TO AN EXPERT</a>
        </div>
        @if($related->isNotEmpty())
          <div class="article-side-list">
            <p class="article-side-label">More to read</p>
            @foreach($related as $rel)
              <a href="{{ route('articles.detail', $rel->slug) }}" class="article-side-item">
                @if($rel->cover_image)<img src="{{ $rel->cover_image }}" alt="{{ $rel->title }}" loading="lazy" />@endif
                <span>
                  <strong>{{ \Illuminate\Support\Str::limit($rel->title, 54) }}</strong>
                  <em>{{ $fmtDate($rel) }}</em>
                </span>
              </a>
            @endforeach
          </div>
        @endif
      </aside>

    </div>
  </div>
</section>

@if($related->isNotEmpty())
<!-- RELATED ARTICLES -->
<section class="page-section alt related-articles">
  <div class="container">
    <div class="section-head reveal">
      <div class="eyebrow">KEEP READING</div>
      <h2 class="display-lg">MORE ARTICLES</h2>
    </div>
    <div class="articles-grid">
      @foreach($related as $rel)
        <article class="article-card reveal">
          <a href="{{ route('articles.detail', $rel->slug) }}" class="article-thumb">
            @if($rel->cover_image)<img src="{{ $rel->cover_image }}" alt="{{ $rel->title }}" loading="lazy" />@endif
            @if($rel->category)<span class="article-tag">{{ $rel->category }}</span>@endif
          </a>
          <div class="article-body">
            <div class="article-meta"><span><i class="fas fa-calendar"></i> {{ $fmtDate($rel) }}</span></div>
            <h3><a href="{{ route('articles.detail', $rel->slug) }}">{{ $rel->title }}</a></h3>
            <p>{{ \Illuminate\Support\Str::limit(strip_tags($rel->excerpt ?: $rel->body), 120) }}</p>
            <a href="{{ route('articles.detail', $rel->slug) }}" class="article-more">Read more <i class="fas fa-arrow-right"></i></a>
          </div>
        </article>
      @endforeach
    </div>
  </div>
</section>
@endif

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

@endsection
