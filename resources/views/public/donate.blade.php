@extends('layouts.public')

@section('title', $locale === 'id' ? 'Donasi - ' . $content->title : 'Donate - ' . $content->title)

@section('content')
<div class="max-w-4xl mx-auto px-4 py-12">
    @if($cancelled)
        <div class="mb-6 p-4 bg-yellow-100 border border-yellow-400 text-yellow-700 rounded-lg">
            {{ $locale === 'id' ? 'Pembayaran dibatalkan. Silakan coba lagi.' : 'Payment cancelled. Please try again.' }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="md:flex">
            <div class="md:w-1/2 relative">
                @if($content->preview_path)
                    <img src="{{ Storage::url($content->preview_path) }}" class="w-full h-64 md:h-full object-cover blur-preview" alt="Preview">
                @else
                    <div class="w-full h-64 md:h-full flex items-center justify-center bg-gradient-to-br from-indigo-500 to-purple-600">
                        <i class="fas fa-lock text-6xl text-white/50"></i>
                    </div>
                @endif
                <div class="absolute inset-0 bg-black/50 flex items-center justify-center">
                    <div class="text-center text-white">
                        <i class="fas fa-lock text-5xl mb-3"></i>
                        <p class="text-lg font-medium">{{ $locale === 'id' ? 'Konten Terkunci' : 'Content Locked' }}</p>
                    </div>
                </div>
            </div>

            <div class="md:w-1/2 p-8">
                <h1 class="text-2xl font-bold text-gray-800 mb-2">{{ $content->title }}</h1>
                @if($content->description)
                    <p class="text-gray-600 mb-6">{{ $content->description }}</p>
                @endif

                <div class="bg-indigo-50 rounded-lg p-4 mb-6">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">{{ $locale === 'id' ? 'Jumlah Donasi' : 'Donation Amount' }}</span>
                        <span class="text-3xl font-bold text-indigo-600">{{ $content->formatted_price }}</span>
                    </div>
                    @if($content->expiry_type !== 'none')
                        <p class="text-sm text-gray-500 mt-2">
                            <i class="fas fa-clock mr-1"></i>
                            {{ $locale === 'id' ? 'Akses berlaku ' . $content->expiry_hours . ' jam' : 'Access valid for ' . $content->expiry_hours . ' hours' }}
                        </p>
                    @else
                        <p class="text-sm text-green-600 mt-2">
                            <i class="fas fa-infinity mr-1"></i>
                            {{ $locale === 'id' ? 'Akses selamanya' : 'Lifetime access' }}
                        </p>
                    @endif
                </div>

                <form action="/donate/{{ $content->id }}" method="POST" id="donateForm">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-2">
                            {{ $locale === 'id' ? 'Metode Pengiriman Link' : 'Link Delivery Method' }}
                        </label>
                        <div class="flex gap-4">
                            <label class="flex items-center">
                                <input type="radio" name="delivery_method" value="email" class="mr-2" checked onchange="toggleDelivery()">
                                <span>Email</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="delivery_method" value="telegram" class="mr-2" onchange="toggleDelivery()">
                                <span>Telegram</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="delivery_method" value="both" class="mr-2" onchange="toggleDelivery()">
                                <span>{{ $locale === 'id' ? 'Keduanya' : 'Both' }}</span>
                            </label>
                        </div>
                    </div>

                    <div class="mb-4" id="emailField">
                        <label class="block text-gray-700 font-medium mb-2">Email</label>
                        <input type="email" name="email" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" placeholder="{{ $locale === 'id' ? 'email@contoh.com' : 'email@example.com' }}">
                    </div>

                    <div class="mb-6 hidden" id="telegramField">
                        <label class="block text-gray-700 font-medium mb-2">Telegram Username</label>
                        <input type="text" name="telegram_username" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" placeholder="@username">
                        <p class="text-sm text-gray-500 mt-1">
                            {{ $locale === 'id' ? 'Pastikan Anda sudah memulai chat dengan bot kami di Telegram' : 'Make sure you have started a chat with our bot on Telegram' }}
                        </p>
                    </div>

                    @if($midtransConfigured || $paypalConfigured)
                        <div class="mb-6">
                            <label class="block text-gray-700 font-medium mb-2">
                                {{ $locale === 'id' ? 'Metode Pembayaran' : 'Payment Method' }}
                            </label>
                            <div class="grid grid-cols-2 gap-4">
                                @if($midtransConfigured)
                                    <label class="border rounded-lg p-4 cursor-pointer hover:border-indigo-500 transition flex items-center gap-3">
                                        <input type="radio" name="gateway" value="midtrans" class="text-indigo-600" checked>
                                        <span class="font-medium">Midtrans</span>
                                    </label>
                                @endif
                                @if($paypalConfigured)
                                    <label class="border rounded-lg p-4 cursor-pointer hover:border-indigo-500 transition flex items-center gap-3">
                                        <input type="radio" name="gateway" value="paypal" class="text-indigo-600" {{ !$midtransConfigured ? 'checked' : '' }}>
                                        <span class="font-medium">PayPal</span>
                                    </label>
                                @endif
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-indigo-600 text-white py-3 rounded-lg hover:bg-indigo-700 transition font-semibold text-lg">
                            <i class="fas fa-gift mr-2"></i>
                            {{ $locale === 'id' ? 'Lanjutkan Donasi' : 'Proceed to Donate' }}
                        </button>
                    @else
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 text-yellow-700">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            {{ $locale === 'id' ? 'Pembayaran belum dikonfigurasi' : 'Payment not configured yet' }}
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>

    <div class="mt-6 text-center">
        <a href="/" class="text-indigo-600 hover:text-indigo-800">
            <i class="fas fa-arrow-left mr-2"></i>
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
