<?php

namespace App\Http\Controllers;

use App\Helpers\CurrencyHelper;
use App\Models\AdminLoginLog;
use App\Models\AdminUser;
use App\Models\Article;
use App\Models\Booking;
use App\Models\Destination;
use App\Models\HeroSlide;
use App\Models\Gallery;
use App\Models\Message;
use App\Models\Payment;
use App\Models\Review;
use App\Models\SiteContent;
use App\Services\AdminAudit;
use App\Services\MailSettings;
use App\Services\PaymentSettings;
use App\Services\PesaPalService;
use App\Support\SafariContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;

class AdminController extends Controller
{
    private const REVIEW_STATUSES = ['Pending', 'Published', 'Rejected'];

    private const CATEGORY_COLORS = [
        'day-trip' => '#C2592B',
        'safari' => '#D4A24C',
        'kilimanjaro' => '#3F6B3F',
        'cultural' => '#6E4F9E',
        'beach' => '#2E7D8F',
        'custom' => '#B5521A',
        'other' => '#9A8A77',
    ];

    private function normalizeBookingCategory($category): string
    {
        $key = is_string($category) ? mb_strtolower(trim($category)) : '';

        return match ($key) {
            'day-trip', 'day trip', 'day trips' => 'day-trip',
            'safari', 'safaris', 'multi-day safari', 'multi-day', 'multi day' => 'safari',
            'kilimanjaro', 'kilimanjaro trip', 'kilimanjaro trips' => 'kilimanjaro',
            'cultural', 'cultural tour', 'cultural tours' => 'cultural',
            'beach', 'beach experience', 'beach experiences', 'zanzibar' => 'beach',
            'custom', 'custom safari', 'custom safaris' => 'custom',
            default => 'other',
        };
    }

    public function login()
    {
        if (session()->has('admin_logged_in') && session()->has('admin_user_id')) {
            return redirect()->route('admin.dashboard');
        }
        // Clear old session data to prevent redirect loops
        session()->forget('admin_logged_in');
        session()->forget('admin_user_id');

        return view('admin.login');
    }

    public function loginSubmit(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $admin = AdminUser::where('email', $credentials['email'])->first();

        $loggedIn = $admin && $admin->checkPassword($credentials['password']) && $admin->is_active;

        AdminLoginLog::create([
            'admin_user_id' => $admin?->id,
            'email' => $credentials['email'],
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 500),
            'success' => $loggedIn,
        ]);

        if ($loggedIn) {
            $admin->update(['last_login_at' => now()]);
            session([
                'admin_logged_in' => true,
                'admin_user_id' => $admin->id,
                'admin_role' => $admin->role,
                'admin_last_activity' => time(),
            ]);

            if ($admin->must_change_password) {
                return redirect()->route('admin.change-password')
                    ->with('success', 'Welcome! For security, set a new password to continue.');
            }

            return redirect()->route('admin.dashboard');
        }

