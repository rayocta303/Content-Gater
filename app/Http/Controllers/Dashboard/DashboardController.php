<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Content;
use App\Models\Order;
use App\Models\Setting;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalContents = Content::count();
        $activeContents = Content::active()->count();
        $totalOrders = Order::count();
        $paidOrders = Order::paid()->count();
        
        $todayRevenue = Order::paid()
            ->whereDate('created_at', Carbon::today())
            ->sum('amount');
            
        $monthRevenue = Order::paid()
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->sum('amount');

        $recentOrders = Order::with('content')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $defaultCurrency = Setting::get('default_currency', 'USD');

        return view('dashboard.dashboard', [
            'totalContents' => $totalContents,
            'activeContents' => $activeContents,
            'totalOrders' => $totalOrders,
            'paidOrders' => $paidOrders,
            'todayRevenue' => $todayRevenue,
            'monthRevenue' => $monthRevenue,
            'recentOrders' => $recentOrders,
            'defaultCurrency' => $defaultCurrency,
        ]);
    }

    public function stats()
    {
        $stats = [
            'total_contents' => Content::count(),
            'active_contents' => Content::active()->count(),
            'total_orders' => Order::count(),
            'paid_orders' => Order::paid()->count(),
            'pending_orders' => Order::pending()->count(),
            'today_revenue' => Order::paid()->whereDate('created_at', Carbon::today())->sum('amount'),
            'week_revenue' => Order::paid()->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->sum('amount'),
            'month_revenue' => Order::paid()->whereMonth('created_at', Carbon::now()->month)->whereYear('created_at', Carbon::now()->year)->sum('amount'),
            'currency' => Setting::get('default_currency', 'USD'),
        ];

        return response()->json($stats);
    }

    public function chart()
    {
        $days = collect();
        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');
            $revenue = Order::paid()
                ->whereDate('created_at', $date)
                ->sum('amount');
            $orders = Order::paid()
                ->whereDate('created_at', $date)
                ->count();
            $days->push([
                'date' => Carbon::parse($date)->format('M d'),
                'revenue' => (float) $revenue,
                'orders' => $orders,
            ]);
        }

        return response()->json($days);
    }
}
