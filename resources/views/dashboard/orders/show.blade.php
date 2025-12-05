@extends('layouts.dashboard')

@section('title', 'Order #' . $order->id)

@section('content')
<div class="max-w-2xl">
    <div class="flex items-center gap-4 mb-6">
        <a href="/dashboard/orders" class="text-gray-500 hover:text-gray-700">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="text-2xl font-bold text-gray-800">Order #{{ $order->id }}</h1>
        @if($order->status === 'paid')
            <span class="px-3 py-1 text-sm rounded-full bg-green-100 text-green-700">Paid</span>
        @elseif($order->status === 'pending')
            <span class="px-3 py-1 text-sm rounded-full bg-yellow-100 text-yellow-700">Pending</span>
        @else
            <span class="px-3 py-1 text-sm rounded-full bg-red-100 text-red-700">{{ ucfirst($order->status) }}</span>
        @endif
    </div>

    <div class="bg-white rounded-xl shadow p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Order Details</h2>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <p class="text-sm text-gray-500">Content</p>
                <p class="font-medium text-gray-800">{{ $order->content->title ?? 'Deleted' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Amount</p>
                <p class="font-medium text-gray-800">{{ $order->formatted_amount }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Gateway</p>
                <p class="font-medium text-gray-800">{{ ucfirst($order->gateway ?? 'N/A') }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Transaction ID</p>
                <p class="font-medium text-gray-800">{{ $order->gateway_transaction_id ?? 'N/A' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Created At</p>
                <p class="font-medium text-gray-800">{{ $order->created_at->format('M d, Y H:i') }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Access Count</p>
                <p class="font-medium text-gray-800">{{ $order->access_count }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Customer Details</h2>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <p class="text-sm text-gray-500">Email</p>
                <p class="font-medium text-gray-800">{{ $order->email ?? 'N/A' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Telegram</p>
                <p class="font-medium text-gray-800">{{ $order->telegram_username ?? 'N/A' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Delivery Method</p>
                <p class="font-medium text-gray-800">{{ ucfirst($order->delivery_method) }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Delivery Status</p>
                <p class="font-medium text-gray-800">{{ $order->delivery_status }}</p>
            </div>
        </div>
    </div>

    @if($order->status === 'paid' && $order->access_token)
        <div class="bg-white rounded-xl shadow p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Access Token</h2>
            <div class="bg-gray-50 rounded-lg p-4 mb-4">
                <p class="text-sm text-gray-500 mb-1">Access URL</p>
                <p class="font-mono text-sm text-gray-800 break-all">{{ $order->access_url }}</p>
            </div>
            @if($order->token_expires_at)
                <p class="text-sm text-gray-600">
                    <i class="fas fa-clock mr-1"></i>
                    Expires: {{ $order->token_expires_at->format('M d, Y H:i') }} UTC
                </p>
            @else
                <p class="text-sm text-green-600">
                    <i class="fas fa-infinity mr-1"></i>
                    No expiration
                </p>
            @endif
        </div>

        <div class="flex gap-4">
            @if($order->email)
                <form action="/dashboard/orders/{{ $order->id }}/resend" method="POST">
                    @csrf
                    <input type="hidden" name="method" value="email">
                    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                        <i class="fas fa-envelope mr-2"></i> Resend Email
                    </button>
                </form>
            @endif
            @if($order->telegram_chat_id)
                <form action="/dashboard/orders/{{ $order->id }}/resend" method="POST">
                    @csrf
                    <input type="hidden" name="method" value="telegram">
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition">
                        <i class="fab fa-telegram mr-2"></i> Resend Telegram
                    </button>
                </form>
            @endif
        </div>
    @endif
</div>
@endsection
