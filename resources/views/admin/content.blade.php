@extends('admin.layout')

@section('title', 'Site Content')

@php
    $sections = [
        'pages' => ['Pages & Sections', 'fa-file-lines'],
        'hero' => ['Hero Slides', 'fa-images'],
        'backgrounds' => ['Page Backgrounds', 'fa-image'],
        'terms' => ['Terms & Policies', 'fa-scale-balanced'],
        'cancellation' => ['Cancellation Policy', 'fa-ban'],
        'travel_guide' => ['Travel Guide', 'fa-compass'],
        'articles' => ['Articles', 'fa-newspaper'],
    ];
    $renderField = function ($content) {
        $key = $content->key;
        echo '<div class="field">';
        echo '<label>'.e($content->label ?? ucwords(str_replace('_', ' ', $key))).'</label>';
        if ($content->type === 'textarea') {
            echo '<textarea name="content['.$key.']" rows="3">'.e(old('content.'.$key, $content->value)).'</textarea>';
        } elseif ($content->type === 'html') {
            echo '<textarea name="content['.$key.']" rows="6" class="mono">'.e(old('content.'.$key, $content->value)).'</textarea>';
        } elseif ($content->type === 'image') {
            echo '<div class="image-field">';
            if ($content->value) {
                echo '<img src="'.e($content->value).'" alt="" style="width:120px;height:70px;object-fit:cover;border-radius:8px;border:1px solid var(--line);margin-bottom:8px;display:block;" />';
            }
            echo '<input type="text" name="content['.$key.']" value="'.e(old('content.'.$key, $content->value)).'" placeholder="Image URL" />';
            echo '</div>';
        } elseif ($content->type === 'email') {
            echo '<input type="email" name="content['.$key.']" value="'.e(old('content.'.$key, $content->value)).'" />';
        } elseif ($content->type === 'select') {
            echo '<select name="content['.$key.']">';
            if ($key === 'default_currency') {
                foreach (['USD ($)', 'TZS (TSh)', 'EUR (€)'] as $opt) {
                    echo '<option '.($content->value === $opt ? 'selected' : '').'>'.$opt.'</option>';
                }
            } elseif ($key === 'timezone') {
                foreach (['Africa/Dar es Salaam (EAT)', 'UTC'] as $opt) {
                    echo '<option '.($content->value === $opt ? 'selected' : '').'>'.$opt.'</option>';
                }
            }
            echo '</select>';
        } else {
            echo '<input type="text" name="content['.$key.']" value="'.e(old('content.'.$key, $content->value)).'" />';
        }
        echo '</div>';
    };
@endphp

