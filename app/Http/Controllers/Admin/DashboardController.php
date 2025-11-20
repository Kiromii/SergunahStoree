<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\User;
use App\Models\Order;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Total products
        $totalProducts = Product::count();

        // Total customers: combine users with role name 'Customer' and users who have placed orders.
        try {
            // role-based ids (case-insensitive match)
            $roleCustomerIds = User::whereHas('role', function ($q) {
                $q->whereRaw('LOWER(name) = ?', ['customer']);
            })->pluck('id')->toArray();

            // users who have orders (exclude null guest orders)
            $orderUserIds = [];
            if (class_exists(Order::class)) {
                $orderUserIds = Order::whereNotNull('user_id')->pluck('user_id')->toArray();
            }

            $allCustomerIds = array_unique(array_filter(array_merge($roleCustomerIds, $orderUserIds)));
            $totalCustomers = count($allCustomerIds);
        } catch (\Exception $e) {
            // fallback to previous behavior
            $totalCustomers = User::whereHas('role', function ($q) {
                $q->where('name', 'Customer');
            })->count();
        }

        // Total sales: sum of orders total if orders exist, else fallback to products sum
        if (class_exists(Order::class)) {
            $totalSales = Order::sum('total');
        } else {
            $totalSales = Product::sum('price');
        }

        // Format total sales as currency (Rupiah)
        $totalSalesFormatted = 'Rp' . number_format($totalSales, 0, ',', '.');

        // Recent products (latest 5)
        $newProducts = Product::orderByDesc('created_at')->limit(5)->get();

        // Recent orders (latest 5)
        $recentOrders = Order::orderByDesc('created_at')->limit(5)->get();

        // Customer filter: 'all' (recent) or 'active' (only currently active)
        $customerFilter = request('customer_filter', 'all');

        // Recent customers: prefer users with recent sessions (active logins), fallback to latest registered users
        $recentCustomers = collect();
        $activeCount = 0;
        try {
            $now = Carbon::now()->timestamp;
            $activeThreshold = 10 * 60; // 10 minutes

            // sessions table may exist; get recent sessions with user_id and last_activity
            $sessions = \DB::table('sessions')
                ->whereNotNull('user_id')
                ->orderByDesc('last_activity')
                ->get(['user_id', 'last_activity']);

            $unique = [];
            foreach ($sessions as $s) {
                if (!isset($unique[$s->user_id])) {
                    $unique[$s->user_id] = $s->last_activity;
                }
                if (count($unique) >= 20)
                    break; // collect more first, then limit
            }

            // compute activeCount from sessions
            foreach ($unique as $uid => $lastAct) {
                if ($lastAct >= ($now - $activeThreshold)) {
                    $activeCount++;
                }
            }

            // If filter is 'active', only include those within threshold
            $ids = array_keys($unique);
            if (!empty($ids)) {
                $users = \App\Models\User::whereIn('id', $ids)->get()->keyBy('id');
                // preserve order from sessions
                $count = 0;
                foreach ($ids as $id) {
                    if (!isset($users[$id]))
                        continue;
                    $u = $users[$id];
                    $u->is_active = ($unique[$id] >= ($now - $activeThreshold));
                    if ($customerFilter === 'active') {
                        if ($u->is_active) {
                            $recentCustomers->push($u);
                            $count++;
                        }
                    } else {
                        $recentCustomers->push($u);
                        $count++;
                    }
                    if ($count >= 5)
                        break;
                }
            }
        } catch (\Exception $e) {
            // ignore if sessions table missing or DB error
            $activeCount = 0;
        }

        if ($recentCustomers->isEmpty()) {
            // fallback: use users with recent last_login_at if we requested 'active'
            if ($customerFilter === 'active') {
                $thresholdTime = Carbon::now()->subSeconds($activeThreshold);
                $recentCustomers = \App\Models\User::whereNotNull('last_login_at')
                    ->where('last_login_at', '>=', $thresholdTime)
                    ->orderByDesc('last_login_at')
                    ->limit(5)
                    ->get()
                    ->map(function ($u) {
                        $u->is_active = true;
                        return $u;
                    });
                // set activeCount from fallback if not computed earlier
                if ($activeCount === 0) {
                    try {
                        $activeCount = \App\Models\User::whereNotNull('last_login_at')
                            ->where('last_login_at', '>=', Carbon::now()->subSeconds($activeThreshold))
                            ->count();
                    } catch (\Exception $e) {
                        // ignore
                    }
                }
            }

            if ($recentCustomers->isEmpty()) {
                $recentCustomers = \App\Models\User::orderByDesc('created_at')->limit(5)->get()->map(function ($u) {
                    $u->is_active = false;
                    return $u;
                });
            }
        }

        // Sales statistics for chart: support Mingguan, Bulanan, Tahunan
        $range = request('range', 'Mingguan');
        $chartLabels = [];
        $chartData = [];

        if ($range === 'Mingguan') {
            // Last 7 days
            for ($i = 6; $i >= 0; $i--) {
                $date = Carbon::today()->subDays($i);
                $label = $date->format('D');
                $total = Order::whereDate('created_at', $date->toDateString())->sum('total');
                $chartLabels[] = $label;
                $chartData[] = (float) $total;
            }
        } elseif ($range === 'Bulanan') {
            // Last 30 days
            for ($i = 29; $i >= 0; $i--) {
                $date = Carbon::today()->subDays($i);
                $label = $date->format('d M');
                $total = Order::whereDate('created_at', $date->toDateString())->sum('total');
                $chartLabels[] = $label;
                $chartData[] = (float) $total;
            }
        } else {
            // Tahunan - last 12 months
            for ($i = 11; $i >= 0; $i--) {
                $date = Carbon::now()->subMonths($i);
                $label = $date->format('M');
                $total = Order::whereYear('created_at', $date->year)->whereMonth('created_at', $date->month)->sum('total');
                $chartLabels[] = $label;
                $chartData[] = (float) $total;
            }
        }

        return view('admin.dashboard', compact('totalProducts', 'totalCustomers', 'totalSalesFormatted', 'newProducts', 'recentOrders', 'recentCustomers', 'chartLabels', 'chartData', 'range', 'activeCount'));
    }
}
