@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
<div class="view active">
    <div class="view-head">
        <div>
            <h2>Welcome back, Admin 🌍</h2>
            <p class="sub">Here's what's happening across Tanzania Daily Tours & Safari today.</p>
        </div>
        <div class="view-actions" style="gap: 12px;">
            <div class="field" style="margin-bottom: 0;">
                <select id="currencySwitcher" onchange="updateCurrencyDisplay(this.value)" style="min-width: 120px;">
                    @foreach(\App\Helpers\CurrencyHelper::getSupportedCurrencies() as $currency)
                    <option value="{{ $currency }}" {{ $currency === (session('admin_currency', 'USD')) ? 'selected' : '' }}>{{ $currency }}</option>
                    @endforeach
                </select>
            </div>
            <a href="{{ route('admin.bookings') }}" class="btn btn-soft">View bookings</a>
            <a href="{{ route('admin.destinations') }}" class="btn btn-primary">+ Add destination</a>
        </div>
    </div>

    <div class="stat-grid">
        <div class="stat-card" style="--stat-tint: var(--terracotta-100); --stat-fg: var(--terracotta-600);">
            <div class="stat-top">
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="17" rx="2"></rect>
                        <path d="M16 2v4M8 2v4M3 9h18"></path>
                    </svg>
                </div>
                <span class="stat-trend {{ $bookingsTrendDirection }}">{{ $bookingsTrendLabel }}</span>
            </div>
            <div class="stat-value" id="statBookings">{{ $totalBookings }}</div>
            <div class="stat-label">Total bookings</div>
        </div>
        <div class="stat-card" style="--stat-tint: var(--acacia-100); --stat-fg: var(--acacia-600);">
            <div class="stat-top">
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="1" x2="12" y2="23"></line>
                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                    </svg>
                </div>
                <span class="stat-trend up">+8.1%</span>
            </div>
            <div class="stat-value" id="statRevenue" data-revenue-usd="{{ $totalRevenue }}">{!! \App\Helpers\CurrencyHelper::format(\App\Helpers\CurrencyHelper::convert($totalRevenue, 'USD', session('admin_currency', 'USD')), session('admin_currency', 'USD')) !!}</div>
            <div class="stat-label">Revenue (this month)</div>
        </div>
        <div class="stat-card" style="--stat-tint: var(--gold-100); --stat-fg: #8a6418;">
            <div class="stat-top">
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 11 12 4l9 7"></path>
                        <path d="M5 10v10h14V10"></path>
                    </svg>
                </div>
                <span class="stat-trend up">+{{ $activeDestinations > 0 ? $activeDestinations : 0 }}</span>
            </div>
            <div class="stat-value" id="statDestinations">{{ $activeDestinations }}</div>
            <div class="stat-label">Active destinations</div>
        </div>
        <div class="stat-card" style="--stat-tint: var(--danger-100); --stat-fg: var(--danger);">
            <div class="stat-top">
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2Z"></path>
                    </svg>
                </div>
                <span class="stat-trend down">New</span>
            </div>
            <div class="stat-value" id="statMessages">{{ $unreadMessages }}</div>
            <div class="stat-label">Unread messages</div>
        </div>
    </div>

    <div class="panel-grid">
        <div class="panel">
            <div class="panel-head">
                <div>
                    <h3>Bookings — last 7 months</h3>
                    <span class="panel-sub">{{ $bookingsRangeLabel }}</span>
                </div>
                <span class="link trend-{{ $bookingsTrendDirection }}" title="{{ $bookingsCurrentTotal }} bookings vs {{ $bookingsPreviousTotal }} in the prior period">
                    {{ $bookingsTrendLabel }} vs prior period
                </span>
            </div>
            <div class="panel-body">
                @if($bookingsCurrentTotal > 0)
                    <div class="bars" id="bookingsChart" role="img" aria-label="Bookings by month from {{ $bookingsRangeLabel }}">
                        @foreach($bookingsSeries as $index => $month)
                            @php($barHeight = $month['count'] > 0 ? max(6, (int) round(($month['count'] / $bookingsMax) * 100)) : 2)
                            <div class="bar-col {{ $index === count($bookingsSeries) - 1 ? 'is-current' : '' }}" title="{{ $month['full_label'] }}: {{ $month['count'] }} bookings">
                                <div class="bar" style="height: {{ $barHeight }}%;" data-value="{{ $month['count'] }}"></div>
                                <div class="bar-label">{{ $month['label'] }}</div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="chart-empty">No bookings in the last 7 months yet.</div>
                @endif
            </div>
        </div>
        <div class="panel">
            <div class="panel-head">
                <div>
                    <h3>Bookings by category</h3>
                    <span class="panel-sub">{{ $categoryTotal }} total bookings</span>
                </div>
            </div>
            <div class="panel-body">
                <div class="donut-wrap">
                    <svg width="120" height="120" viewBox="0 0 120 120" id="donutChart" role="img" aria-label="Bookings by tour category">
                        <circle cx="60" cy="60" r="50" fill="none" stroke="#E9DCC0" stroke-width="14"/>
                        @foreach($categorySegments as $segment)
                            <circle cx="60" cy="60" r="50" fill="none" stroke="{{ $segment['color'] }}" stroke-width="14"
                                    stroke-dasharray="{{ $segment['dash'] }}" stroke-dashoffset="{{ $segment['offset'] }}"
                                    transform="rotate(-90 60 60)">
                                <title>{{ $segment['label'] }}: {{ $segment['count'] }} ({{ $segment['percent'] }}%)</title>
                            </circle>
                        @endforeach
                        <text x="60" y="56" text-anchor="middle" class="donut-total">{{ $categoryTotal }}</text>
                        <text x="60" y="70" text-anchor="middle" class="donut-caption">Bookings</text>
                    </svg>
                    <div class="legend" id="donutLegend">
                        @forelse($bookingsByCategory as $row)
                            <div class="legend-item {{ $row['count'] === 0 ? 'is-empty' : '' }}">
                                <span class="legend-dot" style="background: {{ $row['color'] }};"></span>
                                {{ $row['label'] }}
                                <b>{{ $row['count'] }} <small>({{ $row['percent'] }}%)</small></b>
                            </div>
                        @empty
                            <div class="legend-item">No bookings yet.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="panel-grid">
        <div class="panel">
            <div class="panel-head">
                <h3>Payments</h3>
                <a href="{{ route('admin.payments') }}" class="link">View all →</a>
            </div>
            <div class="panel-body">
                <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:18px;" class="payment-mini">
                    <div style="background:var(--acacia-100);border-radius:12px;padding:16px;">
                        <div style="font-size:12px;color:var(--acacia-600);font-weight:700;">Collected</div>
                        <div style="font-size:22px;font-weight:800;color:var(--coffee-900);margin-top:4px;">{{ \App\Helpers\CurrencyHelper::format($collectedPayments, $paymentCurrency) }}</div>
                    </div>
                    <div style="background:var(--gold-100);border-radius:12px;padding:16px;">
                        <div style="font-size:12px;color:#8a6418;font-weight:700;">Pending ({!! $pendingPaymentCount !!})</div>
                        <div style="font-size:22px;font-weight:800;color:var(--coffee-900);margin-top:4px;">{{ \App\Helpers\CurrencyHelper::format($pendingPayments, $paymentCurrency) }}</div>
                    </div>
                    <div style="background:var(--sand-100);border-radius:12px;padding:16px;">
                        <div style="font-size:12px;color:var(--ink-soft);font-weight:700;">Fee</div>
                        <div style="font-size:13px;font-weight:600;color:var(--coffee-700);margin-top:8px;line-height:1.5;">PesaPal charges a small %<br>on completed payments</div>
                    </div>
                </div>
                <div class="table-scroll">
                    <table>
                        <thead>
                            <tr>
                                <th>Reference</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($recentPayments->isEmpty())
                            <tr><td colspan="4" style="text-align:center;color:var(--ink-soft);padding:24px;">No payments yet.</td></tr>
                            @else
                            @foreach($recentPayments as $p)
                            <tr>
                                <td class="cell-title"><a href="{{ route('admin.payments.show', $p->id) }}">{{ $p->merchant_reference }}</a></td>
                                <td>{{ $p->customer_email }}</td>
                                <td>{{ \App\Helpers\CurrencyHelper::format($p->amount, $p->currency) }}</td>
                                <td>{!! \App\Models\Payment::statusTag($p->status) !!}</td>
                            </tr>
                            @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="panel">
            <div class="panel-head">
                <h3>Recent bookings</h3>
                <a href="{{ route('admin.bookings') }}" class="link">View all →</a>
            </div>
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>Guest</th>
                            <th>Tour</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="recentBookingsBody">
                        @if($recentBookings->isEmpty())
                        <tr><td colspan="4" style="text-align:center;color:var(--ink-soft);padding:30px;">Nothing here yet.</td></tr>
                        @else
                        @foreach($recentBookings as $booking)
                        <tr>
                            <td class="cell-title">{{ $booking->name ?? $booking->email }}</td>
                            <td>{{ $booking->tour_name }}</td>
                            <td>{{ \Carbon\Carbon::parse($booking->travel_date)->format('M d, Y') }}</td>
                            <td>{!! \App\Http\Controllers\AdminController::statusTag($booking->status) !!}</td>
                        </tr>
                        @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
        <div class="panel">
            <div class="panel-head">
                <h3>Recent activity</h3>
            </div>
            <div class="panel-body">
                <div class="activity-list" id="activityList">
                    <div class="activity-row">
                        <div class="activity-ico">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="17" rx="2"></rect>
                                <path d="M16 2v4M8 2v4M3 9h18"></path>
                            </svg>
                        </div>
                        <div>
                            <div class="activity-text"><b>{{ $totalBookings > 0 ? 'Guest' : 'System' }}</b> booked a tour</div>
                            <div class="activity-time">2 hours ago</div>
                        </div>
                    </div>
                    @if($pendingReviews > 0)
                    <div class="activity-row">
                        <div class="activity-ico">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polygon points="12 2.5 15.1 9 22 10 17 15 18.2 22 12 18.6 5.8 22 7 15 2 10 8.9 9"></polygon>
                            </svg>
                        </div>
                        <div>
                            <div class="activity-text">New review submitted for a tour</div>
                            <div class="activity-time">5 hours ago</div>
                        </div>
                    </div>
                    @endif
                    @if($unreadMessages > 0)
                    <div class="activity-row">
                        <div class="activity-ico">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2Z"></path>
                            </svg>
                        </div>
                        <div>
                            <div class="activity-text"><b>Traveler</b> sent a message</div>
                            <div class="activity-time">Today, 9:24 AM</div>
                        </div>
                    </div>
                    @endif
                    <div class="activity-row">
                        <div class="activity-ico">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 11 12 4l9 7"></path>
                                <path d="M5 10v10h14V10"></path>
                            </svg>
                        </div>
                        <div>
                            <div class="activity-text">Destination updated</div>
                            <div class="activity-time">Yesterday</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const exchangeRates = @json(\App\Helpers\CurrencyHelper::$exchangeRates);
const currencySymbols = @json(\App\Helpers\CurrencyHelper::$currencySymbols);

function updateCurrencyDisplay(currency) {
    // Save to session via AJAX
    fetch("/live/currency-switch", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ currency: currency })
    });

    // Update revenue
    const statRevenue = document.getElementById("statRevenue");
    const revenueUSD = parseFloat(statRevenue.dataset.revenueUsd);
    const converted = revenueUSD * exchangeRates[currency];
    statRevenue.textContent = formatCurrency(converted, currency);
}

function formatCurrency(amount, currency) {
    const symbol = currencySymbols[currency] || '$';
    return symbol + amount.toLocaleString('en-US', { maximumFractionDigits: 0 });
}
</script>
@endsection