@section('content')
<div class="view active">
    <div class="view-head">
        <div>
            <h2>Site Content</h2>
            <p class="sub">Manage hero slides, page backgrounds, policies, the travel guide and articles.</p>
        </div>
    </div>

    <div class="settings-grid">
        <nav class="settings-nav" aria-label="Content sections">
            @foreach($sections as $key => $meta)
                <button type="button" class="content-nav {{ $section === $key ? 'active' : '' }}" data-section="{{ $key }}">
                    <i class="fas {{ $meta[1] }}"></i> {{ $meta[0] }}
                </button>
            @endforeach
        </nav>

        <div class="settings-panel">

            {{-- ═══════════════ PAGES ═══════════════ --}}
            <div class="settings-pane" id="pane-pages" style="display:none;">
                <h3>Pages &amp; Sections</h3>
                <p class="field-hint" style="margin-bottom:16px;">Copy shown across the public pages and reusable sections.</p>
                <form action="{{ route('admin.content.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    @foreach($contentGroups as $group => $label)
                        @php $items = $contents->where('group', $group); @endphp
                        @if($items->isNotEmpty())
                            <div class="settings-section"><h4>{{ $label }}</h4></div>
                            <div class="form-row">
                                @foreach($items as $content)
                                    <div>{!! $renderField($content) !!}</div>
                                @endforeach
                            </div>
                        @endif
                    @endforeach
                    <div style="margin-top:22px;">
                        <button type="submit" class="btn btn-primary">Save pages</button>
                    </div>
                </form>
            </div>

            {{-- ═══════════════ HERO SLIDES ═══════════════ --}}
            <div class="settings-pane" id="pane-hero" style="display:none;">
                <h3>Hero Slides</h3>
                <p class="field-hint" style="margin-bottom:16px;">
                    {{ $heroSlides->where('status', 'published')->count() }} published ·
                    {{ $heroSlides->where('status', 'draft')->count() }} unpublished.
                    Only published slides appear in the homepage carousel.
                </p>

                @forelse($heroSlides as $slide)
                    <details class="hero-slide-card" {{ $loop->first ? '' : '' }}>
                        <summary>
                            <span class="hero-slide-thumb">
                                @if($slide->video)
                                    <i class="fas fa-video"></i>
                                @elseif($slide->image)
                                    <img src="{{ $slide->image }}" alt="" />
                                @else
                                    <i class="fas fa-image"></i>
                                @endif
                            </span>
                            <span class="hero-slide-meta">
                                <strong>{{ $slide->title ? \Illuminate\Support\Str::limit(strip_tags($slide->title), 60) : 'Untitled slide' }}</strong>
                                <span>{{ $slide->subtitle ?: '—' }} · {{ $slide->duration }}ms</span>
                            </span>
                            <span class="tag {{ $slide->status === 'published' ? 'tag-green' : 'tag-grey' }}">{{ ucfirst($slide->status) }}</span>
                            @if($slide->priority)<span class="tag tag-gold">Priority</span>@endif
                            <span class="hero-slide-caret"><i class="fas fa-chevron-down"></i></span>
                        </summary>
                        <div class="hero-slide-body">
                            <form action="{{ route('admin.content.hero.update', $slide->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="form-row">
                                    <div class="field">
                                        <label>Title (HTML allowed)</label>
                                        <input type="text" name="title" value="{{ $slide->title }}" />
                                    </div>
                                    <div class="field">
                                        <label>Sub title</label>
                                        <input type="text" name="subtitle" value="{{ $slide->subtitle }}" />
                                    </div>
                                </div>
                                <div class="field">
                                    <label>Copy</label>
                                    <textarea name="copy" rows="3">{{ $slide->copy }}</textarea>
                                </div>
                                <div class="form-row">
                                    <div class="field">
                                        <label>Image URL</label>
                                        <input type="text" name="image" value="{{ $slide->image }}" placeholder="https://res.cloudinary.com/..." />
                                    </div>
                                    <div class="field">
                                        <label>Video (Cloudinary id or URL)</label>
                                        <input type="text" name="video" value="{{ $slide->video }}" placeholder="v1234/clip.mp4" />
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="field">
                                        <label>Alt text</label>
                                        <input type="text" name="alt" value="{{ $slide->alt }}" />
                                    </div>
                                    <div class="field">
                                        <label>Duration (ms)</label>
                                        <input type="number" name="duration" value="{{ $slide->duration }}" min="1000" max="120000" step="500" />
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="field">
                                        <label>Status</label>
                                        <select name="status">
                                            <option value="published" {{ $slide->status === 'published' ? 'selected' : '' }}>Published</option>
                                            <option value="draft" {{ $slide->status === 'draft' ? 'selected' : '' }}>Unpublished</option>
                                        </select>
                                    </div>
                                    <div class="field">
                                        <label>Sort order</label>
                                        <input type="number" name="sort_order" value="{{ $slide->sort_order }}" min="0" />
                                    </div>
                                </div>
                                <label class="hero-slide-check">
                                    <input type="checkbox" name="priority" value="1" {{ $slide->priority ? 'checked' : '' }} /> High priority (preload)
                                </label>
                                <div class="hero-slide-actions">
                                    <button type="submit" class="btn btn-primary btn-sm">Save slide</button>
                                </div>
                            </form>
                            <div class="hero-slide-actions">
                                <form action="{{ route('admin.content.hero.toggle', $slide->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-soft btn-sm">
                                        {{ $slide->status === 'published' ? 'Unpublish' : 'Publish' }}
                                    </button>
                                </form>
                                <form action="{{ route('admin.content.hero.destroy', $slide->id) }}" method="POST" onsubmit="return confirm('Delete this hero slide?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </div>
                        </div>
                    </details>
                @empty
                    <p class="field-hint">No custom slides yet. Add one below or run the seeder to import the default slides.</p>
                @endforelse

                <details class="hero-slide-card hero-slide-add" {{ $heroSlides->isEmpty() ? 'open' : '' }}>
                    <summary>
                        <span class="hero-slide-thumb"><i class="fas fa-plus"></i></span>
                        <span class="hero-slide-meta"><strong>Add new slide</strong><span>Create a new carousel slide</span></span>
                    </summary>
                    <div class="hero-slide-body">
                        <form action="{{ route('admin.content.hero.store') }}" method="POST">
                            @csrf
                            <div class="form-row">
                                <div class="field">
                                    <label>Title (HTML allowed)</label>
                                    <input type="text" name="title" placeholder="WITNESS<br><em>THE WILD.</em>" />
                                </div>
                                <div class="field">
                                    <label>Sub title</label>
                                    <input type="text" name="subtitle" placeholder="SERENGETI PLAINS" />
                                </div>
                            </div>
                            <div class="field">
                                <label>Copy</label>
                                <textarea name="copy" rows="3" placeholder="Short supporting line..."></textarea>
                            </div>
                            <div class="form-row">
                                <div class="field">
                                    <label>Image URL</label>
                                    <input type="text" name="image" placeholder="https://res.cloudinary.com/..." />
                                </div>
                                <div class="field">
                                    <label>Video (optional)</label>
                                    <input type="text" name="video" placeholder="v1234/clip.mp4" />
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="field">
                                    <label>Alt text</label>
                                    <input type="text" name="alt" />
                                </div>
                                <div class="field">
                                    <label>Duration (ms)</label>
                                    <input type="number" name="duration" value="10000" min="1000" max="120000" step="500" />
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="field">
                                    <label>Status</label>
                                    <select name="status">
                                        <option value="published">Published</option>
                                        <option value="draft">Unpublished</option>
                                    </select>
                                </div>
                                <div class="field"></div>
                            </div>
                            <label class="hero-slide-check">
                                <input type="checkbox" name="priority" value="1" /> High priority (preload)
                            </label>
                            <div class="hero-slide-actions">
                                <button type="submit" class="btn btn-primary btn-sm">Add slide</button>
                            </div>
                        </form>
                    </div>
                </details>
            </div>

            {{-- ═══════════════ PAGE BACKGROUNDS ═══════════════ --}}
            <div class="settings-pane" id="pane-backgrounds" style="display:none;">
                <h3>Page Backgrounds</h3>
                <p class="field-hint" style="margin-bottom:16px;">The full-width image shown at the top of each public page.</p>
                <form action="{{ route('admin.content.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-row">
                        @foreach($contents->where('group', 'backgrounds') as $content)
                            <div>{!! $renderField($content) !!}</div>
                        @endforeach
                    </div>
                    <div style="margin-top:22px;">
                        <button type="submit" class="btn btn-primary">Save backgrounds</button>
                    </div>
                </form>
            </div>

            {{-- ═══════════════ TERMS & POLICIES ═══════════════ --}}
            <div class="settings-pane" id="pane-terms" style="display:none;">
                <h3>Terms &amp; Policies</h3>
                <p class="field-hint" style="margin-bottom:16px;">Edit the Terms &amp; Conditions and the cancellation &amp; refund policy. HTML is allowed.</p>
                <form action="{{ route('admin.content.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    @foreach($contents->where('group', 'terms') as $content)
                        @if($content->type === 'html')
                            <div class="settings-section"><h4>{{ $content->label }}</h4></div>
                        @endif
                        <div>{!! $renderField($content) !!}</div>
                    @endforeach
                    <div style="margin-top:22px;">
                        <button type="submit" class="btn btn-primary">Save policies</button>
                    </div>
                </form>
            </div>

            {{-- ═══════════════ CANCELLATION POLICY ═══════════════ --}}
            <div class="settings-pane" id="pane-cancellation" style="display:none;">
                <h3>Cancellation Policy</h3>
                <p class="field-hint" style="margin-bottom:16px;">Edit the cancellation &amp; refund policy shown on the Cancellation Policy page. HTML is allowed.</p>
                <form action="{{ route('admin.content.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    @foreach($contents->where('group', 'cancellation') as $content)
                        @if($content->type === 'html')
                            <div class="settings-section"><h4>{{ $content->label }}</h4></div>
                        @endif
                        <div>{!! $renderField($content) !!}</div>
                    @endforeach
                    <div style="margin-top:22px;">
                        <button type="submit" class="btn btn-primary">Save cancellation policy</button>
                    </div>
                </form>
            </div>

            {{-- ═══════════════ TRAVEL GUIDE ═══════════════ --}}
            <div class="settings-pane" id="pane-travel_guide" style="display:none;">
                <h3>Travel Guide</h3>
                <p class="field-hint" style="margin-bottom:16px;">Heading and intro copy for the Travel Guide page.</p>
                <form action="{{ route('admin.content.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    @foreach($contents->where('group', 'travel_guide') as $content)
                        <div>{!! $renderField($content) !!}</div>
                    @endforeach
                    <div style="margin-top:22px;">
                        <button type="submit" class="btn btn-primary">Save travel guide</button>
                    </div>
                </form>
            </div>

            {{-- ═══════════════ ARTICLES ═══════════════ --}}
            <div class="settings-pane" id="pane-articles" style="display:none;">
                <h3>Articles</h3>
                <p class="field-hint" style="margin-bottom:16px;">
                    {{ $articles->where('status', 'published')->count() }} published ·
                    {{ $articles->where('status', 'draft')->count() }} draft. Articles appear under the site's Articles section.
                </p>

                <div class="settings-section"><h4>Articles page copy</h4></div>
                <form action="{{ route('admin.content.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    @foreach($contents->where('group', 'articles') as $content)
                        <div>{!! $renderField($content) !!}</div>
                    @endforeach
                    <div style="margin-bottom:8px;">
                        <button type="submit" class="btn btn-soft btn-sm">Save articles page copy</button>
                    </div>
                </form>

                @forelse($articles as $article)
                    <details class="hero-slide-card">
                        <summary>
                            <span class="hero-slide-thumb">
                                @if($article->cover_image)
                                    <img src="{{ $article->cover_image }}" alt="" />
                                @else
                                    <i class="fas fa-newspaper"></i>
                                @endif
                            </span>
                            <span class="hero-slide-meta">
                                <strong>{{ \Illuminate\Support\Str::limit($article->title, 60) }}</strong>
                                <span>{{ $article->category ?: 'Uncategorised' }} · {{ $article->author ?: 'Staff' }}</span>
                            </span>
                            <span class="tag {{ $article->status === 'published' ? 'tag-green' : 'tag-grey' }}">{{ ucfirst($article->status) }}</span>
                            @if($article->featured)<span class="tag tag-gold">Featured</span>@endif
                            <span class="hero-slide-caret"><i class="fas fa-chevron-down"></i></span>
                        </summary>
                        <div class="hero-slide-body">
                            <form action="{{ route('admin.content.articles.update', $article->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="form-row">
                                    <div class="field">
                                        <label>Title</label>
                                        <input type="text" name="title" value="{{ $article->title }}" required />
                                    </div>
                                    <div class="field">
                                        <label>Category</label>
                                        <input type="text" name="category" value="{{ $article->category }}" />
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="field">
                                        <label>Cover image URL</label>
                                        <input type="text" name="cover_image" value="{{ $article->cover_image }}" />
                                    </div>
                                    <div class="field">
                                        <label>Author</label>
                                        <input type="text" name="author" value="{{ $article->author }}" />
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="field">
                                        <label>Read time</label>
                                        <input type="text" name="read_time" value="{{ $article->read_time }}" placeholder="5 min read" />
                                    </div>
                                    <div class="field">
                                        <label>Published at</label>
                                        <input type="date" name="published_at" value="{{ optional($article->published_at)->format('Y-m-d') }}" />
                                    </div>
                                </div>
                                <div class="field">
                                    <label>Excerpt</label>
                                    <textarea name="excerpt" rows="2">{{ $article->excerpt }}</textarea>
                                </div>
                                <div class="field">
                                    <label>Body (HTML)</label>
                                    <textarea name="body" rows="10" class="mono">{{ $article->body }}</textarea>
                                </div>
                                <details style="margin-bottom:14px;">
                                    <summary style="cursor:pointer;font-size:12.5px;font-weight:700;color:var(--coffee-700);">SEO fields</summary>
                                    <div style="padding-top:12px;">
                                        <div class="field">
                                            <label>Meta title</label>
                                            <input type="text" name="meta_title" value="{{ $article->meta_title }}" />
                                        </div>
                                        <div class="field">
                                            <label>Meta description</label>
                                            <textarea name="meta_description" rows="2">{{ $article->meta_description }}</textarea>
                                        </div>
                                    </div>
                                </details>
                                <div class="form-row">
                                    <div class="field">
                                        <label>Status</label>
                                        <select name="status">
                                            <option value="published" {{ $article->status === 'published' ? 'selected' : '' }}>Published</option>
                                            <option value="draft" {{ $article->status === 'draft' ? 'selected' : '' }}>Draft</option>
                                        </select>
                                    </div>
                                    <div class="field">
                                        <label>&nbsp;</label>
                                        <label class="hero-slide-check"><input type="checkbox" name="featured" value="1" {{ $article->featured ? 'checked' : '' }} /> Featured article</label>
                                    </div>
                                </div>
                                <div class="hero-slide-actions">
                                    <button type="submit" class="btn btn-primary btn-sm">Save article</button>
                                </div>
                            </form>
                            <div class="hero-slide-actions">
                                <form action="{{ route('admin.content.articles.toggle', $article->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-soft btn-sm">{{ $article->status === 'published' ? 'Unpublish' : 'Publish' }}</button>
                                </form>
                                <a href="{{ route('articles.detail', $article->slug) }}" target="_blank" rel="noopener" class="btn btn-soft btn-sm">Preview</a>
                                <form action="{{ route('admin.content.articles.destroy', $article->id) }}" method="POST" onsubmit="return confirm('Delete this article?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </div>
                        </div>
                    </details>
                @empty
                    <p class="field-hint">No articles yet. Create your first one below.</p>
                @endforelse

                <details class="hero-slide-card hero-slide-add" {{ $articles->isEmpty() ? 'open' : '' }}>
                    <summary>
                        <span class="hero-slide-thumb"><i class="fas fa-plus"></i></span>
                        <span class="hero-slide-meta"><strong>New article</strong><span>Publish a story or travel guide</span></span>
                    </summary>
                    <div class="hero-slide-body">
                        <form action="{{ route('admin.content.articles.store') }}" method="POST">
                            @csrf
                            <div class="form-row">
                                <div class="field">
                                    <label>Title</label>
                                    <input type="text" name="title" required />
                                </div>
                                <div class="field">
                                    <label>Category</label>
                                    <input type="text" name="category" placeholder="Planning, Wildlife, Tips..." />
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="field">
                                    <label>Cover image URL</label>
                                    <input type="text" name="cover_image" placeholder="https://res.cloudinary.com/..." />
                                </div>
                                <div class="field">
                                    <label>Author</label>
                                    <input type="text" name="author" />
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="field">
                                    <label>Read time</label>
                                    <input type="text" name="read_time" placeholder="5 min read" />
                                </div>
                                <div class="field">
                                    <label>Published at</label>
                                    <input type="date" name="published_at" value="{{ now()->format('Y-m-d') }}" />
                                </div>
                            </div>
                            <div class="field">
                                <label>Excerpt</label>
                                <textarea name="excerpt" rows="2"></textarea>
                            </div>
                            <div class="field">
                                <label>Body (HTML)</label>
                                <textarea name="body" rows="10" class="mono" placeholder="<p>Write your story here...</p>"></textarea>
                            </div>
                            <div class="form-row">
                                <div class="field">
                                    <label>Status</label>
                                    <select name="status">
                                        <option value="published">Published</option>
                                        <option value="draft">Draft</option>
                                    </select>
                                </div>
                                <div class="field">
                                    <label>&nbsp;</label>
                                    <label class="hero-slide-check"><input type="checkbox" name="featured" value="1" /> Featured article</label>
                                </div>
                            </div>
                            <div class="hero-slide-actions">
                                <button type="submit" class="btn btn-primary btn-sm">Create article</button>
                            </div>
                        </form>
                    </div>
                </details>
            </div>

        </div>
    </div>