        return back()->with('error', 'Invalid credentials!');
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['admin_logged_in', 'admin_user_id', 'admin_role']);

        return redirect()->route('admin.login');
    }

    public function currencySwitch(Request $request)
    {
        $validated = $request->validate([
            'currency' => 'required|in:USD,EUR,GBP,JPY,CAD,AUD,INR,TZS,KES,UGX,ZAR',
        ]);
        session(['admin_currency' => $validated['currency']]);

        return response()->json(['success' => true, 'currency' => $validated['currency']]);
    }

    public function setEditingDestination(Request $request)
    {
        session(['admin_editing_destination' => true]);
        return response()->json(['success' => true]);
    }

    public function clearEditingDestination(Request $request)
    {
        session()->forget('admin_editing_destination');
        return response()->json(['success' => true]);
    }

    public function dashboard()
    {
        $totalBookings = Booking::count();

        // Bookings trend: current 7 months vs the previous 7 months.
        $currentMonth = now()->startOfMonth();
        $currentStart = $currentMonth->copy()->subMonths(6);
        $currentEnd = $currentMonth->copy()->endOfMonth();
        $previousStart = $currentStart->copy()->subMonths(7);
        $previousEnd = $currentStart->copy()->subMonth()->endOfMonth();

        $countsByMonth = [];
        foreach (Booking::whereBetween('created_at', [$currentStart, $currentEnd])->get(['created_at']) as $booking) {
            $key = $booking->created_at->format('Y-m');
            $countsByMonth[$key] = ($countsByMonth[$key] ?? 0) + 1;
        }

        $bookingsSeries = collect(range(0, 6))->map(function ($offset) use ($currentMonth, $countsByMonth) {
            $month = $currentMonth->copy()->subMonths(6 - $offset);
            $key = $month->format('Y-m');

            return [
                'key' => $key,
                'label' => $month->format('M'),
                'full_label' => $month->format('F Y'),
                'count' => $countsByMonth[$key] ?? 0,
            ];
        })->all();

        $currentPeriodBookings = array_sum(array_column($bookingsSeries, 'count'));
        $previousPeriodBookings = Booking::whereBetween('created_at', [$previousStart, $previousEnd])->count();
        $bookingsMax = max(1, max(array_column($bookingsSeries, 'count')));

        if ($previousPeriodBookings > 0) {
            $bookingsTrend = round((($currentPeriodBookings - $previousPeriodBookings) / $previousPeriodBookings) * 100, 1);
        } else {
            $bookingsTrend = $currentPeriodBookings > 0 ? 100.0 : 0.0;
        }

        $bookingsTrendDirection = $bookingsTrend > 0 ? 'up' : ($bookingsTrend < 0 ? 'down' : 'flat');
        $trendNumber = rtrim(rtrim(number_format($bookingsTrend, 1, '.', ''), '0'), '.');
        $bookingsTrendLabel = ($bookingsTrend > 0 ? '+' : '') . $trendNumber . '%';
        $bookingsRangeLabel = $currentStart->format('M Y') . ' – ' . $currentEnd->format('M Y');
        $thisMonthBookings = Booking::whereBetween('created_at', [$currentMonth, $currentEnd])->count();

        // Calculate total revenue in USD by converting each booking's amount to USD
        $totalRevenue = 0;
        foreach (Booking::all() as $booking) {
            $amount = $booking->amount ?? $booking->total_price ?? 0;
            $currency = $booking->currency ?? 'USD';
            $totalRevenue += CurrencyHelper::convert($amount, $currency, 'USD');
        }

        $recentBookings = Booking::latest()->take(5)->get();
        $activeDestinations = Destination::where('status', 'Published')->count();
        $unreadMessages = Message::where('read', false)->count();
        $pendingReviews = Review::where('status', 'Pending')->count();

        $collectedPayments = Payment::where('status', Payment::STATUS_COMPLETED)->sum('amount');
        $pendingPayments = Payment::whereIn('status', [Payment::STATUS_PENDING, Payment::STATUS_PROCESSING])->sum('amount');
        $pendingPaymentCount = Payment::whereIn('status', [Payment::STATUS_PENDING, Payment::STATUS_PROCESSING])->count();
        $recentPayments = Payment::with('booking')->latest()->take(5)->get();

        // Category analytics: normalize legacy category values and include every booking.
        $categoryLabels = SafariContent::categories();
        $categoryLabels['other'] = 'Uncategorized';
        $categoryCounts = array_fill_keys(array_keys($categoryLabels), 0);

        foreach (Booking::with('destination:id,category')->get(['id', 'destination_id']) as $booking) {
            $rawCategory = $booking->destination?->category ?? '';
            $categoryCounts[$this->normalizeBookingCategory($rawCategory)]++;
        }

        $categoryTotal = array_sum($categoryCounts);
        $bookingsByCategory = [];
        foreach ($categoryLabels as $key => $label) {
            $bookingsByCategory[] = [
                'key' => $key,
                'label' => $label,
                'count' => $categoryCounts[$key],
                'percent' => round(($categoryCounts[$key] / max(1, $categoryTotal)) * 100, 1),
                'color' => self::CATEGORY_COLORS[$key] ?? '#9A8A77',
            ];
        }

        $circumference = 2 * pi() * 50;
        $donutOffset = 0.0;
        $categorySegments = [];
        foreach ($bookingsByCategory as $row) {
            if ($row['count'] === 0) {
                continue;
            }

            $length = ($row['count'] / max(1, $categoryTotal)) * $circumference;
            $categorySegments[] = [
                'label' => $row['label'],
                'count' => $row['count'],
                'percent' => $row['percent'],
                'color' => $row['color'],
                'dash' => round($length, 2) . ' ' . round($circumference, 2),
                'offset' => round(-$donutOffset, 2),
            ];
            $donutOffset += $length;
        }

        return view('admin.dashboard', [
            'totalBookings' => $totalBookings,
            'thisMonthBookings' => $thisMonthBookings,
            'bookingsSeries' => $bookingsSeries,
            'bookingsTrend' => $bookingsTrend,
            'bookingsTrendDirection' => $bookingsTrendDirection,
            'bookingsTrendLabel' => $bookingsTrendLabel,
            'bookingsCurrentTotal' => $currentPeriodBookings,
            'bookingsPreviousTotal' => $previousPeriodBookings,
            'bookingsMax' => $bookingsMax,
            'bookingsRangeLabel' => $bookingsRangeLabel,
            'totalRevenue' => $totalRevenue,
            'recentBookings' => $recentBookings,
            'activeDestinations' => $activeDestinations,
            'unreadMessages' => $unreadMessages,
            'pendingReviews' => $pendingReviews,
            'bookingsByCategory' => $bookingsByCategory,
            'categorySegments' => $categorySegments,
            'categoryTotal' => $categoryTotal,
            'collectedPayments' => $collectedPayments,
            'pendingPayments' => $pendingPayments,
            'pendingPaymentCount' => $pendingPaymentCount,
            'recentPayments' => $recentPayments,
            'paymentCurrency' => PaymentSettings::currency(),
            'destCount' => Destination::count(),
            'reviewCount' => $pendingReviews,
            'bookingCount' => Booking::where('status', 'Pending')->count(),
            'msgCount' => $unreadMessages,
        ]);
    }

    public function dashboardAnalytics(Request $request)
    {
        $preset = (string) $request->input('preset', '30d');
        $allowedPresets = ['today', 'yesterday', '7d', '30d', '90d', 'this_month', 'last_month', 'this_year', 'custom'];
        if (!in_array($preset, $allowedPresets, true)) {
            $preset = '30d';
        }

        $now = now();
        $dateFrom = null;
        $dateTo = null;
        $label = '';

        switch ($preset) {
            case 'today':
                $dateFrom = $now->copy()->startOfDay();
                $dateTo = $now->copy()->endOfDay();
                $label = 'Today';
                break;
            case 'yesterday':
                $dateFrom = $now->copy()->subDay()->startOfDay();
                $dateTo = $now->copy()->subDay()->endOfDay();
                $label = 'Yesterday';
                break;
            case '7d':
                $dateFrom = $now->copy()->subDays(6)->startOfDay();
                $dateTo = $now->copy()->endOfDay();
                $label = 'Last 7 days';
                break;
            case '30d':
                $dateFrom = $now->copy()->subDays(29)->startOfDay();
                $dateTo = $now->copy()->endOfDay();
                $label = 'Last 30 days';
                break;
            case '90d':
                $dateFrom = $now->copy()->subDays(89)->startOfDay();
                $dateTo = $now->copy()->endOfDay();
                $label = 'Last 90 days';
                break;
            case 'this_month':
                $dateFrom = $now->copy()->startOfMonth();
                $dateTo = $now->copy()->endOfMonth();
                $label = 'This month';
                break;
            case 'last_month':
                $dateFrom = $now->copy()->subMonthNoOverflow()->startOfMonth();
                $dateTo = $now->copy()->subMonthNoOverflow()->endOfMonth();
                $label = 'Last month';
                break;
            case 'this_year':
                $dateFrom = $now->copy()->startOfYear();
                $dateTo = $now->copy()->endOfYear();
                $label = 'This year';
                break;
            case 'custom':
                try {
                    $dateFrom = $request->filled('date_from') ? \Carbon\Carbon::parse($request->input('date_from'))->startOfDay() : $now->copy()->subDays(29)->startOfDay();
                    $dateTo = $request->filled('date_to') ? \Carbon\Carbon::parse($request->input('date_to'))->endOfDay() : $now->copy()->endOfDay();
                } catch (\Throwable $e) {
                    $dateFrom = $now->copy()->subDays(29)->startOfDay();
                    $dateTo = $now->copy()->endOfDay();
                }
                if ($dateFrom->gt($dateTo)) {
                    [$dateFrom, $dateTo] = [$dateTo->copy()->startOfDay(), $dateFrom->copy()->endOfDay()];
                }
                $label = $dateFrom->format('M j, Y') . ' – ' . $dateTo->format('M j, Y');
                break;
        }

        $days = max(1, $dateFrom->diffInDays($dateTo) + 1);
        $prevTo = $dateFrom->copy()->subSecond();
        $prevFrom = $prevTo->copy()->subDays($days - 1)->startOfDay();
        $prevLabel = $prevFrom->format('M j, Y') . ' – ' . $prevTo->format('M j, Y');

        $categoryFilter = (string) $request->input('category', 'all');
        $statusFilter = (string) $request->input('status', 'all');
        $allowedStatuses = ['all', 'Pending', 'Confirmed', 'Completed', 'Cancelled'];
        if (!in_array($statusFilter, $allowedStatuses, true)) {
            $statusFilter = 'all';
        }

        $bookingsQuery = Booking::with('destination:id,category')->whereBetween('created_at', [$dateFrom, $dateTo]);
        $prevBookingsQuery = Booking::with('destination:id,category')->whereBetween('created_at', [$prevFrom, $prevTo]);

        if ($statusFilter !== 'all') {
            $bookingsQuery->where('status', $statusFilter);
            $prevBookingsQuery->where('status', $statusFilter);
        }

        $bookings = $bookingsQuery->get();
        $prevBookings = $prevBookingsQuery->get();

        if ($categoryFilter !== 'all') {
            $bookings = $bookings->filter(fn($b) => $this->normalizeBookingCategory($b->destination?->category ?? '') === $categoryFilter)->values();
            $prevBookings = $prevBookings->filter(fn($b) => $this->normalizeBookingCategory($b->destination?->category ?? '') === $categoryFilter)->values();
        }

        $sumRevenueUsd = function ($collection) {
            $sum = 0;
            foreach ($collection as $booking) {
                $amount = $booking->amount ?? $booking->total_price ?? 0;
                $currency = $booking->currency ?? 'USD';
                $sum += CurrencyHelper::convert($amount, $currency, 'USD');
            }
            return round($sum, 2);
        };

        $currentRevenue = $sumRevenueUsd($bookings);
        $prevRevenue = $sumRevenueUsd($prevBookings);
        $currentCount = $bookings->count();
        $prevCount = $prevBookings->count();
        $currentCompleted = $bookings->where('status', 'Completed')->count() + $bookings->where('status', 'Confirmed')->count();
        $prevCompleted = $prevBookings->where('status', 'Completed')->count() + $prevBookings->where('status', 'Confirmed')->count();
        $currentPending = $bookings->where('status', 'Pending')->count();
        $prevPending = $prevBookings->where('status', 'Pending')->count();
        $currentCancelled = $bookings->where('status', 'Cancelled')->count();
        $prevCancelled = $prevBookings->where('status', 'Cancelled')->count();

        $pct = function ($current, $previous) {
            if ($previous == 0) {
                return $current > 0 ? 100.0 : 0.0;
            }
            return round((($current - $previous) / abs($previous)) * 100, 1);
        };

        $activeDestinations = Destination::where('status', 'Published')->count();
        $unreadMessages = Message::where('read', false)->count();
        $kpis = [
            ['key' => 'bookings', 'label' => 'Bookings', 'value' => $currentCount, 'previous' => $prevCount, 'change' => $pct($currentCount, $prevCount), 'format' => 'number'],
            ['key' => 'revenue', 'label' => 'Revenue (USD)', 'value' => $currentRevenue, 'previous' => $prevRevenue, 'change' => $pct($currentRevenue, $prevRevenue), 'format' => 'currency'],
            ['key' => 'completed', 'label' => 'Confirmed/Completed', 'value' => $currentCompleted, 'previous' => $prevCompleted, 'change' => $pct($currentCompleted, $prevCompleted), 'format' => 'number'],
            ['key' => 'pending', 'label' => 'Pending', 'value' => $currentPending, 'previous' => $prevPending, 'change' => $pct($currentPending, $prevPending), 'format' => 'number'],
            ['key' => 'cancelled', 'label' => 'Cancelled', 'value' => $currentCancelled, 'previous' => $prevCancelled, 'change' => $pct($currentCancelled, $prevCancelled), 'format' => 'number', 'invert' => true],
            ['key' => 'conversion', 'label' => 'Completion rate', 'value' => $currentCount > 0 ? round(($currentCompleted / $currentCount) * 100, 1) : 0, 'previous' => $prevCount > 0 ? round(($prevCompleted / $prevCount) * 100, 1) : 0, 'change' => $pct($currentCount > 0 ? ($currentCompleted / $currentCount) * 100 : 0, $prevCount > 0 ? ($prevCompleted / $prevCount) * 100 : 0), 'format' => 'percent'],
            ['key' => 'destinations', 'label' => 'Active destinations', 'value' => $activeDestinations, 'previous' => $activeDestinations, 'change' => 0.0, 'format' => 'number'],
            ['key' => 'messages', 'label' => 'Unread messages', 'value' => $unreadMessages, 'previous' => $unreadMessages, 'change' => 0.0, 'format' => 'number'],
        ];

        $trendLabels = [];
        $trendCounts = [];
        $trendRevenue = [];
        $groupByMonth = $days > 90;
        $cursor = $dateFrom->copy();
        while ($cursor->lte($dateTo)) {
            if ($groupByMonth) {
                $bucketStart = $cursor->copy()->startOfMonth();
                $bucketEnd = $cursor->copy()->endOfMonth()->min($dateTo);
                $key = $bucketStart->format('Y-m');
                $trendLabels[] = $bucketStart->format('M Y');
                $bucketBookings = $bookings->filter(function ($b) use ($bucketStart, $bucketEnd) {
                    return $b->created_at && $b->created_at->between($bucketStart, $bucketEnd);
                });
                $trendCounts[] = $bucketBookings->count();
                $trendRevenue[] = $sumRevenueUsd($bucketBookings);
                $cursor = $bucketStart->copy()->addMonth()->startOfMonth();
            } else {
                $key = $cursor->format('Y-m-d');
                $trendLabels[] = $cursor->format($days > 14 ? 'M j' : 'D');
                $bucketBookings = $bookings->filter(fn($b) => $b->created_at && $b->created_at->isSameDay($cursor));
                $trendCounts[] = $bucketBookings->count();
                $trendRevenue[] = $sumRevenueUsd($bucketBookings);
                $cursor->addDay();
            }
        }

        $statusCounts = [
            'Pending' => $bookings->where('status', 'Pending')->count(),
            'Confirmed' => $bookings->where('status', 'Confirmed')->count(),
            'Completed' => $bookings->where('status', 'Completed')->count(),
            'Cancelled' => $bookings->where('status', 'Cancelled')->count(),
        ];

        $categoryLabels = SafariContent::categories();
        $categoryLabels['other'] = 'Uncategorized';
        $categoryCounts = array_fill_keys(array_keys($categoryLabels), 0);
        foreach ($bookings as $b) {
            $key = $this->normalizeBookingCategory($b->destination?->category ?? '');
            if (!isset($categoryCounts[$key])) $key = 'other';
            $categoryCounts[$key]++;
        }

        $paymentStatusCounts = [
            'completed' => Payment::whereBetween('created_at', [$dateFrom, $dateTo])->where('status', Payment::STATUS_COMPLETED)->count(),
            'pending' => Payment::whereBetween('created_at', [$dateFrom, $dateTo])->whereIn('status', [Payment::STATUS_PENDING, Payment::STATUS_PROCESSING])->count(),
            'failed' => Payment::whereBetween('created_at', [$dateFrom, $dateTo])->where('status', Payment::STATUS_FAILED)->count(),
            'cancelled' => Payment::whereBetween('created_at', [$dateFrom, $dateTo])->whereIn('status', [Payment::STATUS_CANCELLED, Payment::STATUS_EXPIRED, Payment::STATUS_REFUNDED])->count(),
        ];

        $detailRows = [];
        foreach ($categoryLabels as $key => $catLabel) {
            $catBookings = $bookings->filter(fn($b) => $this->normalizeBookingCategory($b->destination?->category ?? '') === $key);
            $prevCatBookings = $prevBookings->filter(fn($b) => $this->normalizeBookingCategory($b->destination?->category ?? '') === $key);
            $total = $catBookings->count();
            $completed = $catBookings->whereIn('status', ['Confirmed', 'Completed'])->count();
            $pending = $catBookings->where('status', 'Pending')->count();
            $failed = $catBookings->where('status', 'Cancelled')->count();
            $detailRows[] = [
                'category' => $catLabel,
                'total' => $total,
                'completed' => $completed,
                'pending' => $pending,
                'cancelled' => $failed,
                'share' => $currentCount > 0 ? round(($total / $currentCount) * 100, 1) : 0,
                'growth' => $pct($total, $prevCatBookings->count()),
            ];
        }

        $insights = [];
        if ($currentCount > 0) {
            $topStatus = collect($statusCounts)->sortDesc()->keys()->first();
            $insights[] = "Most bookings in the selected period are {$topStatus}.";
            $topCat = collect($categoryCounts)->sortDesc()->keys()->first();
            $insights[] = "Top category: " . ($categoryLabels[$topCat] ?? $topCat) . ".";
        } else {
            $insights[] = 'No booking data for the selected filters and period.';
        }
        if ($prevCount > 0 || $currentCount > 0) {
            $change = $pct($currentCount, $prevCount);
            $dir = $change > 0 ? 'up' : ($change < 0 ? 'down' : 'flat');
            $insights[] = "Bookings are {$dir} {$change}% vs previous period ({$prevCount} → {$currentCount}).";
        }

        return response()->json([
            'filters' => [
                'preset' => $preset,
                'date_from' => $dateFrom->toDateString(),
                'date_to' => $dateTo->toDateString(),
                'label' => $label,
                'previous_label' => $prevLabel,
                'category' => $categoryFilter,
                'status' => $statusFilter,
            ],
            'kpis' => $kpis,
            'trend' => [
                'labels' => $trendLabels,
                'bookings' => $trendCounts,
                'revenue' => $trendRevenue,
            ],
            'statusDistribution' => $statusCounts,
            'categoryDistribution' => [
                'labels' => array_values($categoryLabels),
                'values' => array_values($categoryCounts),
                'colors' => array_values(array_map(fn($k) => self::CATEGORY_COLORS[$k] ?? '#9A8A77', array_keys($categoryLabels))),
            ],
            'paymentStatusDistribution' => $paymentStatusCounts,
            'detailRows' => $detailRows,
            'insights' => $insights,
            'totals' => [
                'bookings' => $currentCount,
                'revenue' => $currentRevenue,
                'previous_bookings' => $prevCount,
                'previous_revenue' => $prevRevenue,
            ],
        ]);
    }

    public function bookings()
    {
        $bookings = Booking::latest()->paginate(10);
        $destinations = Destination::all();

        return view('admin.bookings', [
            'bookings' => $bookings,
            'destinations' => $destinations,
            'destCount' => Destination::count(),
            'reviewCount' => Review::where('status', 'Pending')->count(),
            'bookingCount' => Booking::where('status', 'Pending')->count(),
            'msgCount' => Message::where('read', false)->count(),
        ]);
    }

    public function storeBooking(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'tour_name' => 'required|string',
            'destination_id' => 'nullable|integer|exists:destinations,id',
            'travel_date' => 'required|date',
            'guests' => 'required|integer|min:1',
            'status' => 'required|string',
        ]);

        $amount = 0;
        if (! empty($validated['destination_id'])) {
            $destination = Destination::find($validated['destination_id']);
            if ($destination) {
                $amount = ($destination->price_adult ?? $destination->price ?? 0) * $validated['guests'];
            }
        }

        Booking::create([...$validated, 'amount' => $amount]);

        return back()->with('success', 'Booking saved!');
    }

    public function updateBooking(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'country_code' => 'required|string',
            'phone_number' => 'required|string',
            'tour_name' => 'required|string',
            'destination_id' => 'nullable|integer|exists:destinations,id',
            'travel_date' => 'required|date',
            'adults' => 'required|integer|min:1',
            'children' => 'nullable|integer|min:0',
            'status' => 'required|string',
        ]);

        $booking = Booking::findOrFail($id);

        $guests = $validated['adults'] + ($validated['children'] ?? 0);
        $amount = 0;
        $destinationId = $validated['destination_id'] ?? $booking->destination_id;
        if ($destinationId) {
            $destination = Destination::find($destinationId);
            if ($destination) {
                $adultPrice = $destination->price_adult ?? $destination->price ?? 0;
                $childPrice = $destination->price_child ?? ($adultPrice / 2);
                $amount = ($adultPrice * $validated['adults']) + ($childPrice * ($validated['children'] ?? 0));
            }
        }

        $booking->update([...$validated, 'amount' => $amount, 'guests' => $guests]);

        return redirect()->route('admin.bookings')->with('success', 'Booking updated successfully!');
    }

    public function destroyBooking($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->delete();

        return back()->with('success', 'Booking deleted successfully.');
    }

    public function destinations()
    {
        $destinations = Destination::latest()->paginate(10);

        return view('admin.destinations', [
            'destinations' => $destinations,
            'destCount' => Destination::count(),
            'reviewCount' => Review::where('status', 'Pending')->count(),
            'bookingCount' => Booking::where('status', 'Pending')->count(),
            'msgCount' => Message::where('read', false)->count(),
        ]);
    }

    public function destinationEdit($id)
    {
        $dest = Destination::findOrFail($id);

        $allTours = collect(SafariContent::buildTours(Destination::where('status', 'Published')->get()));
        $merged = $allTours->first(fn ($t) => $t['slug'] === $dest->slug
            || (isset($t['db']['id']) && (int) $t['db']['id'] === (int) $dest->id));

        $currentAdmin = session('admin_user_id') ? AdminUser::find(session('admin_user_id')) : null;

        // Set editing flag to prevent session timeout
        session(['admin_editing_destination' => true]);

        return view('admin.destination-edit', $this->layoutData([
            'dest' => $dest,
            'merged' => $merged,
            'listingCategories' => SafariContent::LISTING_CATEGORIES,
            'currentAdmin' => $currentAdmin,
        ]));
    }

    public function storeDestination(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'category' => 'required|string',
            'status' => 'required|string',
            'duration' => 'required|string',
            'location' => 'nullable|string',
            'price_adult' => 'nullable|numeric',
            'price' => 'nullable|numeric',
            'price_child' => 'nullable|numeric',
            'rating' => 'nullable|numeric|between:0,5',
            'image' => 'nullable|url',
            'desc' => 'nullable|string',
            'long_description' => 'nullable|string',
            'quick_facts' => 'nullable|array',
            'quick_facts.*.label' => 'nullable|string',
            'quick_facts.*.value' => 'nullable|string',
            'highlights' => 'nullable|array',
            'highlights.*.icon' => 'nullable|string',
            'highlights.*.text' => 'nullable|string',
            'itinerary' => 'nullable|array',
            'itinerary.*.label' => 'nullable|string',
            'itinerary.*.title' => 'nullable|string',
            'itinerary.*.desc' => 'nullable|string',
            'itinerary.*.activities' => 'nullable|string',
            'itinerary.*.meals' => 'nullable|string',
            'itinerary.*.accommodation' => 'nullable|string',
            'includes' => 'nullable|array',
            'includes.*' => 'nullable|string',
            'excluded' => 'nullable|array',
            'excluded.*' => 'nullable|string',
            'faqs' => 'nullable|array',
            'faqs.*.q' => 'nullable|string',
            'faqs.*.a' => 'nullable|string',
            'gallery' => 'nullable|array',
            'gallery.*' => 'nullable|string',
            'reviews' => 'nullable|array',
            'reviews.*.author' => 'nullable|string',
            'reviews.*.country' => 'nullable|string',
            'reviews.*.text' => 'nullable|string',
            'meta_title' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
            }

            return back()->withErrors($validator)->withInput();
        }

        $validated = $validator->validated();

        // Handle price fields: if price_adult not set, use price; set price from price_adult
        if (empty($validated['price_adult']) && ! empty($validated['price'])) {
            $validated['price_adult'] = $validated['price'];
        }
        if (empty($validated['price']) && ! empty($validated['price_adult'])) {
            $validated['price'] = $validated['price_adult'];
        }

        // Empty rating → null; JSON repeaters normalized (blank rows dropped).
        if (array_key_exists('rating', $validated)) {
            $validated['rating'] = $validated['rating'] === '' || $validated['rating'] === null ? null : $validated['rating'];
        }

        $listFields = ['includes', 'excluded', 'gallery'];
        foreach ($listFields as $field) {
            if (array_key_exists($field, $validated)) {
                $validated[$field] = $this->normalizeListField($validated[$field]);
            }
        }

        $rowFields = [
            'highlights' => ['icon', 'text'],
            'itinerary' => ['label', 'title', 'desc', 'activities', 'meals', 'accommodation'],
            'quick_facts' => ['label', 'value'],
        ];
        foreach ($rowFields as $field => $keys) {
            if (array_key_exists($field, $validated)) {
                $validated[$field] = $this->normalizeRowsField($validated[$field], $keys);
            }
        }
        $structural = [
            'quick_facts' => 'normalizeQuickFactRows',
            'highlights' => 'normalizeHighlightRows',
        ];
        foreach ($structural as $field => $method) {
            if (array_key_exists($field, $validated)) {
                $cleaned = \App\Support\SafariContent::{$method}($validated[$field] ?? []);
                $validated[$field] = $cleaned ?: null;
            }
        }
        if (array_key_exists('faqs', $validated)) {
            $validated['faqs'] = $this->normalizeFaqRows($validated['faqs']);
        }
        if (array_key_exists('reviews', $validated)) {
            $validated['reviews'] = $this->normalizeReviewRows($validated['reviews']);
        }

        $dest = Destination::create($validated);

        // Clear editing flag after saving
        session()->forget('admin_editing_destination');

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'destination' => $dest, 'message' => 'Destination added!']);
        }

        return back()->with('success', 'Destination added!');
    }

    public function updateDestination(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'category' => 'required|string',
            'status' => 'required|string',
            'duration' => 'required|string',
            'location' => 'nullable|string',
            'price_adult' => 'nullable|numeric',
            'price' => 'nullable|numeric',
            'price_child' => 'nullable|numeric',
            'rating' => 'nullable|numeric|between:0,5',
            'image' => 'nullable|url',
            'desc' => 'nullable|string',
            'long_description' => 'nullable|string',
            'quick_facts' => 'nullable|array',
            'quick_facts.*.label' => 'nullable|string',
            'quick_facts.*.value' => 'nullable|string',
            'highlights' => 'nullable|array',
            'highlights.*.icon' => 'nullable|string',
            'highlights.*.text' => 'nullable|string',
            'itinerary' => 'nullable|array',
            'itinerary.*.label' => 'nullable|string',
            'itinerary.*.title' => 'nullable|string',
            'itinerary.*.desc' => 'nullable|string',
            'itinerary.*.activities' => 'nullable|string',
            'itinerary.*.meals' => 'nullable|string',
            'itinerary.*.accommodation' => 'nullable|string',
            'includes' => 'nullable|array',
            'includes.*' => 'nullable|string',
            'excluded' => 'nullable|array',
            'excluded.*' => 'nullable|string',
            'faqs' => 'nullable|array',
            'faqs.*.q' => 'nullable|string',
            'faqs.*.a' => 'nullable|string',
            'gallery' => 'nullable|array',
            'gallery.*' => 'nullable|string',
            'reviews' => 'nullable|array',
            'reviews.*.author' => 'nullable|string',
            'reviews.*.country' => 'nullable|string',
            'reviews.*.text' => 'nullable|string',
            'meta_title' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
            }

            return back()->withErrors($validator)->withInput();
        }

        $validated = $validator->validated();
        $dest = Destination::findOrFail($id);

        // Handle price fields: if price_adult not set, use existing price or price from request
        if (empty($validated['price_adult'])) {
            if (! empty($validated['price'])) {
                $validated['price_adult'] = $validated['price'];
            } elseif (! empty($dest->price)) {
                $validated['price_adult'] = $dest->price;
            }
        }
        if (empty($validated['price']) && ! empty($validated['price_adult'])) {
            $validated['price'] = $validated['price_adult'];
        }

        // Explicit per-field assignment so a partial save never blanks untouched content.
        $scalars = ['name', 'category', 'status', 'duration', 'location', 'price', 'price_adult', 'price_child', 'image', 'desc', 'long_description', 'meta_title', 'meta_description', 'meta_keywords'];
        foreach ($scalars as $field) {
            if (array_key_exists($field, $validated)) {
                $dest->{$field} = $validated[$field];
            }
        }

        if (array_key_exists('rating', $validated)) {
            $dest->rating = $validated['rating'] === '' || $validated['rating'] === null ? null : $validated['rating'];
        }

        // JSON repeaters — normalized and stored as arrays (null when every row is blank).
        $listFields = ['includes', 'excluded', 'gallery'];
        foreach ($listFields as $field) {
            if (array_key_exists($field, $validated)) {
                $dest->{$field} = $this->normalizeListField($validated[$field]);
            }
        }

        $rowFields = [
            'highlights' => ['icon', 'text'],
            'itinerary' => ['label', 'title', 'desc', 'activities', 'meals', 'accommodation'],
            'quick_facts' => ['label', 'value'],
        ];
        foreach ($rowFields as $field => $keys) {
            if (array_key_exists($field, $validated)) {
                $dest->{$field} = $this->normalizeRowsField($validated[$field], $keys);
            }
        }
        $structural = [
            'quick_facts' => 'normalizeQuickFactRows',
            'highlights' => 'normalizeHighlightRows',
        ];
        foreach ($structural as $field => $method) {
            if (array_key_exists($field, $validated)) {
                $cleaned = \App\Support\SafariContent::{$method}($validated[$field] ?? []);
                $dest->{$field} = $cleaned ?: null;
            }
        }
        if (array_key_exists('faqs', $validated)) {
            $dest->faqs = $this->normalizeFaqRows($validated['faqs']);
        }
        if (array_key_exists('reviews', $validated)) {
            $dest->reviews = $this->normalizeReviewRows($validated['reviews']);
        }

        $dest->save();

        // Clear editing flag after saving
        session()->forget('admin_editing_destination');

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'destination' => $dest, 'message' => 'Destination updated!']);
        }

        return back()->with('success', 'Destination updated!');
    }

    /**
     * Filter a submitted list of strings, dropping blanks; null when nothing remains.
     */
    protected function normalizeListField($value): ?array
    {
        if (! is_array($value)) {
            return null;
        }

        $out = array_values(array_filter($value, fn ($item) => ! is_null($item) && trim((string) $item) !== ''));

        return $out ?: null;
    }

    /**
     * Filter a submitted array of keyed rows, dropping fully-blank rows and trimming values.
     */
    protected function normalizeRowsField($value, array $keys): ?array
    {
        if (! is_array($value)) {
            return null;
        }

        $out = [];
        foreach ($value as $row) {
            if (! is_array($row)) {
                continue;
            }
            $filtered = [];
            foreach ($keys as $key) {
                $filtered[$key] = trim((string) ($row[$key] ?? ''));
            }
            if (implode('', $filtered) !== '') {
                $out[] = $filtered;
            }
        }

        return $out ?: null;
    }

    /**
     * Filter FAQ rows, keeping only complete question + answer pairs.
     */
    protected function normalizeFaqRows($value): ?array
    {
        if (! is_array($value)) {
            return null;
        }

        $out = [];
        foreach ($value as $row) {
            if (! is_array($row)) {
                continue;
            }
            $q = trim((string) ($row['q'] ?? ''));
            $a = trim((string) ($row['a'] ?? ''));
            if ($q !== '' && $a !== '') {
                $out[] = ['q' => $q, 'a' => $a];
            }
        }

        return $out ?: null;
    }

    /**
     * Filter review rows, keeping only those with non-blank review text.
     */
    protected function normalizeReviewRows($value): ?array
    {
        if (! is_array($value)) {
            return null;
        }

        $out = [];
        foreach ($value as $row) {
            if (! is_array($row)) {
                continue;
            }
            $author = trim((string) ($row['author'] ?? ''));
            $country = trim((string) ($row['country'] ?? ''));
            $text = trim((string) ($row['text'] ?? ''));
            if ($text === '') {
                continue;
            }
            $out[] = ['author' => $author, 'country' => $country, 'text' => $text];
        }

        return $out ?: null;
    }

    public function destroyDestination($id)
    {
        $dest = Destination::findOrFail($id);
        $dest->delete();

        if (request()->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Destination deleted!']);
        }

        return back()->with('success', 'Destination deleted!');
    }

    public function gallery()
    {
        $gallery = Gallery::all();

        return view('admin.gallery', [
            'gallery' => $gallery,
            'destCount' => Destination::count(),
            'reviewCount' => Review::where('status', 'Pending')->count(),
            'bookingCount' => Booking::where('status', 'Pending')->count(),
            'msgCount' => Message::where('read', false)->count(),
        ]);
    }

    public function storeGallery(Request $request)
    {
        $validated = $request->validate([
            'url' => 'required|url',
            'caption' => 'nullable|string',
            'category' => 'required|string',
        ]);

        Gallery::create($validated);

        return back()->with('success', 'Image added to gallery!');
    }

    public function destroyGallery($id)
    {
        $img = Gallery::findOrFail($id);
        $img->delete();

        return back()->with('success', 'Gallery item deleted!');
    }

    public function reviews(Request $request)
    {
        $query = Review::query();

        $status = $request->get('status', '');
        if (in_array($status, self::REVIEW_STATUSES, true)) {
            $query->where('status', $status);
        }

        $rating = $request->get('rating', '');
        if (in_array($rating, ['1', '2', '3', '4', '5'], true)) {
            $query->where('rating', (int) $rating);
        }

        if ($request->filled('q')) {
            $q = $request->string('q')->trim()->toString();
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('tour', 'like', "%{$q}%")
                    ->orWhere('text', 'like', "%{$q}%");
            });
        }

        switch ($request->get('sort', 'latest')) {
            case 'highest':
                $query->orderByDesc('rating')->latest();
                break;
            case 'lowest':
                $query->orderBy('rating')->latest();
                break;
            case 'name':
                $query->orderBy('name');
                break;
            default:
                $query->latest();
        }

        $reviews = $query->paginate(10)->withQueryString();

        $statusCounts = [
            'all' => Review::count(),
            'Pending' => Review::where('status', 'Pending')->count(),
            'Published' => Review::where('status', 'Published')->count(),
            'Rejected' => Review::where('status', 'Rejected')->count(),
        ];

        return view('admin.reviews', [
            'reviews' => $reviews,
            'statuses' => self::REVIEW_STATUSES,
            'statusCounts' => $statusCounts,
            'activeStatus' => in_array($status, self::REVIEW_STATUSES, true) ? $status : '',
            'activeRating' => $rating,
            'sort' => $request->get('sort', 'latest'),
            'search' => $request->get('q', ''),
            'totalReviews' => $statusCounts['all'],
            'publishedReviews' => $statusCounts['Published'],
            'pendingReviews' => $statusCounts['Pending'],
            'averageRating' => round((float) (Review::avg('rating') ?? 0), 1),
            'destCount' => Destination::count(),
            'reviewCount' => $statusCounts['Pending'],
            'bookingCount' => Booking::where('status', 'Pending')->count(),
            'msgCount' => Message::where('read', false)->count(),
        ]);
    }

    private function validateReview(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:120',
            'tour' => 'required|string|max:160',
            'rating' => 'required|integer|min:1|max:5',
            'status' => 'required|in:Pending,Published,Rejected',
            'text' => 'required|string|max:2000',
        ]);
    }

    public function storeReview(Request $request)
    {
        $data = $this->validateReview($request);
        $review = Review::create($data);

        AdminAudit::log('review.created', 'review', $review->id, [
            'name' => $review->name,
            'status' => $review->status,
        ], AdminAudit::actor());

        return back()->with('success', 'Review added successfully.');
    }

    public function updateReview(Request $request, $id)
    {
        $review = Review::findOrFail($id);
        $before = $review->status;
        $review->update($this->validateReview($request));

        AdminAudit::log('review.updated', 'review', $review->id, [
            'name' => $review->name,
            'status_from' => $before,
            'status_to' => $review->status,
        ], AdminAudit::actor());

        return back()->with('success', 'Review updated successfully.');
    }

    public function updateReviewStatus($id, $status)
    {
        if (! in_array($status, self::REVIEW_STATUSES, true)) {
            return back()->with('error', 'Invalid review status.');
        }

        $review = Review::findOrFail($id);
        $before = $review->status;
        $review->update(['status' => $status]);

        AdminAudit::log('review.status_changed', 'review', $review->id, [
            'status_from' => $before,
            'status_to' => $status,
        ], AdminAudit::actor());

        return back()->with('success', 'Review marked as ' . $status . '.');
    }

    public function destroyReview($id)
    {
        $review = Review::findOrFail($id);
        $name = $review->name;
        $review->delete();

        AdminAudit::log('review.deleted', 'review', $id, [
            'name' => $name,
        ], AdminAudit::actor());

        return back()->with('success', 'Review deleted successfully.');
    }

    public function messages()
    {
        $messages = Message::latest()->get();

        return view('admin.messages', [
            'messages' => $messages,
            'destCount' => Destination::count(),
            'reviewCount' => Review::where('status', 'Pending')->count(),
            'bookingCount' => Booking::where('status', 'Pending')->count(),
            'msgCount' => Message::where('read', false)->count(),
        ]);
    }

    public function markMessageRead($id)
    {
        $msg = Message::findOrFail($id);
        $msg->update(['read' => true]);

        return back()->with('success', 'Message marked as read');
    }

    public function destroyMessage($id)
    {
        $msg = Message::findOrFail($id);
        $msg->delete();

        return back()->with('success', 'Message deleted!');
    }

    public function content(Request $request)
    {
        $section = (string) $request->query('section', 'pages');
        if (! in_array($section, ['pages', 'hero', 'backgrounds', 'terms', 'cancellation', 'travel_guide', 'articles'], true)) {
            $section = 'pages';
        }

        return view('admin.content', $this->layoutData([
            'section' => $section,
            'contents' => SiteContent::all(),
            'heroSlides' => HeroSlide::ordered()->get(),
            'articles' => Article::ordered()->get(),
            'contentGroups' => [
                'general' => 'General information',
                'home' => 'Home page',
                'about' => 'About page',
                'contact' => 'Contact page',
                'destinations' => 'Destinations page',
                'destination' => 'Destination tour pages',
                'gallery' => 'Gallery page',
                'reviews' => 'Reviews page',
            ],
        ]));
    }

    public function contentUpdate(Request $request)
    {
        foreach ($request->input('content', []) as $key => $value) {
            $content = SiteContent::firstOrNew(['key' => $key]);
            $content->value = $value;
            if (! $content->exists) {
                $content->label = ucwords(str_replace(['_', '-'], ' ', $key));
            }
            $content->save();
        }

        return back()->with('success', 'Content saved!');
    }

    // ── Hero slides (home carousel) ──

    public function storeHeroSlide(Request $request)
    {
        $data = $this->heroSlideData($request);
        $data['sort_order'] = (int) HeroSlide::max('sort_order') + 1;
        HeroSlide::create($data);

        return back()->with('success', 'Hero slide added!');
    }

    public function updateHeroSlide(Request $request, $id)
    {
        $slide = HeroSlide::findOrFail($id);
        $slide->update($this->heroSlideData($request));

        return back()->with('success', 'Hero slide updated!');
    }

    public function toggleHeroSlide($id)
    {
        $slide = HeroSlide::findOrFail($id);
        $slide->status = $slide->status === 'published' ? 'draft' : 'published';
        $slide->save();

        return back()->with('success', 'Hero slide '.($slide->status === 'published' ? 'published' : 'unpublished').'!');
    }

    public function destroyHeroSlide($id)
    {
        HeroSlide::findOrFail($id)->delete();

        return back()->with('success', 'Hero slide deleted!');
    }

    private function heroSlideData(Request $request): array
    {
        $data = $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'copy' => 'nullable|string',
            'image' => 'nullable|string',
            'video' => 'nullable|string',
            'alt' => 'nullable|string|max:255',
            'duration' => 'nullable|integer|min:1000|max:120000',
            'status' => 'nullable|in:published,draft',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $data['priority'] = $request->boolean('priority');
        $data['status'] = in_array($request->input('status'), HeroSlide::STATUSES, true) ? $request->input('status') : 'published';
        $data['duration'] = $data['duration'] ?? 10000;
        if (isset($data['sort_order'])) {
            $data['sort_order'] = (int) $data['sort_order'];
        }

        return $data;
    }

    // ── Articles (blog / guides) ──

    public function storeArticle(Request $request)
    {
        $data = $this->articleData($request);
        $data['slug'] = Article::uniqueSlug($data['title']);
        if ($data['status'] === 'published' && empty($data['published_at'])) {
            $data['published_at'] = now();
        }
        Article::create($data);

        return back()->with('success', 'Article created!');
    }

    public function updateArticle(Request $request, $id)
    {
        $article = Article::findOrFail($id);
        $data = $this->articleData($request);
        if (empty($article->slug)) {
            $data['slug'] = Article::uniqueSlug($data['title'], $article->id);
        }
        if ($data['status'] === 'published' && empty($article->published_at) && empty($data['published_at'])) {
            $data['published_at'] = now();
        }
        $article->update($data);

        return back()->with('success', 'Article updated!');
    }

    public function toggleArticle($id)
    {
        $article = Article::findOrFail($id);
        if ($article->status === 'published') {
            $article->status = 'draft';
        } else {
            $article->status = 'published';
            if (empty($article->published_at)) {
                $article->published_at = now();
            }
        }
        $article->save();

        return back()->with('success', 'Article '.($article->status === 'published' ? 'published' : 'unpublished').'!');
    }

    public function destroyArticle($id)
    {
        Article::findOrFail($id)->delete();

        return back()->with('success', 'Article deleted!');
    }

    private function articleData(Request $request): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:120',
            'excerpt' => 'nullable|string',
            'body' => 'nullable|string',
            'cover_image' => 'nullable|string',
            'author' => 'nullable|string|max:120',
            'read_time' => 'nullable|string|max:60',
            'status' => 'nullable|in:published,draft',
            'published_at' => 'nullable|date',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
        ]);

        $data['featured'] = $request->boolean('featured');
        $data['status'] = in_array($request->input('status'), Article::STATUSES, true) ? $request->input('status') : 'draft';

        return $data;
    }

    public function settings()
    {
        $contents = SiteContent::all();
        $currencies = array_values(array_intersect(
            CurrencyHelper::getSupportedCurrencies(),
            PesaPalService::SUPPORTED_CURRENCIES
        ));

        return view('admin.settings', [
            'contents' => $contents,
            'settings' => PaymentSettings::toArray(),
            'currencies' => $currencies ?: ['USD', 'TZS', 'KES', 'UGX'],
            'secretsStored' => [
                'pesapal_consumer_key' => PaymentSettings::isStored('pesapal_consumer_key'),
                'pesapal_consumer_secret' => PaymentSettings::isStored('pesapal_consumer_secret'),
            ],
            'depositPercentage' => PaymentSettings::depositPercentage(),
            'mailSettings' => MailSettings::toArray(),
            'mailPasswordStored' => MailSettings::isStored('mail_smtp_password'),
            'destCount' => Destination::count(),
            'reviewCount' => Review::where('status', 'Pending')->count(),
            'bookingCount' => Booking::where('status', 'Pending')->count(),
            'msgCount' => Message::where('read', false)->count(),
        ]);
    }

    public function updateSettings(Request $request)
    {
        foreach ($request->input('content', []) as $key => $value) {
            $content = SiteContent::firstOrNew(['key' => $key]);
            $content->value = $value;
            if (! $content->exists) {
                $content->label = ucwords(str_replace(['_', '-'], ' ', $key));
            }
            $content->save();
        }

        return back()->with('success', 'Settings saved!');
    }

    public static function statusTag($status)
    {
        $map = [
            'Confirmed' => 'tag-green',
            'Pending' => 'tag-gold',
            'Completed' => 'tag-grey',
            'Cancelled' => 'tag-red',
            'Published' => 'tag-green',
            'Rejected' => 'tag-red',
            'Draft' => 'tag-grey',
        ];
        $class = $map[$status] ?? 'tag-grey';

        return '<span class="tag '.$class.'">'.htmlspecialchars($status).'</span>';
    }

    // Admin User Management
    public function users(Request $request)
    {
        $query = AdminUser::query();

        $filters = [
            'q' => trim((string) $request->input('q', '')),
            'role' => in_array($request->input('role'), AdminUser::ROLES, true) ? $request->input('role') : '',
            'status' => in_array($request->input('status'), ['active', 'inactive'], true) ? $request->input('status') : '',
        ];

        if ($filters['q'] !== '') {
            $query->where(function ($q) use ($filters) {
                $q->where('name', 'like', "%{$filters['q']}%")
                    ->orWhere('email', 'like', "%{$filters['q']}%");
            });
        }
        if ($filters['role'] !== '') {
            $query->where('role', $filters['role']);
        }
        if ($filters['status'] !== '') {
            $query->where('is_active', $filters['status'] === 'active');
        }

        $users = $query
            ->withCount(['loginLogs as successful_logins' => fn ($q) => $q->where('success', true)])
            ->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        $roleCounts = AdminUser::query()
            ->selectRaw('role, COUNT(*) as total')
            ->groupBy('role')
            ->pluck('total', 'role');

        $stats = [
            'total' => AdminUser::count(),
            'active' => AdminUser::where('is_active', true)->count(),
            'inactive' => AdminUser::where('is_active', false)->count(),
            'roles' => $roleCounts,
        ];

        $currentAdmin = session('admin_user_id') ? AdminUser::find(session('admin_user_id')) : null;

        return view('admin.users', $this->layoutData([
            'users' => $users,
            'stats' => $stats,
            'filters' => $filters,
            'currentAdmin' => $currentAdmin,
            'activePane' => 'users',
        ]));
    }

    public function storeUser(Request $request)
    {
        $actor = AdminAudit::actor();

        if (! $actor || ! $actor->canManageUsers()) {
            return back()->with('error', 'You do not have permission to manage users.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:admin_users,email',
            'password' => 'required|string|min:8',
            'role' => 'required|in:super_admin,admin,editor,viewer',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['must_change_password'] = $request->boolean('must_change_password');

        $user = AdminUser::create($validated);

        AdminAudit::log('user.created', 'admin_user', $user->id, [
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'is_active' => $user->is_active,
        ], $actor);

        return back()->with('success', "User {$user->name} created successfully!");
    }

    public function updateUser(Request $request, $id)
    {
        $actor = AdminAudit::actor();

        if (! $actor || ! $actor->canManageUsers()) {
            return back()->with('error', 'You do not have permission to manage users.');
        }

        $user = AdminUser::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:admin_users,email,'.$id,
            'password' => 'nullable|string|min:8',
            'role' => 'required|in:super_admin,admin,editor,viewer',
            'is_active' => 'nullable|boolean',
            'must_change_password' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['must_change_password'] = $request->boolean('must_change_password');

        // An admin may never alter their own role or deactivate themselves.
        $isSelf = (int) $id === (int) $actor->id;
        if ($isSelf) {
            if ($validated['role'] !== $user->role) {
                return back()->with('error', 'You cannot change your own role.');
            }
            if ($request->boolean('is_active') === false) {
                return back()->with('error', 'You cannot deactivate your own account.');
            }
            $validated['must_change_password'] = false;
        }

        // Never demote the last remaining super admin.
        if ($user->isSuperAdmin() && $validated['role'] !== 'super_admin') {
            $superAdmins = AdminUser::where('role', 'super_admin')->count();
            if ($superAdmins <= 1) {
                return back()->with('error', 'At least one super admin must remain. Promote another user first.');
            }
        }

        $changes = [];

        if ($validated['role'] !== $user->role) {
            $changes['role'] = ['from' => $user->role, 'to' => $validated['role']];
        }

        if ($request->filled('password')) {
            $user->password = $validated['password'];
            $user->password_changed_at = now();
            $changes['password'] = true;
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role = $validated['role'];
        $user->is_active = $validated['is_active'];
        $user->must_change_password = $validated['must_change_password'];
        $user->save();

        AdminAudit::log('user.updated', 'admin_user', $user->id, [
            'changes' => $changes,
            'is_active' => $user->is_active,
            'must_change_password' => $user->must_change_password,
        ], $actor);

        return back()->with('success', "User {$user->name} updated successfully!");
    }

    public function destroyUser($id)
    {
        $actor = AdminAudit::actor();

        if (! $actor || ! $actor->canDeleteUsers()) {
            return back()->with('error', 'Only a super admin can delete users.');
        }

        $user = AdminUser::findOrFail($id);

        if ((int) $id === (int) $actor->id) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        if ($user->isSuperAdmin()) {
            $superAdmins = AdminUser::where('role', 'super_admin')->count();
            if ($superAdmins <= 1) {
                return back()->with('error', 'At least one super admin must remain.');
            }
        }

        $user->delete();

        AdminAudit::log('user.deleted', 'admin_user', null, [
            'name' => $user->name,
            'email' => $user->email,
        ], $actor);

        return back()->with('success', "User {$user->name} deleted successfully!");
    }

    public function toggleUserStatus($id)
    {
        $actor = AdminAudit::actor();

        if (! $actor || ! $actor->canManageUsers()) {
            return back()->with('error', 'You do not have permission to manage users.');
        }

        $user = AdminUser::findOrFail($id);

        if ((int) $id === (int) $actor->id) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        $wasActive = $user->is_active;
        $user->is_active = ! $wasActive;
        $user->save();

        AdminAudit::log('user.toggled', 'admin_user', $user->id, [
            'from' => $wasActive ? 'active' : 'inactive',
            'to' => $user->is_active ? 'active' : 'inactive',
            'name' => $user->name,
        ], $actor);

        $state = $user->is_active ? 'activated' : 'deactivated';

        return back()->with('success', "User {$user->name} {$state} successfully!");
    }

    public function resetPassword(Request $request, $id)
    {
        $actor = AdminAudit::actor();

        if (! $actor || ! $actor->canManageUsers()) {
            return back()->with('error', 'You do not have permission to manage users.');
        }

        $user = AdminUser::findOrFail($id);

        $validated = $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user->password = $validated['password'];
        $user->password_changed_at = now();

        $isSelf = (int) $id === (int) $actor->id;
        $user->must_change_password = ! $isSelf;
        $user->save();

        AdminAudit::log('user.password_reset', 'admin_user', $user->id, [
            'by' => $isSelf ? 'self' : $actor->email,
            'must_change_password' => $user->must_change_password,
        ], $actor);

        return back()->with('success', "Password updated for {$user->name}. They must change it on next login.");
    }

    public function userDetail($id)
    {
        $user = AdminUser::with(['loginLogs', 'activityLogs'])->findOrFail($id);

        $currentAdmin = session('admin_user_id') ? AdminUser::find(session('admin_user_id')) : null;

        return view('admin.user-detail', $this->layoutData([
            'user' => $user,
            'currentAdmin' => $currentAdmin,
            'isSelf' => $currentAdmin && (int) $currentAdmin->id === (int) $user->id,
            'loginLogs' => $user->loginLogs()->limit(20)->get(),
            'recentActivity' => $user->activityLogs()->limit(25)->get(),
            'loginCount' => $user->loginLogs()->where('success', true)->count(),
            'activePane' => 'users',
        ]));
    }

    // Forced/self password change
    public function changePasswordPage()
    {
        $currentAdmin = AdminAudit::actor();

        return view('admin.change-password', $this->layoutData([
            'currentAdmin' => $currentAdmin,
        ]));
    }

    public function submitChangePassword(Request $request)
    {
        $currentAdmin = AdminAudit::actor();
        if (! $currentAdmin) {
            return redirect()->route('admin.login');
        }

        $validated = $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $currentAdmin->password = $validated['password'];
        $currentAdmin->must_change_password = false;
        $currentAdmin->password_changed_at = now();
        $currentAdmin->save();

        session(['admin_role' => $currentAdmin->role]);

        AdminAudit::log('auth.password_changed', 'admin_user', $currentAdmin->id, [], $currentAdmin);

        return redirect()->route('admin.dashboard')->with('success', 'Your password has been updated successfully!');
    }

    // Profile Management
    public function profile()
    {
        $currentUser = AdminUser::withCount(['loginLogs', 'activityLogs'])->find(session('admin_user_id'));
        $recentLogins = $currentUser ? $currentUser->loginLogs()->latest()->take(8)->get() : collect();
        $recentActivity = $currentUser ? $currentUser->activityLogs()->latest()->take(8)->get() : collect();

        return view('admin.profile', [
            'currentUser' => $currentUser,
            'recentLogins' => $recentLogins,
            'recentActivity' => $recentActivity,
            'destCount' => Destination::count(),
            'reviewCount' => Review::where('status', 'Pending')->count(),
            'bookingCount' => Booking::where('status', 'Pending')->count(),
            'msgCount' => Message::where('read', false)->count(),
        ]);
    }

    public function updateProfile(Request $request)
    {
        $currentUser = AdminUser::find(session('admin_user_id'));

        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:admin_users,email,'.$currentUser->id,
            'current_password' => 'nullable|required_with:new_password',
            'new_password' => 'nullable|string|min:6|confirmed',
        ]);

        // Update name
        $currentUser->name = $validated['name'];

        // Update password if provided
        if (! empty($validated['new_password'])) {
            // Verify current password
            if (! $currentUser->checkPassword($validated['current_password'])) {
                return back()->with('error', 'Current password is incorrect.');
            }
            $currentUser->password = $validated['new_password'];
        }

        $currentUser->save();

        return back()->with('success', 'Profile updated successfully!');
    }

    protected function layoutData(array $data): array
    {
        return array_merge($data, [
            'destCount' => Destination::count(),
            'reviewCount' => Review::where('status', 'Pending')->count(),
            'bookingCount' => Booking::where('status', 'Pending')->count(),
            'msgCount' => Message::where('read', false)->count(),
            'paymentCount' => Payment::count(),
            'currentAdminUser' => session('admin_user_id') ? AdminUser::find(session('admin_user_id')) : null,
        ]);
    }
}
