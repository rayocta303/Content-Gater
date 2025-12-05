@extends('layouts.dashboard')

@section('title', 'Orders')

@section('content')
<h1 class="text-2xl font-bold text-gray-800 mb-6">Orders</h1>

<div class="bg-white rounded-xl shadow-sm border border-gray-200">
    <div class="table-container">
    <table class="w-full" id="ordersTable">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Content</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Telegram</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Gateway</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Delivery</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($orders as $order)
                <tr>
                    <td class="px-6 py-4 text-sm text-gray-800">#{{ $order->id }}</td>
                    <td class="px-6 py-4 text-sm text-gray-800">{{ $order->content->title ?? 'Deleted' }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $order->email ?? '-' }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $order->telegram_username ?? '-' }}</td>
                    <td class="px-6 py-4 text-sm text-gray-800">{{ $order->formatted_amount }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ ucfirst($order->gateway ?? '-') }}</td>
                    <td class="px-6 py-4">
                        @if($order->status === 'paid')
                            <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">Paid</span>
                        @elseif($order->status === 'pending')
                            <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-700">Pending</span>
                        @else
                            <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-700">{{ ucfirst($order->status) }}</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $order->delivery_status }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $order->created_at->format('M d, Y H:i') }}</td>
                    <td class="px-6 py-4">
                        @include('dashboard.orders.partials.actions', ['order' => $order])
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="px-6 py-8 text-center text-gray-500">No orders yet</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    $('#ordersTable').DataTable({
        responsive: true,
        order: [[0, 'desc']]
    });
});
</script>
@endpush
@endsection