</div>

<style>
    .hero-slide-card{border:1px solid var(--line);border-radius:12px;margin-bottom:12px;background:var(--white);overflow:hidden;}
    .hero-slide-card>summary{display:flex;align-items:center;gap:12px;padding:12px 14px;cursor:pointer;list-style:none;}
    .hero-slide-card>summary::-webkit-details-marker{display:none;}
    .hero-slide-thumb{width:56px;height:40px;border-radius:8px;background:var(--sand-100);display:flex;align-items:center;justify-content:center;overflow:hidden;flex:none;color:var(--coffee-700);}
    .hero-slide-thumb img{width:100%;height:100%;object-fit:cover;}
    .hero-slide-meta{display:flex;flex-direction:column;flex:1;min-width:0;}
    .hero-slide-meta strong{font-size:13.5px;color:var(--coffee-900);overflow:hidden;text-overflow:ellipsis;white-space:nowrap;}
    .hero-slide-meta span{font-size:11.5px;color:var(--ink-soft);}
    .hero-slide-caret{margin-left:4px;color:var(--ink-soft);transition:transform .2s;}
    .hero-slide-card[open] .hero-slide-caret{transform:rotate(180deg);}
    .hero-slide-body{padding:4px 16px 16px;border-top:1px solid var(--line);}
    .hero-slide-check{display:flex;align-items:center;gap:8px;font-size:12.5px;font-weight:600;color:var(--coffee-700);margin-bottom:14px;}
    .hero-slide-actions{display:flex;gap:8px;flex-wrap:wrap;margin-top:10px;}
    .hero-slide-add{border-style:dashed;}
    .content-nav i{width:17px;text-align:center;}
</style>

<script>
    const CONTENT_SECTIONS = ['pages', 'hero', 'backgrounds', 'terms', 'cancellation', 'travel_guide', 'articles'];
    function setContentSection(section) {
        document.querySelectorAll('.settings-pane').forEach(p => p.style.display = 'none');
        document.querySelectorAll('.content-nav').forEach(b => b.classList.toggle('active', b.dataset.section === section));
        const el = document.getElementById('pane-' + section);
        if (el) el.style.display = 'block';
    }
    document.querySelectorAll('.content-nav').forEach(btn => {
        btn.addEventListener('click', () => {
            setContentSection(btn.dataset.section);
            const url = new URL(location.href);
            url.searchParams.set('section', btn.dataset.section);
            history.replaceState(null, '', url);
        });
    });
    (function () {
        const s = new URLSearchParams(location.search).get('section');
        setContentSection(CONTENT_SECTIONS.includes(s) ? s : 'pages');
    })();
</script>

@if(session('success'))
<script>
    toast('{{ session('success') }}', 'success');
</script>
@endif
@endsection
