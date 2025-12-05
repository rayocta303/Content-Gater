@extends('layouts.public')

@section('title', $locale === 'id' ? 'Donasi - ' . $content->title : 'Donate - ' . $content->title)

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    @if($cancelled)
        <div class="mb-6 p-4 bg-yellow-100 dark:bg-yellow-900/30 border border-yellow-400 dark:border-yellow-600 text-yellow-700 dark:text-yellow-300 rounded-xl flex items-center gap-3">
            <i class="fas fa-exclamation-circle text-lg"></i>
            {{ $locale === 'id' ? 'Pembayaran dibatalkan. Silakan coba lagi.' : 'Payment cancelled. Please try again.' }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 p-4 bg-red-100 dark:bg-red-900/30 border border-red-400 dark:border-red-600 text-red-700 dark:text-red-300 rounded-xl">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden border border-gray-100 dark:border-gray-700">
        <div class="lg:flex">
            <div class="lg:w-5/12 relative">
                @if($content->preview_path)
                    <img src="{{ Storage::url($content->preview_path) }}" class="w-full h-72 lg:h-full object-cover blur-preview" alt="Preview">
                @else
                    <div class="w-full h-72 lg:h-full flex items-center justify-center bg-gradient-to-br from-primary-500 to-purple-600">
                        <i class="fas fa-file-alt text-7xl text-white/30"></i>
                    </div>
                @endif
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/40 to-black/20 flex items-center justify-center">
                    <div class="text-center text-white">
                        <div class="w-20 h-20 mx-auto mb-4 rounded-2xl bg-white/20 glass-effect flex items-center justify-center">
                            <i class="fas fa-lock text-3xl"></i>
                        </div>
                        <p class="text-xl font-semibold">{{ $locale === 'id' ? 'Konten Terkunci' : 'Content Locked' }}</p>
                    </div>
                </div>
            </div>

            <div class="lg:w-7/12 p-8 lg:p-10">
                <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 dark:text-white mb-3">{{ $content->title }}</h1>
                @if($content->description)
                    <p class="text-gray-600 dark:text-gray-400 mb-6 leading-relaxed">{{ $content->description }}</p>
                @endif

                <div class="bg-gradient-to-r from-primary-50 to-purple-50 dark:from-primary-900/20 dark:to-purple-900/20 rounded-xl p-5 mb-8 border border-primary-100 dark:border-primary-800">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600 dark:text-gray-400 font-medium">{{ $locale === 'id' ? 'Jumlah Donasi' : 'Donation Amount' }}</span>
                        <span class="text-3xl font-bold bg-gradient-to-r from-primary-600 to-purple-600 bg-clip-text text-transparent">{{ $content->formatted_price }}</span>
                    </div>
                    @if($content->expiry_type !== 'none')
                        <div class="mt-3 pt-3 border-t border-primary-100 dark:border-primary-800">
                            <p class="text-sm text-gray-500 dark:text-gray-400 flex items-center gap-2">
                                <i class="fas fa-clock text-primary-500"></i>
                                {{ $locale === 'id' ? 'Akses berlaku ' . $content->expiry_hours . ' jam setelah pembayaran' : 'Access valid for ' . $content->expiry_hours . ' hours after payment' }}
                            </p>
                        </div>
                    @else
                        <div class="mt-3 pt-3 border-t border-primary-100 dark:border-primary-800">
                            <p class="text-sm text-green-600 dark:text-green-400 flex items-center gap-2">
                                <i class="fas fa-infinity"></i>
                                {{ $locale === 'id' ? 'Akses selamanya tanpa batas waktu' : 'Lifetime access with no time limit' }}
                            </p>
                        </div>
                    @endif
                </div>

                <form action="/donate/{{ $content->id }}" method="POST" id="donateForm">
                    @csrf
                    
                    <div class="mb-6">
                        <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-3">
                            {{ $locale === 'id' ? 'Metode Pengiriman Link' : 'Link Delivery Method' }}
                        </label>
                        <div class="grid grid-cols-3 gap-3">
                            <label class="relative cursor-pointer">
                                <input type="radio" name="delivery_method" value="email" class="peer sr-only" checked onchange="toggleDelivery()">
                                <div class="p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600 peer-checked:border-primary-500 peer-checked:bg-primary-50 dark:peer-checked:bg-primary-900/20 transition-all text-center">
                                    <i class="fas fa-envelope text-xl mb-2 text-gray-400 peer-checked:text-primary-600"></i>
                                    <p class="text-sm font-medium text-gray-700 dark:text-gray-300">Email</p>
                                </div>
                            </label>
                            <label class="relative cursor-pointer">
                                <input type="radio" name="delivery_method" value="telegram" class="peer sr-only" onchange="toggleDelivery()">
                                <div class="p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600 peer-checked:border-primary-500 peer-checked:bg-primary-50 dark:peer-checked:bg-primary-900/20 transition-all text-center">
                                    <i class="fab fa-telegram text-xl mb-2 text-gray-400 peer-checked:text-primary-600"></i>
                                    <p class="text-sm font-medium text-gray-700 dark:text-gray-300">Telegram</p>
                                </div>
                            </label>
                            <label class="relative cursor-pointer">
                                <input type="radio" name="delivery_method" value="both" class="peer sr-only" onchange="toggleDelivery()">
                                <div class="p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600 peer-checked:border-primary-500 peer-checked:bg-primary-50 dark:peer-checked:bg-primary-900/20 transition-all text-center">
                                    <i class="fas fa-layer-group text-xl mb-2 text-gray-400 peer-checked:text-primary-600"></i>
                                    <p class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ $locale === 'id' ? 'Keduanya' : 'Both' }}</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="mb-5" id="emailField">
                        <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Email</label>
                        <div class="relative">
                            <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <input type="email" name="email" class="w-full border border-gray-200 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-xl pl-11 pr-4 py-3 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all" placeholder="{{ $locale === 'id' ? 'email@contoh.com' : 'email@example.com' }}">
                        </div>
                    </div>

                    <div class="mb-6 hidden" id="telegramField">
                        <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Telegram Username</label>
                        <div class="relative">
                            <i class="fab fa-telegram absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <input type="text" name="telegram_username" class="w-full border border-gray-200 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-xl pl-11 pr-4 py-3 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all" placeholder="@username">
                        </div>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-2 flex items-center gap-2">
                            <i class="fas fa-info-circle"></i>
                            {{ $locale === 'id' ? 'Pastikan Anda sudah memulai chat dengan bot kami di Telegram' : 'Make sure you have started a chat with our bot on Telegram' }}
                        </p>
                    </div>

                    @if($midtransConfigured || $paypalConfigured)
                        <div class="mb-8">
                            <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-3">
                                {{ $locale === 'id' ? 'Metode Pembayaran' : 'Payment Method' }}
                            </label>
                            <div class="grid grid-cols-2 gap-4">
                                @if($midtransConfigured)
                                    <label class="relative cursor-pointer group">
                                        <input type="radio" name="gateway" value="midtrans" class="peer sr-only" checked>
                                        <div class="border-2 border-gray-200 dark:border-gray-600 rounded-xl p-5 cursor-pointer peer-checked:border-primary-500 peer-checked:bg-primary-50 dark:peer-checked:bg-primary-900/20 transition-all flex items-center gap-4">
                                            <div class="w-12 h-12 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center">
                                                <i class="fas fa-credit-card text-xl text-blue-600"></i>
                                            </div>
                                            <div>
                                                <p class="font-semibold text-gray-900 dark:text-white">Midtrans</p>
                                                <p class="text-xs text-gray-500 dark:text-gray-400">Bank, E-Wallet, QRIS</p>
                                            </div>
                                        </div>
                                    </label>
                                @endif
                                @if($paypalConfigured)
                                    <label class="relative cursor-pointer group">
                                        <input type="radio" name="gateway" value="paypal" class="peer sr-only" {{ !$midtransConfigured ? 'checked' : '' }}>
                                        <div class="border-2 border-gray-200 dark:border-gray-600 rounded-xl p-5 cursor-pointer peer-checked:border-primary-500 peer-checked:bg-primary-50 dark:peer-checked:bg-primary-900/20 transition-all flex items-center gap-4">
                                            <div class="w-12 h-12 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center">
                                                <i class="fab fa-paypal text-xl text-blue-600"></i>
                                            </div>
                                            <div>
                                                <p class="font-semibold text-gray-900 dark:text-white">PayPal</p>
                                                <p class="text-xs text-gray-500 dark:text-gray-400">Card, PayPal Balance</p>
                                            </div>
                                        </div>
                                    </label>
                                @endif
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-gradient-to-r from-primary-600 to-purple-600 hover:from-primary-700 hover:to-purple-700 text-white py-4 rounded-xl transition-all font-semibold text-lg shadow-lg shadow-primary-600/25 hover:shadow-primary-600/40 flex items-center justify-center gap-2">
                            <i class="fas fa-unlock"></i>
                            {{ $locale === 'id' ? 'Lanjutkan Donasi' : 'Proceed to Donate' }}
                        </button>
                    @else
                        <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-700 rounded-xl p-5 text-yellow-700 dark:text-yellow-300 flex items-center gap-3">
                            <i class="fas fa-exclamation-triangle text-xl"></i>
                            <span>{{ $locale === 'id' ? 'Pembayaran belum dikonfigurasi' : 'Payment not configured yet' }}</span>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>

    <div class="mt-8 text-center">
        <a href="/" class="inline-flex items-center gap-2 text-primary-600 dark:text-primary-400 hover:text-primary-800 dark:hover:text-primary-300 font-medium transition-colors">
            <i class="fas fa-arrow-left"></i>
            {{ $locale === 'id' ? 'Kembali ke Beranda' : 'Back to Home' }}
        </a>
    </div>
</div>

@push('scripts')
<script>
function toggleDelivery() {
    const method = document.querySelector('input[name="delivery_method"]:checked').value;
    const emailField = document.getElementById('emailField');
    const telegramField = document.getElementById('telegramField');
    
    if (method === 'email') {
        emailField.classList.remove('hidden');
        telegramField.classList.add('hidden');
    } else if (method === 'telegram') {
        emailField.classList.add('hidden');
        telegramField.classList.remove('hidden');
    } else {
        emailField.classList.remove('hidden');
        telegramField.classList.remove('hidden');
    }
}
</script>
@endpush
@endsection
