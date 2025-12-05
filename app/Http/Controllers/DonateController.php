<?php

namespace App\Http\Controllers;

use App\Models\Content;
use App\Models\Order;
use App\Models\Setting;
use App\Services\MidtransService;
use App\Services\PaypalService;
use Illuminate\Http\Request;

class DonateController extends Controller
{
    public function show(Request $request, Content $content)
    {
        if (!$content->is_active) {
            abort(404);
        }

        $locale = $request->session()->get('locale', 'en');
        $midtrans = new MidtransService();
        $paypal = new PaypalService();

        return view('public.donate', [
            'content' => $content,
            'midtransConfigured' => $midtrans->isConfigured(),
            'paypalConfigured' => $paypal->isConfigured(),
            'siteName' => Setting::get('site_name', 'Donate to Unlock'),
            'locale' => $locale,
            'cancelled' => $request->get('cancelled', false),
        ]);
    }

    public function createOrder(Request $request, Content $content)
    {
        $request->validate([
            'email' => 'nullable|email',
            'telegram_username' => 'nullable|string|max:100',
            'delivery_method' => 'required|in:email,telegram,both',
            'gateway' => 'required|in:midtrans,paypal',
        ]);

        if ($request->delivery_method === 'email' && !$request->email) {
            return back()->withErrors(['email' => __('Email is required for email delivery')]);
        }

        if ($request->delivery_method === 'telegram' && !$request->telegram_username) {
            return back()->withErrors(['telegram_username' => __('Telegram username is required for Telegram delivery')]);
        }

        if ($request->delivery_method === 'both' && (!$request->email || !$request->telegram_username)) {
            return back()->withErrors(['email' => __('Both email and Telegram username are required')]);
        }

        $order = Order::create([
            'content_id' => $content->id,
            'amount' => $content->price,
            'currency' => $content->currency,
            'email' => $request->email,
            'telegram_username' => $request->telegram_username,
            'delivery_method' => $request->delivery_method,
            'status' => 'pending',
        ]);

        if ($request->gateway === 'midtrans') {
            return $this->processMidtrans($order);
        }

        return $this->processPaypal($order);
    }

    protected function processMidtrans(Order $order)
    {
        $midtrans = new MidtransService();
        $result = $midtrans->createTransaction($order);

        if (!$result) {
            $order->delete();
            return back()->withErrors(['gateway' => __('Payment gateway error. Please try again.')]);
        }

        return view('public.payment-redirect', [
            'snapToken' => $result['token'],
            'snapUrl' => $midtrans->getSnapUrl(),
            'clientKey' => $midtrans->getClientKey(),
            'order' => $order,
        ]);
    }

    protected function processPaypal(Order $order)
    {
        $paypal = new PaypalService();
        $result = $paypal->createOrder($order);

        if (!$result || !$result['approve_url']) {
            $order->delete();
            return back()->withErrors(['gateway' => __('Payment gateway error. Please try again.')]);
        }

        return redirect($result['approve_url']);
    }
}
