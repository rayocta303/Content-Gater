<?php

namespace App\Http\Controllers\Admin;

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

        return view('admin.dashboard', [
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
}
