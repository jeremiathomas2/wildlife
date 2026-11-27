@extends('admin.layout')

@section('title', 'Reviews')

@section('content')
<div class="view active">
    <div class="view-head">
        <div>
            <h2>Traveler Reviews</h2>
            <p class="sub">Approve, feature, edit or remove reviews submitted by guests.</p>
        </div>
        <div class="view-actions">
            <button type="button" class="btn btn-primary" onclick="openReviewModal()">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:16px;height:16px;">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                Add Review
            </button>
        </div>
    </div>

    <div class="stat-grid" style="grid-template-columns:repeat(4,1fr);margin-bottom:18px;">
        <div class="stat-card" style="--stat-tint: var(--sand-100); --stat-fg: var(--coffee-700);">
            <div class="stat-value">{{ $totalReviews }}</div>
            <div class="stat-label">Total reviews</div>
        </div>
        <div class="stat-card" style="--stat-tint: var(--acacia-100); --stat-fg: var(--success);">
            <div class="stat-value">{{ $publishedReviews }}</div>
            <div class="stat-label">Published</div>
        </div>
        <div class="stat-card" style="--stat-tint: var(--gold-100); --stat-fg: #8a6418;">
            <div class="stat-value">{{ $pendingReviews }}</div>
            <div class="stat-label">Awaiting approval</div>
        </div>
        <div class="stat-card" style="--stat-tint: var(--terracotta-100); --stat-fg: var(--terracotta-600);">
            <div class="stat-value">{{ $averageRating }} <span style="font-size:16px;">★</span></div>
            <div class="stat-label">Average rating</div>
        </div>
    </div>

    <div class="table-card">
        <div class="table-toolbar">
            <div class="chip-filters" style="margin:0;">
                <a class="chip {{ $activeStatus === '' ? 'active' : '' }}" href="{{ route('admin.reviews', array_filter(['q' => $search, 'rating' => $activeRating, 'sort' => $sort])) }}">
                    All <span class="chip-count">{{ $statusCounts['all'] }}</span>
                </a>
                @foreach($statuses as $status)
                    <a class="chip {{ $activeStatus === $status ? 'active' : '' }}" href="{{ route('admin.reviews', array_filter(['status' => $status, 'q' => $search, 'rating' => $activeRating, 'sort' => $sort])) }}">
                        {{ $status }} <span class="chip-count">{{ $statusCounts[$status] }}</span>
                    </a>
                @endforeach
            </div>

            <div class="view-actions" style="gap:8px;">
                <form method="GET" action="{{ route('admin.reviews') }}">
                    @if($activeStatus)<input type="hidden" name="status" value="{{ $activeStatus }}">@endif
                    @if($search)<input type="hidden" name="q" value="{{ $search }}">@endif
                    @if($sort !== 'latest')<input type="hidden" name="sort" value="{{ $sort }}">@endif
                    <select name="rating" onchange="this.form.submit()" class="sort-select" style="padding:9px 12px;border:1px solid var(--line);border-radius:8px;background:var(--white);color:var(--coffee-700);">
                        <option value="">All ratings</option>
                        @for($i = 5; $i >= 1; $i--)
                            <option value="{{ $i }}" {{ (string) $activeRating === (string) $i ? 'selected' : '' }}>{{ $i }} stars</option>
                        @endfor
                    </select>
                </form>
                <form method="GET" action="{{ route('admin.reviews') }}">
                    @if($activeStatus)<input type="hidden" name="status" value="{{ $activeStatus }}">@endif
                    @if($search)<input type="hidden" name="q" value="{{ $search }}">@endif
                    @if($activeRating)<input type="hidden" name="rating" value="{{ $activeRating }}">@endif
                    <select name="sort" onchange="this.form.submit()" class="sort-select" style="padding:9px 12px;border:1px solid var(--line);border-radius:8px;background:var(--white);color:var(--coffee-700);">
                        <option value="latest" {{ $sort === 'latest' ? 'selected' : '' }}>Newest first</option>
                        <option value="highest" {{ $sort === 'highest' ? 'selected' : '' }}>Highest rating</option>
                        <option value="lowest" {{ $sort === 'lowest' ? 'selected' : '' }}>Lowest rating</option>
                        <option value="name" {{ $sort === 'name' ? 'selected' : '' }}>Guest name</option>
                    </select>
                </form>
                <form class="table-search" method="GET" action="{{ route('admin.reviews') }}">
                    @if($activeStatus)<input type="hidden" name="status" value="{{ $activeStatus }}">@endif
                    @if($activeRating)<input type="hidden" name="rating" value="{{ $activeRating }}">@endif
                    @if($sort !== 'latest')<input type="hidden" name="sort" value="{{ $sort }}">@endif
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    <input type="text" name="q" value="{{ $search }}" placeholder="Search guest, tour or review…">
                </form>
            </div>
        </div>

        <div class="table-scroll" style="padding:18px 20px;">
            @if($reviews->isEmpty())
                <div style="text-align:center;padding:40px;color:var(--ink-soft);">
                    No reviews match these filters.
                    <div style="margin-top:14px;">
                        <button type="button" class="btn btn-soft" onclick="openReviewModal()">Add the first review</button>
                    </div>
                </div>
            @else
                @foreach($reviews as $review)
                    <div class="review-card">
                        <div class="review-avatar">{{ strtoupper(substr($review->name, 0, 1)) }}</div>
                        <div style="flex:1;min-width:0;">
                            <div class="review-top">
                                <div>
                                    <div class="review-name">{{ $review->name }}</div>
                                    <div class="review-tour">
                                        {{ $review->tour }}
                                        @if($review->created_at) · {{ $review->created_at->format('M d, Y') }}@endif
                                    </div>
                                </div>
                                <div style="display:flex;align-items:center;gap:12px;">
                                    <div class="stars" style="font-size:16px;white-space:nowrap;">
                                        @for($i = 0; $i < 5; $i++)
                                            <span style="color: {{ $i < $review->rating ? '#D4A24C' : '#d1d5db' }};">★</span>
                                        @endfor
                                    </div>
                                    {!! \App\Http\Controllers\AdminController::statusTag($review->status) !!}
                                </div>
                            </div>
                            <p class="review-text">{{ $review->text }}</p>
                            <div class="review-actions">
                                @if($review->status !== 'Published')
                                    <form action="{{ route('admin.reviews.status', [$review->id, 'Published']) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn btn-soft btn-sm">Approve</button>
                                    </form>
                                @endif
                                @if($review->status !== 'Rejected')
                                    <form action="{{ route('admin.reviews.status', [$review->id, 'Rejected']) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn btn-ghost btn-sm">Reject</button>
                                    </form>
                                @endif
                                <button type="button" class="btn btn-ghost btn-sm" data-review="{{ json_encode($review, JSON_UNESCAPED_UNICODE) }}" onclick="openReviewModal(JSON.parse(this.dataset.review))">Edit</button>
                                <form action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST" onsubmit="return confirmFormSubmit(event, 'Delete this review?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>

        @if($reviews->hasPages())
            <div class="table-pagination">
                {{ $reviews->links('vendor.pagination.admin') }}
            </div>
        @endif
    </div>
</div>

<div class="modal-backdrop" id="reviewModal">
    <div class="modal">
        <div class="modal-head">
            <h3 id="reviewModalTitle">Add Review</h3>
            <button type="button" class="modal-close" onclick="closeModal('reviewModal')" aria-label="Close">&times;</button>
        </div>
        <form id="reviewForm" method="POST" action="{{ route('admin.reviews.store') }}">
            @csrf
            <div id="reviewMethod"></div>
            <div class="modal-body">
                <div class="field">
                    <label for="reviewName">Guest name</label>
                    <input type="text" id="reviewName" name="name" maxlength="120" required placeholder="e.g. Sarah Mwangi">
                </div>
                <div class="field">
                    <label for="reviewTour">Tour / experience</label>
                    <input type="text" id="reviewTour" name="tour" maxlength="160" required placeholder="e.g. Ngorongoro Crater Safari">
                </div>
                <div class="field" style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                    <div>
                        <label for="reviewRating">Rating</label>
                        <select id="reviewRating" name="rating" required>
                            @for($i = 1; $i <= 5; $i++)
                                <option value="{{ $i }}">{{ $i }} star{{ $i > 1 ? 's' : '' }}</option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label for="reviewStatus">Status</label>
                        <select id="reviewStatus" name="status" required>
                            @foreach($statuses as $status)
                                <option value="{{ $status }}" {{ $status === 'Pending' ? 'selected' : '' }}>{{ $status }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="field">
                    <label for="reviewText">Review text</label>
                    <textarea id="reviewText" name="text" rows="5" maxlength="2000" required placeholder="Share what the guest said about their experience…"></textarea>
                </div>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn btn-ghost" onclick="closeModal('reviewModal')">Cancel</button>
                <button type="submit" class="btn btn-primary" id="reviewSubmitLabel">Add review</button>
            </div>
        </form>
    </div>
</div>

<script>
    const reviewStoreUrl = '{{ route('admin.reviews.store') }}';
    const reviewBaseUrl = '{{ route('admin.reviews') }}';

    function openReviewModal(review) {
        const form = document.getElementById('reviewForm');
        form.reset();
        form.action = review ? reviewBaseUrl + '/' + review.id : reviewStoreUrl;
        if (!review) {
            document.getElementById('reviewRating').value = '5';
            document.getElementById('reviewStatus').value = 'Pending';
        }
        document.getElementById('reviewMethod').innerHTML = review
            ? '<input type="hidden" name="_method" value="PUT">'
            : '';
        document.getElementById('reviewModalTitle').textContent = review ? 'Edit Review' : 'Add Review';
        document.getElementById('reviewSubmitLabel').textContent = review ? 'Save changes' : 'Add review';

        if (review) {
            document.getElementById('reviewName').value = review.name || '';
            document.getElementById('reviewTour').value = review.tour || '';
            document.getElementById('reviewRating').value = String(review.rating || 5);
            document.getElementById('reviewStatus').value = review.status || 'Pending';
            document.getElementById('reviewText').value = review.text || '';
        }

        openModal('reviewModal');
    }
</script>

@if(session('success'))
<script>toast('{{ session('success') }}', 'success');</script>
@endif
@if(session('error'))
<script>toast('{{ session('error') }}', 'error');</script>
@endif
@endsection
