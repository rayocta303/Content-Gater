@extends('layouts.public')

@section('title', $locale === 'id' ? 'Akses Tidak Valid' : 'Invalid Access')

@section('content')
<div class="max-w-xl mx-auto px-4 py-16">
    <div class="bg-white rounded-xl shadow-lg p-8 text-center">
        <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-times text-4xl text-red-500"></i>
        </div>
        
        @if($reason === 'not_found')
            <h1 class="text-2xl font-bold text-gray-800 mb-2">
                {{ $locale === 'id' ? 'Link Tidak Ditemukan' : 'Link Not Found' }}
            </h1>
            <p class="text-gray-600 mb-6">
                {{ $locale === 'id' ? 'Link akses yang Anda gunakan tidak valid atau sudah tidak ada.' : 'The access link you used is invalid or no longer exists.' }}
            </p>
        @elseif($reason === 'expired')
            <h1 class="text-2xl font-bold text-gray-800 mb-2">
                {{ $locale === 'id' ? 'Link Sudah Kadaluarsa' : 'Link Expired' }}
            </h1>
            <p class="text-gray-600 mb-6">
                {{ $locale === 'id' ? 'Link akses Anda sudah kadaluarsa. Silakan lakukan donasi kembali untuk mendapatkan akses baru.' : 'Your access link has expired. Please donate again to get a new access link.' }}
            </p>
        @else
            <h1 class="text-2xl font-bold text-gray-800 mb-2">
                {{ $locale === 'id' ? 'Pembayaran Belum Selesai' : 'Payment Not Completed' }}
            </h1>
            <p class="text-gray-600 mb-6">
                {{ $locale === 'id' ? 'Pembayaran untuk konten ini belum dikonfirmasi.' : 'Payment for this content has not been confirmed yet.' }}
            </p>
        @endif

        <a href="/" class="inline-block bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition font-medium">
            <i class="fas fa-home mr-2"></i>
            {{ $locale === 'id' ? 'Kembali ke Beranda' : 'Back to Home' }}
        </a>
    </div>
</div>
@endsection
