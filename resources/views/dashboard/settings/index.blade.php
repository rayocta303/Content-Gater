@extends('layouts.dashboard')

@section('title', 'Settings')

@section('content')
<h1 class="text-2xl font-bold text-gray-800 mb-6">Settings</h1>

<div class="space-y-6">
    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">General Settings</h2>
        <form action="/dashboard/settings/general" method="POST">
            @csrf
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Site Name</label>
                    <input type="text" name="site_name" value="{{ $settings['site_name'] }}" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500" required>
                </div>
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Default Currency</label>
                    <select name="default_currency" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500">
                        <option value="USD" {{ $settings['default_currency'] === 'USD' ? 'selected' : '' }}>USD</option>
                        <option value="IDR" {{ $settings['default_currency'] === 'IDR' ? 'selected' : '' }}>IDR</option>
                        <option value="EUR" {{ $settings['default_currency'] === 'EUR' ? 'selected' : '' }}>EUR</option>
                        <option value="GBP" {{ $settings['default_currency'] === 'GBP' ? 'selected' : '' }}>GBP</option>
                    </select>
                </div>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Site Description</label>
                <textarea name="site_description" rows="2" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500">{{ $settings['site_description'] }}</textarea>
            </div>
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Default Expiry Type</label>
                    <select name="default_expiry_type" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500">
                        <option value="none" {{ $settings['default_expiry_type'] === 'none' ? 'selected' : '' }}>No expiry</option>
                        <option value="24h" {{ $settings['default_expiry_type'] === '24h' ? 'selected' : '' }}>24 hours</option>
                        <option value="48h" {{ $settings['default_expiry_type'] === '48h' ? 'selected' : '' }}>48 hours</option>
                        <option value="72h" {{ $settings['default_expiry_type'] === '72h' ? 'selected' : '' }}>72 hours</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Platform Fee (%)</label>
                    <input type="number" name="platform_fee_percent" value="{{ $settings['platform_fee_percent'] }}" step="0.01" min="0" max="100" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                Save General Settings
            </button>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Payment Gateways</h2>
        <form action="/dashboard/settings/payment" method="POST">
            @csrf
            <div class="mb-6 pb-6 border-b">
                <h3 class="font-medium text-gray-700 mb-3">Midtrans</h3>
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-600 text-sm mb-1">Server Key</label>
                        <input type="password" name="midtrans_server_key" value="{{ $settings['midtrans_server_key'] }}" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500" placeholder="SB-Mid-server-xxx">
                    </div>
                    <div>
                        <label class="block text-gray-600 text-sm mb-1">Client Key</label>
                        <input type="text" name="midtrans_client_key" value="{{ $settings['midtrans_client_key'] }}" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500" placeholder="SB-Mid-client-xxx">
                    </div>
                </div>
                <label class="flex items-center">
                    <input type="checkbox" name="midtrans_is_production" value="1" class="mr-2" {{ $settings['midtrans_is_production'] === '1' ? 'checked' : '' }}>
                    <span class="text-gray-600 text-sm">Production Mode</span>
                </label>
            </div>

            <div class="mb-4">
                <h3 class="font-medium text-gray-700 mb-3">PayPal</h3>
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-600 text-sm mb-1">Client ID</label>
                        <input type="text" name="paypal_client_id" value="{{ $settings['paypal_client_id'] }}" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-gray-600 text-sm mb-1">Client Secret</label>
                        <input type="password" name="paypal_client_secret" value="{{ $settings['paypal_client_secret'] }}" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>
                <label class="flex items-center">
                    <input type="checkbox" name="paypal_is_production" value="1" class="mr-2" {{ $settings['paypal_is_production'] === '1' ? 'checked' : '' }}>
                    <span class="text-gray-600 text-sm">Production Mode</span>
                </label>
            </div>
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                Save Payment Settings
            </button>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Email Settings (SMTP)</h2>
        <form action="/dashboard/settings/email" method="POST">
            @csrf
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-600 text-sm mb-1">SMTP Host</label>
                    <input type="text" name="smtp_host" value="{{ $settings['smtp_host'] }}" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500" placeholder="smtp.gmail.com">
                </div>
                <div>
                    <label class="block text-gray-600 text-sm mb-1">SMTP Port</label>
                    <input type="text" name="smtp_port" value="{{ $settings['smtp_port'] }}" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500" placeholder="587">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-600 text-sm mb-1">Username</label>
                    <input type="text" name="smtp_username" value="{{ $settings['smtp_username'] }}" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-gray-600 text-sm mb-1">Password</label>
                    <input type="password" name="smtp_password" value="{{ $settings['smtp_password'] }}" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>
            <div class="grid grid-cols-3 gap-4 mb-4">
                <div>
                    <label class="block text-gray-600 text-sm mb-1">Encryption</label>
                    <select name="smtp_encryption" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500">
                        <option value="tls" {{ $settings['smtp_encryption'] === 'tls' ? 'selected' : '' }}>TLS</option>
                        <option value="ssl" {{ $settings['smtp_encryption'] === 'ssl' ? 'selected' : '' }}>SSL</option>
                        <option value="none" {{ $settings['smtp_encryption'] === 'none' ? 'selected' : '' }}>None</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-600 text-sm mb-1">From Email</label>
                    <input type="email" name="smtp_from_email" value="{{ $settings['smtp_from_email'] }}" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500" placeholder="noreply@example.com">
                </div>
                <div>
                    <label class="block text-gray-600 text-sm mb-1">From Name</label>
                    <input type="text" name="smtp_from_name" value="{{ $settings['smtp_from_name'] }}" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                Save Email Settings
            </button>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Telegram Bot</h2>
        <form action="/dashboard/settings/telegram" method="POST">
            @csrf
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-600 text-sm mb-1">Bot Token</label>
                    <input type="password" name="telegram_bot_token" value="{{ $settings['telegram_bot_token'] }}" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500" placeholder="123456:ABC-DEF1234ghIkl-zyx57W2v1u123ew11">
                </div>
                <div>
                    <label class="block text-gray-600 text-sm mb-1">Bot Username</label>
                    <input type="text" name="telegram_bot_username" value="{{ $settings['telegram_bot_username'] }}" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500" placeholder="@YourBotUsername">
                </div>
            </div>
            <p class="text-sm text-gray-500 mb-4">
                <i class="fas fa-info-circle mr-1"></i>
                Create a bot via @BotFather on Telegram and paste the token here. Webhook will be set automatically.
            </p>
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                Save Telegram Settings
            </button>
        </form>
    </div>
</div>
@endsection
