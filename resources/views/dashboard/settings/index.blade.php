@extends('layouts.dashboard')

@section('title', 'Settings')

@section('content')
<h1 class="text-2xl font-bold text-gray-800 mb-6">Settings</h1>

@if($demoMode ?? false)
<div class="mb-6 p-4 bg-amber-50 border border-amber-200 rounded-xl flex items-center gap-3">
    <i class="fas fa-lock text-amber-600 text-xl"></i>
    <div>
        <p class="font-semibold text-amber-800">Demo Mode Active</p>
        <p class="text-sm text-amber-700">Settings cannot be modified in demo mode. All credentials are masked for security.</p>
    </div>
</div>
@endif

<div class="space-y-6">
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">General Settings</h2>
        <form action="/dashboard/settings/general" method="POST">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Site Name</label>
                    <input type="text" name="site_name" value="{{ $settings['site_name'] }}" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" required {{ ($demoMode ?? false) ? 'disabled' : '' }}>
                </div>
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Default Currency</label>
                    <select name="default_currency" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" {{ ($demoMode ?? false) ? 'disabled' : '' }}>
                        <option value="USD" {{ $settings['default_currency'] === 'USD' ? 'selected' : '' }}>USD</option>
                        <option value="IDR" {{ $settings['default_currency'] === 'IDR' ? 'selected' : '' }}>IDR</option>
                        <option value="EUR" {{ $settings['default_currency'] === 'EUR' ? 'selected' : '' }}>EUR</option>
                        <option value="GBP" {{ $settings['default_currency'] === 'GBP' ? 'selected' : '' }}>GBP</option>
                    </select>
                </div>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Site Description</label>
                <textarea name="site_description" rows="2" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" {{ ($demoMode ?? false) ? 'disabled' : '' }}>{{ $settings['site_description'] }}</textarea>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Default Expiry Type</label>
                    <select name="default_expiry_type" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" {{ ($demoMode ?? false) ? 'disabled' : '' }}>
                        <option value="none" {{ $settings['default_expiry_type'] === 'none' ? 'selected' : '' }}>No expiry</option>
                        <option value="24h" {{ $settings['default_expiry_type'] === '24h' ? 'selected' : '' }}>24 hours</option>
                        <option value="48h" {{ $settings['default_expiry_type'] === '48h' ? 'selected' : '' }}>48 hours</option>
                        <option value="72h" {{ $settings['default_expiry_type'] === '72h' ? 'selected' : '' }}>72 hours</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Platform Fee (%)</label>
                    <input type="number" name="platform_fee_percent" value="{{ $settings['platform_fee_percent'] }}" step="0.01" min="0" max="100" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" {{ ($demoMode ?? false) ? 'disabled' : '' }}>
                </div>
            </div>
            @if(!($demoMode ?? false))
            <button type="submit" class="bg-indigo-600 text-white px-5 py-2.5 rounded-lg hover:bg-indigo-700 transition font-medium">
                Save General Settings
            </button>
            @endif
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Payment Gateways</h2>
        <form action="/dashboard/settings/payment" method="POST">
            @csrf
            <div class="mb-6 pb-6 border-b border-gray-100">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="font-medium text-gray-700">Midtrans</h3>
                    @if($hasCredentials['midtrans_server_key'] ?? false)
                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">Configured</span>
                    @else
                        <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-600">Not configured</span>
                    @endif
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-600 text-sm mb-1">Server Key</label>
                        <input type="password" name="midtrans_server_key" value="" placeholder="{{ ($hasCredentials['midtrans_server_key'] ?? false) ? '••••••••••••' : 'SB-Mid-server-xxx' }}" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" {{ ($demoMode ?? false) ? 'disabled' : '' }}>
                        @if($hasCredentials['midtrans_server_key'] ?? false)
                            <p class="text-xs text-gray-500 mt-1">Leave empty to keep current value</p>
                        @endif
                    </div>
                    <div>
                        <label class="block text-gray-600 text-sm mb-1">Client Key</label>
                        <input type="password" name="midtrans_client_key" value="" placeholder="{{ ($hasCredentials['midtrans_client_key'] ?? false) ? '••••••••••••' : 'SB-Mid-client-xxx' }}" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" {{ ($demoMode ?? false) ? 'disabled' : '' }}>
                        @if($hasCredentials['midtrans_client_key'] ?? false)
                            <p class="text-xs text-gray-500 mt-1">Leave empty to keep current value</p>
                        @endif
                    </div>
                </div>
                <label class="flex items-center">
                    <input type="checkbox" name="midtrans_is_production" value="1" class="mr-2 rounded" {{ $settings['midtrans_is_production'] === '1' ? 'checked' : '' }} {{ ($demoMode ?? false) ? 'disabled' : '' }}>
                    <span class="text-gray-600 text-sm">Production Mode</span>
                </label>
            </div>

            <div class="mb-4">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="font-medium text-gray-700">PayPal</h3>
                    @if($hasCredentials['paypal_client_id'] ?? false)
                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">Configured</span>
                    @else
                        <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-600">Not configured</span>
                    @endif
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-600 text-sm mb-1">Client ID</label>
                        <input type="password" name="paypal_client_id" value="" placeholder="{{ ($hasCredentials['paypal_client_id'] ?? false) ? '••••••••••••' : 'Enter Client ID' }}" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" {{ ($demoMode ?? false) ? 'disabled' : '' }}>
                        @if($hasCredentials['paypal_client_id'] ?? false)
                            <p class="text-xs text-gray-500 mt-1">Leave empty to keep current value</p>
                        @endif
                    </div>
                    <div>
                        <label class="block text-gray-600 text-sm mb-1">Client Secret</label>
                        <input type="password" name="paypal_client_secret" value="" placeholder="{{ ($hasCredentials['paypal_client_secret'] ?? false) ? '••••••••••••' : 'Enter Client Secret' }}" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" {{ ($demoMode ?? false) ? 'disabled' : '' }}>
                        @if($hasCredentials['paypal_client_secret'] ?? false)
                            <p class="text-xs text-gray-500 mt-1">Leave empty to keep current value</p>
                        @endif
                    </div>
                </div>
                <label class="flex items-center">
                    <input type="checkbox" name="paypal_is_production" value="1" class="mr-2 rounded" {{ $settings['paypal_is_production'] === '1' ? 'checked' : '' }} {{ ($demoMode ?? false) ? 'disabled' : '' }}>
                    <span class="text-gray-600 text-sm">Production Mode</span>
                </label>
            </div>
            @if(!($demoMode ?? false))
            <button type="submit" class="bg-indigo-600 text-white px-5 py-2.5 rounded-lg hover:bg-indigo-700 transition font-medium">
                Save Payment Settings
            </button>
            @endif
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Email Settings (SMTP)</h2>
        <form action="/dashboard/settings/email" method="POST">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-600 text-sm mb-1">SMTP Host</label>
                    <input type="text" name="smtp_host" value="{{ $settings['smtp_host'] }}" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" placeholder="smtp.gmail.com" {{ ($demoMode ?? false) ? 'disabled' : '' }}>
                </div>
                <div>
                    <label class="block text-gray-600 text-sm mb-1">SMTP Port</label>
                    <input type="text" name="smtp_port" value="{{ $settings['smtp_port'] }}" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" placeholder="587" {{ ($demoMode ?? false) ? 'disabled' : '' }}>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-600 text-sm mb-1">Username</label>
                    <input type="text" name="smtp_username" value="{{ $settings['smtp_username'] }}" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" {{ ($demoMode ?? false) ? 'disabled' : '' }}>
                </div>
                <div>
                    <label class="block text-gray-600 text-sm mb-1">Password</label>
                    <input type="password" name="smtp_password" value="" placeholder="{{ ($hasCredentials['smtp_password'] ?? false) ? '••••••••••••' : 'Enter password' }}" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" {{ ($demoMode ?? false) ? 'disabled' : '' }}>
                    @if($hasCredentials['smtp_password'] ?? false)
                        <p class="text-xs text-gray-500 mt-1">Leave empty to keep current value</p>
                    @endif
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <div>
                    <label class="block text-gray-600 text-sm mb-1">Encryption</label>
                    <select name="smtp_encryption" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" {{ ($demoMode ?? false) ? 'disabled' : '' }}>
                        <option value="tls" {{ $settings['smtp_encryption'] === 'tls' ? 'selected' : '' }}>TLS</option>
                        <option value="ssl" {{ $settings['smtp_encryption'] === 'ssl' ? 'selected' : '' }}>SSL</option>
                        <option value="none" {{ $settings['smtp_encryption'] === 'none' ? 'selected' : '' }}>None</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-600 text-sm mb-1">From Email</label>
                    <input type="email" name="smtp_from_email" value="{{ $settings['smtp_from_email'] }}" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" placeholder="noreply@example.com" {{ ($demoMode ?? false) ? 'disabled' : '' }}>
                </div>
                <div>
                    <label class="block text-gray-600 text-sm mb-1">From Name</label>
                    <input type="text" name="smtp_from_name" value="{{ $settings['smtp_from_name'] }}" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" {{ ($demoMode ?? false) ? 'disabled' : '' }}>
                </div>
            </div>
            @if(!($demoMode ?? false))
            <button type="submit" class="bg-indigo-600 text-white px-5 py-2.5 rounded-lg hover:bg-indigo-700 transition font-medium">
                Save Email Settings
            </button>
            @endif
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Telegram Bot</h2>
        <form action="/dashboard/settings/telegram" method="POST">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-600 text-sm mb-1">Bot Token</label>
                    <input type="password" name="telegram_bot_token" value="" placeholder="{{ ($hasCredentials['telegram_bot_token'] ?? false) ? '••••••••••••' : '123456:ABC-DEF1234ghIkl-zyx57W2v1u123ew11' }}" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" {{ ($demoMode ?? false) ? 'disabled' : '' }}>
                    @if($hasCredentials['telegram_bot_token'] ?? false)
                        <p class="text-xs text-gray-500 mt-1">Leave empty to keep current value</p>
                    @endif
                </div>
                <div>
                    <label class="block text-gray-600 text-sm mb-1">Bot Username</label>
                    <input type="text" name="telegram_bot_username" value="{{ $settings['telegram_bot_username'] }}" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" placeholder="@YourBotUsername" {{ ($demoMode ?? false) ? 'disabled' : '' }}>
                </div>
            </div>
            <p class="text-sm text-gray-500 mb-4">
                <i class="fas fa-info-circle mr-1"></i>
                Create a bot via @BotFather on Telegram and paste the token here. Webhook will be set automatically.
            </p>
            @if(!($demoMode ?? false))
            <button type="submit" class="bg-indigo-600 text-white px-5 py-2.5 rounded-lg hover:bg-indigo-700 transition font-medium">
                Save Telegram Settings
            </button>
            @endif
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-2">Exchange Rates</h2>
        <p class="text-sm text-gray-500 mb-4">
            <i class="fas fa-info-circle mr-1"></i>
            Configure exchange rates for automatic currency conversion. Midtrans only accepts IDR, so non-IDR currencies will be converted using these rates.
        </p>
        <form action="/dashboard/settings/exchange-rates" method="POST">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <div>
                    <label class="block text-gray-600 text-sm mb-1">1 USD = IDR</label>
                    <input type="number" name="exchange_rate_usd_to_idr" value="{{ $settings['exchange_rate_usd_to_idr'] ?? '16000' }}" step="1" min="1" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" {{ ($demoMode ?? false) ? 'disabled' : '' }}>
                </div>
                <div>
                    <label class="block text-gray-600 text-sm mb-1">1 EUR = IDR</label>
                    <input type="number" name="exchange_rate_eur_to_idr" value="{{ $settings['exchange_rate_eur_to_idr'] ?? '17500' }}" step="1" min="1" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" {{ ($demoMode ?? false) ? 'disabled' : '' }}>
                </div>
                <div>
                    <label class="block text-gray-600 text-sm mb-1">1 GBP = IDR</label>
                    <input type="number" name="exchange_rate_gbp_to_idr" value="{{ $settings['exchange_rate_gbp_to_idr'] ?? '20000' }}" step="1" min="1" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" {{ ($demoMode ?? false) ? 'disabled' : '' }}>
                </div>
            </div>
            @if(!($demoMode ?? false))
            <button type="submit" class="bg-indigo-600 text-white px-5 py-2.5 rounded-lg hover:bg-indigo-700 transition font-medium">
                Save Exchange Rates
            </button>
            @endif
        </form>
    </div>
</div>
@endsection
