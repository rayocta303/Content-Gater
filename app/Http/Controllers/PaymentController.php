<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Setting;
use App\Services\MidtransService;
use App\Services\PaypalService;
use App\Services\EmailService;
use App\Services\TelegramService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function success(Request $request, Order $order)
    {
        $locale = $request->session()->get('locale', 'en');
        
        return view('public.payment-success', [
            'order' => $order,
            'content' => $order->content,
            'siteName' => Setting::get('site_name', 'Donate to Unlock'),
            'locale' => $locale,
        ]);
    }

    public function midtransWebhook(Request $request)
    {
        $data = $request->all();
        
        Log::info('Midtrans webhook received', $data);

        $midtrans = new MidtransService();
        $order = $midtrans->handleNotification($data);

        if ($order && $order->status === 'paid') {
            $this->sendDelivery($order);
        }

        return response()->json(['status' => 'ok']);
    }

    public function paypalCapture(Request $request, Order $order)
    {
        $token = $request->get('token');
        
        if (!$token || $order->gateway_order_id !== $token) {
            return redirect('/donate/' . $order->content_id)->withErrors(['gateway' => 'Invalid payment']);
        }

        $paypal = new PaypalService();
        $success = $paypal->handleCapture($order, $token);

        if ($success) {
            $this->sendDelivery($order);
            return redirect('/payment/success/' . $order->id);
        }

        return redirect('/donate/' . $order->content_id)->withErrors(['gateway' => 'Payment failed']);
    }

    public function paypalWebhook(Request $request)
    {
        $data = $request->all();
        
        Log::info('PayPal webhook received', $data);

        return response()->json(['status' => 'ok']);
    }

    protected function sendDelivery(Order $order): void
    {
        $locale = 'en';
        
        if (in_array($order->delivery_method, ['email', 'both']) && $order->email) {
            $emailService = new EmailService();
            $emailService->updateMailConfig();
            $emailService->sendAccessLink($order, $locale);
        }

        if (in_array($order->delivery_method, ['telegram', 'both']) && $order->telegram_chat_id) {
            $telegramService = new TelegramService();
            $telegramService->sendAccessLink($order);
        }
    }
}
