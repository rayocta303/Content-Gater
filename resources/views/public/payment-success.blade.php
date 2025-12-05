@extends('layouts.public')

@section('title', $locale === 'id' ? 'Pembayaran Berhasil' : 'Payment Successful')

@section('content')
<div class="max-w-xl mx-auto px-4 py-16">
    <div class="bg-white rounded-xl shadow-lg p-8 text-center">
        <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-check text-4xl text-green-500"></i>
        </div>
        
        <h1 class="text-2xl font-bold text-gray-800 mb-2">
            {{ $locale === 'id' ? 'Pembayaran Berhasil!' : 'Payment Successful!' }}
        </h1>
        
        <p class="text-gray-600 mb-6">
            {{ $locale === 'id' ? 'Terima kasih atas donasi Anda.' : 'Thank you for your donation.' }}
        </p>

        <div class="bg-gray-50 rounded-lg p-4 mb-6 text-left">
            <p class="text-sm text-gray-500 mb-1">{{ $locale === 'id' ? 'Konten' : 'Content' }}</p>
            <p class="font-semibold text-gray-800">{{ $content->title }}</p>
            <p class="text-sm text-gray-500 mt-3 mb-1">{{ $locale === 'id' ? 'Jumlah' : 'Amount' }}</p>
            <p class="font-semibold text-gray-800">{{ $order->formatted_amount }}</p>
        </div>

        @if($order->status === 'paid')
            <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
                <p class="text-green-700">
                    <i class="fas fa-envelope mr-2"></i>
                    @if($order->delivery_method === 'both')
                        {{ $locale === 'id' ? 'Link akses telah dikirim ke email dan Telegram Anda.' : 'Access link has been sent to your email and Telegram.' }}
                    @elseif($order->delivery_method === 'telegram')
                        {{ $locale === 'id' ? 'Link akses telah dikirim ke Telegram Anda.' : 'Access link has been sent to your Telegram.' }}
                    @else
                        {{ $locale === 'id' ? 'Link akses telah dikirim ke email Anda.' : 'Access link has been sent to your email.' }}
                    @endif
                </p>
            </div>
        @else
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                <p class="text-yellow-700">
                    <i class="fas fa-clock mr-2"></i>
                    {{ $locale === 'id' ? 'Pembayaran sedang diproses. Link akses akan dikirim setelah konfirmasi.' : 'Payment is being processed. Access link will be sent after confirmation.' }}
                </p>
            </div>
        @endif

        <a href="/" class="inline-block bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition font-medium">
            <i class="fas fa-home mr-2"></i>
            {{ $locale === 'id' ? 'Kembali ke Beranda' : 'Back to Home' }}
        </a>
    </div>
</div>
@endsection
