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

    @push('styles')
    <style>
        .analytics-toolbar{display:flex;flex-wrap:wrap;gap:12px;align-items:end;background:var(--white);border:1px solid var(--line);border-radius:var(--radius-md);padding:16px 18px;margin-bottom:20px;box-shadow:var(--shadow-sm);}
        .analytics-toolbar .af{display:flex;flex-direction:column;gap:6px;min-width:140px;}
        .analytics-toolbar label{font-size:11px;font-weight:700;color:var(--ink-soft);text-transform:uppercase;letter-spacing:.05em;}
        .analytics-toolbar select,.analytics-toolbar input[type="date"]{border:1.5px solid var(--line);border-radius:10px;padding:9px 12px;font-size:13px;background:#fff;color:var(--ink);}
        .analytics-toolbar .af-actions{margin-left:auto;display:flex;gap:8px;align-items:end;}
        .analytics-toolbar .btn-sm{border:1.5px solid var(--line);background:#fff;border-radius:10px;padding:9px 14px;font-size:12.5px;font-weight:700;color:var(--coffee-700);cursor:pointer;}
        .analytics-toolbar .btn-sm.primary{background:var(--terracotta-600);border-color:var(--terracotta-600);color:#fff;}
        .analytics-toolbar .btn-sm:hover{filter:brightness(.97);}
        .kpi-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:22px;}
        .kpi-card{background:var(--white);border:1px solid var(--line);border-radius:var(--radius-md);padding:16px;box-shadow:var(--shadow-sm);position:relative;overflow:hidden;}
        .kpi-card .kpi-label{font-size:11.5px;font-weight:700;color:var(--ink-soft);text-transform:uppercase;letter-spacing:.04em;margin-bottom:8px;}
        .kpi-card .kpi-value{font-size:28px;font-weight:800;color:var(--coffee-900);line-height:1.1;}
        .kpi-card .kpi-meta{display:flex;gap:8px;align-items:center;margin-top:8px;font-size:12px;color:var(--ink-soft);flex-wrap:wrap;}
        .kpi-delta{font-weight:700;padding:2px 8px;border-radius:999px;font-size:11px;}
        .kpi-delta.up{background:var(--acacia-100);color:var(--acacia-600);}
        .kpi-delta.down{background:var(--danger-100);color:var(--danger);}
        .kpi-delta.flat{background:var(--sand-100);color:var(--ink-soft);}
        .analytics-grid{display:grid;grid-template-columns:1.7fr 1fr;gap:18px;margin-bottom:18px;}
        .analytics-grid.equal{grid-template-columns:1fr 1fr;}
        .chart-box{position:relative;height:320px;}
        .chart-box.sm{height:280px;}
        .chart-loading,.chart-empty-state{display:flex;align-items:center;justify-content:center;height:100%;color:var(--ink-soft);font-size:13px;border:1px dashed var(--line);border-radius:12px;background:var(--sand-50);}
        .insight-list{display:flex;flex-direction:column;gap:10px;}
        .insight-item{padding:12px 14px;border-radius:10px;background:var(--sand-50);border:1px solid var(--line);font-size:13px;color:var(--coffee-700);line-height:1.5;}
        .detail-table-wrap{overflow:auto;}
        .detail-table{width:100%;border-collapse:collapse;font-size:13px;}
        .detail-table th,.detail-table td{padding:11px 10px;border-bottom:1px solid var(--line);text-align:left;white-space:nowrap;}
        .detail-table th{font-size:11px;text-transform:uppercase;letter-spacing:.05em;color:var(--ink-soft);cursor:pointer;user-select:none;}
        .detail-table th:hover{color:var(--coffee-900);}
        .detail-table td.num{text-align:right;font-variant-numeric:tabular-nums;}
        .delta-up{color:var(--success);font-weight:700;}
        .delta-down{color:var(--danger);font-weight:700;}
        .delta-flat{color:var(--ink-soft);font-weight:700;}
        .analytics-period{font-size:12px;color:var(--ink-soft);font-weight:600;}
        @media (max-width:1200px){.kpi-grid{grid-template-columns:repeat(3,1fr);} .analytics-grid{grid-template-columns:1fr;}}
        @media (max-width:700px){.kpi-grid{grid-template-columns:repeat(2,1fr);} .analytics-toolbar .af{min-width:100%;} .analytics-toolbar .af-actions{margin-left:0;width:100%;} .analytics-toolbar .af-actions .btn-sm{flex:1;}}
        @media (max-width:480px){.kpi-grid{grid-template-columns:1fr;}}
    </style>
    @endpush

    <div class="panel" style="margin-bottom:20px;">
        <div class="panel-head">
            <div>
                <h3>Dashboard Analytics</h3>
                <span class="panel-sub" id="analyticsPeriodLabel">Loading analytics…</span>
            </div>
            <div style="display:flex;gap:8px;align-items:center;">
                <span class="analytics-period" id="analyticsCompareLabel"></span>
                <button type="button" class="btn btn-soft" id="analyticsRefreshBtn">Refresh</button>
            </div>
        </div>
        <div class="panel-body">
            <div class="analytics-toolbar" id="analyticsToolbar">
                <div class="af">
                    <label for="presetFilter">Period</label>
                    <select id="presetFilter">
                        <option value="today">Today</option>
                        <option value="yesterday">Yesterday</option>
                        <option value="7d">Last 7 days</option>
                        <option value="30d" selected>Last 30 days</option>
                        <option value="90d">Last 90 days</option>
                        <option value="this_month">This month</option>
                        <option value="last_month">Last month</option>
                        <option value="this_year">This year</option>
                        <option value="custom">Custom range</option>
                    </select>
                </div>
                <div class="af" id="dateFromWrap" style="display:none;">
                    <label for="dateFromFilter">From</label>
                    <input type="date" id="dateFromFilter">
                </div>
                <div class="af" id="dateToWrap" style="display:none;">
                    <label for="dateToFilter">To</label>
                    <input type="date" id="dateToFilter">
                </div>
                <div class="af">
                    <label for="categoryFilter">Category</label>
                    <select id="categoryFilter">
                        <option value="all">All categories</option>
                        @foreach(\App\Support\SafariContent::categories() as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                        <option value="other">Uncategorized</option>
                    </select>
                </div>
                <div class="af">
                    <label for="statusFilter">Booking status</label>
                    <select id="statusFilter">
                        <option value="all">All statuses</option>
                        <option value="Pending">Pending</option>
                        <option value="Confirmed">Confirmed</option>
                        <option value="Completed">Completed</option>
                        <option value="Cancelled">Cancelled</option>
                    </select>
                </div>
                <div class="af-actions">
                    <button type="button" class="btn-sm" id="analyticsResetBtn">Reset</button>
                    <button type="button" class="btn-sm primary" id="analyticsApplyBtn">Apply</button>
                </div>
            </div>

            <div class="kpi-grid" id="kpiGrid">
                @foreach(['Bookings','Revenue (USD)','Confirmed/Completed','Pending','Cancelled','Completion rate'] as $k)
                <div class="kpi-card"><div class="kpi-label">{{ $k }}</div><div class="kpi-value">—</div><div class="kpi-meta"><span class="kpi-delta flat">Loading</span></div></div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="analytics-grid">
        <div class="panel">
            <div class="panel-head">
                <div>
                    <h3>Booking & Revenue Trend</h3>
                    <span class="panel-sub" id="trendSub">Selected period</span>
                </div>
                <div style="display:flex;gap:8px;">
                    <select id="trendChartType" style="border:1.5px solid var(--line);border-radius:8px;padding:6px 10px;font-size:12px;">
                        <option value="line">Line</option>
                        <option value="bar">Bar</option>
                    </select>
                </div>
            </div>
            <div class="panel-body"><div class="chart-box"><canvas id="trendChart"></canvas></div></div>
        </div>
        <div class="panel">
            <div class="panel-head"><div><h3>Booking Status</h3><span class="panel-sub">Distribution in selected period</span></div></div>
            <div class="panel-body"><div class="chart-box"><canvas id="statusChart"></canvas></div></div>
        </div>
    </div>

    <div class="analytics-grid equal">
        <div class="panel">
            <div class="panel-head"><div><h3>Bookings by Category</h3><span class="panel-sub">Real booking categories</span></div></div>
            <div class="panel-body"><div class="chart-box sm"><canvas id="categoryChart"></canvas></div></div>
        </div>
        <div class="panel">
            <div class="panel-head"><div><h3>Payment Status</h3><span class="panel-sub">Payments created in selected period</span></div></div>
            <div class="panel-body"><div class="chart-box sm"><canvas id="paymentChart"></canvas></div></div>
        </div>
    </div>

    <div class="analytics-grid equal">
        <div class="panel">
            <div class="panel-head"><div><h3>Category Performance</h3><span class="panel-sub">Bookings by category vs previous period</span></div></div>
            <div class="panel-body"><div class="chart-box sm"><canvas id="compareChart"></canvas></div></div>
        </div>
        <div class="panel">
            <div class="panel-head"><div><h3>Insights</h3><span class="panel-sub">Calculated from current filters</span></div></div>
            <div class="panel-body"><div class="insight-list" id="insightsList"><div class="insight-item">Loading insights…</div></div></div>
        </div>
    </div>

    <div class="panel" style="margin-bottom:24px;">
        <div class="panel-head">
            <div><h3>Detailed Category Analytics</h3><span class="panel-sub">Current period with previous-period growth</span></div>
        </div>
        <div class="panel-body">
            <div class="detail-table-wrap">
                <table class="detail-table" id="detailTable">
                    <thead><tr>
                        <th data-sort="category">Category</th>
                        <th data-sort="total" class="num">Total</th>
                        <th data-sort="completed" class="num">Confirmed/Completed</th>
                        <th data-sort="pending" class="num">Pending</th>
                        <th data-sort="cancelled" class="num">Cancelled</th>
                        <th data-sort="share" class="num">Share %</th>
                        <th data-sort="growth" class="num">Growth %</th>
                    </tr></thead>
                    <tbody id="detailTableBody"><tr><td colspan="7" style="text-align:center;color:var(--ink-soft);padding:20px;">Loading…</td></tr></tbody>
                </table>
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
const analyticsEndpoint = @json(route('admin.dashboard.analytics'));
let charts = {};
let detailRows = [];
let detailSort = { key: 'total', dir: 'desc' };

function formatCurrency(amount, currency) {
    const symbol = currencySymbols[currency] || '$';
    return symbol + Number(amount || 0).toLocaleString('en-US', { maximumFractionDigits: 0 });
}

function updateCurrencyDisplay(currency) {
    fetch("/live/currency-switch", {
        method: "POST",
        headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content },
        body: JSON.stringify({ currency: currency })
    }).catch(() => {});
    const statRevenue = document.getElementById("statRevenue");
    if (statRevenue && statRevenue.dataset.revenueUsd) {
        const converted = parseFloat(statRevenue.dataset.revenueUsd) * (exchangeRates[currency] || 1);
        statRevenue.textContent = formatCurrency(converted, currency);
    }
}

function fmtValue(v, format) {
    if (format === 'currency') return '$' + Number(v || 0).toLocaleString('en-US', { maximumFractionDigits: 0 });
    if (format === 'percent') return Number(v || 0).toLocaleString('en-US', { maximumFractionDigits: 1 }) + '%';
    return Number(v || 0).toLocaleString('en-US');
}

function deltaClass(change, invert) {
    if (change === 0) return 'flat';
    const positive = change > 0;
    const good = invert ? !positive : positive;
    return good ? 'up' : 'down';
}

function renderKpis(kpis) {
    const grid = document.getElementById('kpiGrid');
    grid.innerHTML = kpis.map(k => {
        const cls = deltaClass(k.change, !!k.invert);
        const arrow = k.change > 0 ? '▲' : (k.change < 0 ? '▼' : '■');
        const sign = k.change > 0 ? '+' : '';
        return `<div class="kpi-card">
            <div class="kpi-label">${k.label}</div>
            <div class="kpi-value">${fmtValue(k.value, k.format)}</div>
            <div class="kpi-meta">
                <span class="kpi-delta ${cls}">${arrow} ${sign}${k.change}%</span>
                <span>vs prev: ${fmtValue(k.previous, k.format)}</span>
            </div>
        </div>`;
    }).join('');
}

function destroyChart(id) { if (charts[id]) { charts[id].destroy(); delete charts[id]; } }

function emptyChart(canvasId, msg) {
    destroyChart(canvasId);
    const canvas = document.getElementById(canvasId);
    const box = canvas.parentElement;
    canvas.style.display = 'none';
    let el = box.querySelector('.chart-empty-state');
    if (!el) { el = document.createElement('div'); el.className = 'chart-empty-state'; box.appendChild(el); }
    el.textContent = msg || 'No data for the selected filters.';
    el.style.display = 'flex';
}

function showCanvas(canvasId) {
    const canvas = document.getElementById(canvasId);
    canvas.style.display = 'block';
    const el = canvas.parentElement.querySelector('.chart-empty-state');
    if (el) el.style.display = 'none';
}

function renderTrend(data) {
    const id = 'trendChart';
    const hasData = data.bookings.some(v => v > 0) || data.revenue.some(v => v > 0);
    if (!hasData) { emptyChart(id, 'No booking trend data for this period.'); return; }
    showCanvas(id); destroyChart(id);
    const type = document.getElementById('trendChartType').value || 'line';
    charts[id] = new Chart(document.getElementById(id), {
        data: {
            labels: data.labels,
            datasets: [
                { type: type, label: 'Bookings', data: data.bookings, borderColor: '#C2592B', backgroundColor: 'rgba(194,89,43,.15)', tension: .35, fill: type === 'line', yAxisID: 'y' },
                { type: 'line', label: 'Revenue (USD)', data: data.revenue, borderColor: '#5E6E3F', backgroundColor: 'rgba(94,110,63,.08)', tension: .35, fill: false, yAxisID: 'y1' }
            ]
        },
        options: {
            responsive: true, maintainAspectRatio: false, interaction: { mode: 'index', intersect: false },
            plugins: { legend: { position: 'bottom' } },
            scales: {
                y: { beginAtZero: true, title: { display: true, text: 'Bookings' } },
                y1: { beginAtZero: true, position: 'right', grid: { drawOnChartArea: false }, title: { display: true, text: 'Revenue USD' } }
            }
        }
    });
}

function renderDoughnut(id, labels, values, colors, emptyMsg) {
    const total = values.reduce((a,b)=>a+b,0);
    if (!total) { emptyChart(id, emptyMsg); return; }
    showCanvas(id); destroyChart(id);
    charts[id] = new Chart(document.getElementById(id), {
        type: 'doughnut',
        data: { labels, datasets: [{ data: values, backgroundColor: colors, borderWidth: 2, borderColor: '#fff' }] },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
    });
}

function renderCategory(data) {
    renderDoughnut('categoryChart', data.labels, data.values, data.colors, 'No category data for this period.');
}

function renderStatus(dist) {
    renderDoughnut('statusChart', ['Pending','Confirmed','Completed','Cancelled'], [dist.Pending,dist.Confirmed,dist.Completed,dist.Cancelled], ['#D4A24C','#5E6E3F','#3F6B3F','#B33A3A'], 'No booking status data for this period.');
}

function renderPayments(dist) {
    renderDoughnut('paymentChart', ['Completed','Pending/Processing','Failed','Cancelled/Expired/Refunded'], [dist.completed,dist.pending,dist.failed,dist.cancelled], ['#5E6E3F','#D4A24C','#B33A3A','#9A8A77'], 'No payment data for this period.');
}

function renderCompare(rows) {
    const id = 'compareChart';
    const labels = rows.map(r => r.category);
    const values = rows.map(r => r.total);
    const growth = rows.map(r => r.growth);
    if (!values.some(v=>v>0) && !growth.some(v=>v!==0)) { emptyChart(id, 'No category comparison data for this period.'); return; }
    showCanvas(id); destroyChart(id);
    charts[id] = new Chart(document.getElementById(id), {
        type: 'bar',
        data: { labels, datasets: [
            { label: 'Bookings', data: values, backgroundColor: 'rgba(194,89,43,.75)', yAxisID: 'y' },
            { type:'line', label:'Growth %', data:growth, borderColor:'#2A1B10', backgroundColor:'#2A1B10', tension:.3, yAxisID:'y1' }
        ]},
        options: { responsive:true, maintainAspectRatio:false, interaction:{mode:'index',intersect:false},
            plugins:{legend:{position:'bottom'}},
            scales:{ y:{beginAtZero:true, title:{display:true,text:'Bookings'}}, y1:{position:'right', grid:{drawOnChartArea:false}, title:{display:true,text:'Growth %'}} }
        }
    });
}

function renderInsights(items) {
    const el = document.getElementById('insightsList');
    if (!items || !items.length) { el.innerHTML = '<div class="insight-item">No insights available for the selected filters.</div>'; return; }
    el.innerHTML = items.map(i => `<div class="insight-item">${i}</div>`).join('');
}

function renderDetailTable(rows) {
    detailRows = rows || [];
    const sorted = [...detailRows].sort((a,b) => {
        const k = detailSort.key;
        const av = a[k], bv = b[k];
        const cmp = typeof av === 'string' ? av.localeCompare(bv) : (av - bv);
        return detailSort.dir === 'asc' ? cmp : -cmp;
    });
    const body = document.getElementById('detailTableBody');
    if (!sorted.length) { body.innerHTML = '<tr><td colspan="7" style="text-align:center;color:var(--ink-soft);padding:20px;">No data.</td></tr>'; return; }
    body.innerHTML = sorted.map(r => {
        const gCls = r.growth > 0 ? 'delta-up' : (r.growth < 0 ? 'delta-down' : 'delta-flat');
        const gSign = r.growth > 0 ? '+' : '';
        return `<tr>
            <td>${r.category}</td>
            <td class="num">${r.total}</td>
            <td class="num">${r.completed}</td>
            <td class="num">${r.pending}</td>
            <td class="num">${r.cancelled}</td>
            <td class="num">${r.share}%</td>
            <td class="num ${gCls}">${gSign}${r.growth}%</td>
        </tr>`;
    }).join('');
}

async function loadAnalytics() {
    const preset = document.getElementById('presetFilter').value;
    const category = document.getElementById('categoryFilter').value;
    const status = document.getElementById('statusFilter').value;
    const params = new URLSearchParams({ preset, category, status });
    if (preset === 'custom') {
        params.set('date_from', document.getElementById('dateFromFilter').value || '');
        params.set('date_to', document.getElementById('dateToFilter').value || '');
    }
    document.getElementById('analyticsPeriodLabel').textContent = 'Loading analytics…';
    try {
        const res = await fetch(analyticsEndpoint + '?' + params.toString(), { headers: { 'Accept': 'application/json' } });
        if (!res.ok) throw new Error('Failed to load analytics');
        const data = await res.json();
        document.getElementById('analyticsPeriodLabel').textContent = data.filters.label;
        document.getElementById('analyticsCompareLabel').textContent = 'vs ' + data.filters.previous_label;
        document.getElementById('trendSub').textContent = data.filters.label;
        renderKpis(data.kpis);
        renderTrend(data.trend);
        renderStatus(data.statusDistribution);
        renderCategory(data.categoryDistribution);
        renderPayments(data.paymentStatusDistribution);
        renderCompare(data.detailRows);
        renderInsights(data.insights);
        renderDetailTable(data.detailRows);
    } catch (e) {
        document.getElementById('analyticsPeriodLabel').textContent = 'Could not load analytics';
        renderInsights(['Error loading analytics data. Please try refreshing.']);
    }
}

function syncCustomDates() {
    const custom = document.getElementById('presetFilter').value === 'custom';
    document.getElementById('dateFromWrap').style.display = custom ? 'flex' : 'none';
    document.getElementById('dateToWrap').style.display = custom ? 'flex' : 'none';
}

document.getElementById('presetFilter').addEventListener('change', syncCustomDates);
document.getElementById('analyticsApplyBtn').addEventListener('click', loadAnalytics);
document.getElementById('analyticsRefreshBtn').addEventListener('click', loadAnalytics);
document.getElementById('trendChartType').addEventListener('change', loadAnalytics);
document.getElementById('analyticsResetBtn').addEventListener('click', () => {
    document.getElementById('presetFilter').value = '30d';
    document.getElementById('categoryFilter').value = 'all';
    document.getElementById('statusFilter').value = 'all';
    document.getElementById('dateFromFilter').value = '';
    document.getElementById('dateToFilter').value = '';
    syncCustomDates();
    loadAnalytics();
});
document.querySelectorAll('#detailTable th[data-sort]').forEach(th => {
    th.addEventListener('click', () => {
        const key = th.dataset.sort;
        detailSort.dir = (detailSort.key === key && detailSort.dir === 'desc') ? 'asc' : 'desc';
        detailSort.key = key;
        renderDetailTable(detailRows);
    });
});

syncCustomDates();
loadAnalytics();
</script>
@endsection
