@extends('layouts.public')

@section('title', $locale === 'id' ? 'Akses Konten' : 'Access Content')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-12">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white p-6">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center">
                    <i class="fas fa-unlock text-2xl"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-bold">{{ $content->title }}</h1>
                    <p class="text-white/80">{{ $locale === 'id' ? 'Konten Tidak Terkunci' : 'Content Unlocked' }}</p>
                </div>
            </div>
        </div>

        <div class="p-6">
            @if($content->description)
                <p class="text-gray-600 mb-6">{{ $content->description }}</p>
            @endif

            <div class="bg-gray-50 rounded-lg p-6 mb-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <p class="text-sm text-gray-500">{{ $locale === 'id' ? 'Nama File' : 'File Name' }}</p>
                        <p class="font-medium text-gray-800">{{ basename($content->file_path) }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-500">{{ $locale === 'id' ? 'Ukuran' : 'Size' }}</p>
                        <p class="font-medium text-gray-800">{{ $content->file_size_formatted }}</p>
                    </div>
                </div>

                @if($order->token_expires_at)
                    <div class="mb-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg text-yellow-700 text-sm">
                        <i class="fas fa-clock mr-2"></i>
                        {{ $locale === 'id' ? 'Akses berlaku hingga: ' : 'Access valid until: ' }}
                        <strong>{{ $order->token_expires_at->format('M d, Y H:i') }} UTC</strong>
                    </div>
                @else
                    <div class="mb-4 p-3 bg-green-50 border border-green-200 rounded-lg text-green-700 text-sm">
                        <i class="fas fa-infinity mr-2"></i>
                        {{ $locale === 'id' ? 'Akses selamanya - tidak ada batas waktu' : 'Lifetime access - no expiration' }}
                    </div>
                @endif

                <div class="flex gap-4">
                    <a href="/access/{{ $order->access_token }}/download" class="flex-1 bg-indigo-600 text-white py-3 rounded-lg hover:bg-indigo-700 transition font-medium text-center">
                        <i class="fas fa-download mr-2"></i>
                        {{ $locale === 'id' ? 'Unduh File' : 'Download File' }}
                    </a>
                    
                    @if(str_starts_with($content->file_type ?? '', 'video/') || str_starts_with($content->file_type ?? '', 'audio/'))
                        <a href="/access/{{ $order->access_token }}/stream" target="_blank" class="flex-1 bg-purple-600 text-white py-3 rounded-lg hover:bg-purple-700 transition font-medium text-center">
                            <i class="fas fa-play mr-2"></i>
                            {{ $locale === 'id' ? 'Stream' : 'Stream' }}
                        </a>
                    @endif
                </div>
            </div>

            <p class="text-sm text-gray-500 text-center">
                <i class="fas fa-eye mr-1"></i>
                {{ $locale === 'id' ? 'Diakses ' . $order->access_count . ' kali' : 'Accessed ' . $order->access_count . ' times' }}
            </p>
        </div>
    </div>

    <div class="mt-6 text-center">
        <a href="/" class="text-indigo-600 hover:text-indigo-800">
            <i class="fas fa-arrow-left mr-2"></i>
            {{ $locale === 'id' ? 'Kembali ke Beranda' : 'Back to Home' }}
        </a>
    </div>
</div>
@endsection
