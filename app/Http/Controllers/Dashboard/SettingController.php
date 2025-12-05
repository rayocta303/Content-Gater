<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\TelegramService;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $defaults = Setting::getDefaults();
        $settings = [];
        
        foreach ($defaults as $key => $default) {
            $settings[$key] = Setting::get($key, $default);
        }

        return view('dashboard.settings.index', [
            'settings' => $settings,
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'site_name' => 'required|string|max:255',
            'site_description' => 'nullable|string|max:500',
            'default_currency' => 'required|in:USD,IDR,EUR,GBP',
            'default_expiry_type' => 'required|in:none,24h,48h,72h',
            'platform_fee_percent' => 'nullable|numeric|min:0|max:100',
        ]);

        $settings = $request->only([
            'site_name',
            'site_description',
            'default_currency',
            'default_expiry_type',
            'platform_fee_percent',
        ]);

        Setting::setMany($settings, 'general');

        return back()->with('success', 'General settings updated');
    }

    public function updatePayment(Request $request)
    {
        $settings = $request->only([
            'midtrans_server_key',
            'midtrans_client_key',
            'midtrans_is_production',
            'paypal_client_id',
            'paypal_client_secret',
            'paypal_is_production',
        ]);

        $settings['midtrans_is_production'] = $request->boolean('midtrans_is_production') ? '1' : '0';
        $settings['paypal_is_production'] = $request->boolean('paypal_is_production') ? '1' : '0';

        Setting::setMany($settings, 'payment');

        return back()->with('success', 'Payment settings updated');
    }

    public function updateEmail(Request $request)
    {
        $request->validate([
            'smtp_host' => 'nullable|string',
            'smtp_port' => 'nullable|string',
            'smtp_username' => 'nullable|string',
            'smtp_encryption' => 'nullable|in:tls,ssl,none',
            'smtp_from_email' => 'nullable|email',
            'smtp_from_name' => 'nullable|string',
        ]);

        $settings = $request->only([
            'smtp_host',
            'smtp_port',
            'smtp_username',
            'smtp_password',
            'smtp_encryption',
            'smtp_from_email',
            'smtp_from_name',
        ]);

        Setting::setMany($settings, 'email');

        return back()->with('success', 'Email settings updated');
    }

    public function updateTelegram(Request $request)
    {
        $settings = $request->only([
            'telegram_bot_token',
            'telegram_bot_username',
        ]);

        Setting::setMany($settings, 'telegram');

        if ($request->filled('telegram_bot_token')) {
            $telegram = new TelegramService();
            $webhookUrl = url('/webhook/telegram');
            $telegram->setWebhook($webhookUrl);
        }

        return back()->with('success', 'Telegram settings updated');
    }

    public function testEmail(Request $request)
    {
        $request->validate([
            'test_email' => 'required|email',
        ]);

        try {
            $emailService = new \App\Services\EmailService();
            $emailService->updateMailConfig();
            
            \Illuminate\Support\Facades\Mail::raw('This is a test email from your Donate platform.', function ($message) use ($request) {
                $message->to($request->test_email)
                    ->subject('Test Email - Donate Platform');
            });

            return back()->with('success', 'Test email sent successfully to ' . $request->test_email);
        } catch (\Exception $e) {
            return back()->withErrors(['email' => 'Failed to send test email: ' . $e->getMessage()]);
        }
    }

    public function testTelegram(Request $request)
    {
        $request->validate([
            'test_chat_id' => 'required|string',
        ]);

        try {
            $telegram = new TelegramService();
            $result = $telegram->sendMessage($request->test_chat_id, "This is a test message from your Donate platform.");

            if ($result) {
                return back()->with('success', 'Test message sent successfully');
            }
            
            return back()->withErrors(['telegram' => 'Failed to send test message']);
        } catch (\Exception $e) {
            return back()->withErrors(['telegram' => 'Failed to send test message: ' . $e->getMessage()]);
        }
    }
}
