<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\EmailService;
use App\Services\TelegramService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('content')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.orders.index', [
            'orders' => $orders,
        ]);
    }

    public function show(Order $order)
    {
        $order->load('content');
        
        return view('admin.orders.show', [
            'order' => $order,
        ]);
    }

    public function resend(Request $request, Order $order)
    {
        if ($order->status !== 'paid') {
            return back()->withErrors(['order' => 'Order is not paid']);
        }

        $method = $request->get('method', 'all');
        $success = false;

        if (in_array($method, ['email', 'all']) && $order->email) {
            $emailService = new EmailService();
            $emailService->updateMailConfig();
            if ($emailService->sendAccessLink($order)) {
                $success = true;
            }
        }

        if (in_array($method, ['telegram', 'all']) && $order->telegram_chat_id) {
            $telegramService = new TelegramService();
            if ($telegramService->sendAccessLink($order)) {
                $success = true;
            }
        }

        if ($success) {
            return back()->with('success', 'Access link resent successfully');
        }

        return back()->withErrors(['delivery' => 'Failed to resend access link']);
    }

    public function data()
    {
        $orders = Order::with('content')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($order) {
                return [
                    'id' => $order->id,
                    'content' => $order->content->title ?? 'Deleted',
                    'email' => $order->email ?? '-',
                    'telegram' => $order->telegram_username ?? '-',
                    'amount' => $order->formatted_amount,
                    'gateway' => ucfirst($order->gateway ?? '-'),
                    'status' => $order->status,
                    'delivery' => $order->delivery_status,
                    'created_at' => $order->created_at->format('Y-m-d H:i'),
                    'actions' => view('admin.orders.partials.actions', ['order' => $order])->render(),
                ];
            });

        return response()->json(['data' => $orders]);
    }
}
