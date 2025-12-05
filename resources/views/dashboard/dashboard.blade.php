@extends('layouts.dashboard')

@section('title', 'Dashboard')

@section('content')
<h1 class="text-2xl font-bold text-gray-800 mb-6">Dashboard</h1>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Contents</p>
                <p class="text-3xl font-bold text-gray-800">{{ $totalContents }}</p>
            </div>
            <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center">
                <i class="fas fa-file-alt text-indigo-600"></i>
            </div>
        </div>
        <p class="text-sm text-green-600 mt-2">{{ $activeContents }} active</p>
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Orders</p>
                <p class="text-3xl font-bold text-gray-800">{{ $totalOrders }}</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                <i class="fas fa-shopping-cart text-green-600"></i>
            </div>
        </div>
        <p class="text-sm text-green-600 mt-2">{{ $paidOrders }} paid</p>
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Today's Revenue</p>
                <p class="text-3xl font-bold text-gray-800">{{ number_format($todayRevenue, 2) }}</p>
            </div>
            <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                <i class="fas fa-dollar-sign text-yellow-600"></i>
            </div>
        </div>
        <p class="text-sm text-gray-500 mt-2">{{ $defaultCurrency }}</p>
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Monthly Revenue</p>
                <p class="text-3xl font-bold text-gray-800">{{ number_format($monthRevenue, 2) }}</p>
            </div>
            <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                <i class="fas fa-chart-line text-purple-600"></i>
            </div>
        </div>
        <p class="text-sm text-gray-500 mt-2">{{ $defaultCurrency }}</p>
    </div>
</div>

<div class="bg-white rounded-xl shadow">
    <div class="p-6 border-b">
        <h2 class="text-lg font-semibold text-gray-800">Recent Orders</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Content</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($recentOrders as $order)
                    <tr>
                        <td class="px-6 py-4 text-sm text-gray-800">#{{ $order->id }}</td>
                        <td class="px-6 py-4 text-sm text-gray-800">{{ $order->content->title ?? 'Deleted' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-800">{{ $order->formatted_amount }}</td>
                        <td class="px-6 py-4">
                            @if($order->status === 'paid')
                                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">Paid</span>
                            @elseif($order->status === 'pending')
                                <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-700">Pending</span>
                            @else
                                <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-700">{{ ucfirst($order->status) }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $order->created_at->format('M d, Y H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">No orders yet</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
