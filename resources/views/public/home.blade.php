@extends('layouts.public')

@section('title', $siteName)

@section('content')
<div class="gradient-hero py-20 lg:py-28 text-white relative overflow-hidden">
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-white/10 rounded-full blur-3xl float-animation"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-white/10 rounded-full blur-3xl float-animation" style="animation-delay: 1.5s;"></div>
    </div>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <div class="inline-flex items-center gap-2 bg-white/10 glass-effect rounded-full px-4 py-2 mb-6">
            <i class="fas fa-sparkles text-yellow-300"></i>
            <span class="text-sm font-medium">{{ $locale === 'id' ? 'Konten Premium Tersedia' : 'Premium Content Available' }}</span>
        </div>
        <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6 leading-tight">{{ $siteName }}</h1>
        <p class="text-xl md:text-2xl opacity-90 max-w-2xl mx-auto leading-relaxed">{{ $siteDescription }}</p>
        <div class="mt-10 flex flex-col sm:flex-row gap-4 justify-center">
            <a href="#contents" class="inline-flex items-center justify-center gap-2 bg-white text-primary-600 px-8 py-4 rounded-xl font-semibold hover:bg-gray-100 transition-all shadow-lg hover:shadow-xl">
                <i class="fas fa-gift"></i>
                {{ $locale === 'id' ? 'Lihat Konten' : 'Browse Content' }}
            </a>
        </div>
    </div>
</div>

<div id="contents" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20">
    <div class="text-center mb-12">
        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-4">
            {{ $locale === 'id' ? 'Konten Tersedia' : 'Available Content' }}
        </h2>
        <p class="text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
            {{ $locale === 'id' ? 'Donasi untuk membuka akses ke konten premium berikut' : 'Donate to unlock access to the following premium content' }}
        </p>
    </div>

    @if($contents->isEmpty())
        <div class="text-center py-20">
            <div class="w-24 h-24 mx-auto mb-6 rounded-2xl bg-gray-100 dark:bg-gray-800 flex items-center justify-center">
                <i class="fas fa-box-open text-4xl text-gray-400 dark:text-gray-500"></i>
            </div>
            <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-200 mb-2">
                {{ $locale === 'id' ? 'Belum Ada Konten' : 'No Content Yet' }}
            </h3>
            <p class="text-gray-500 dark:text-gray-400">
                {{ $locale === 'id' ? 'Konten akan segera tersedia' : 'Content will be available soon' }}
            </p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($contents as $content)
                <div class="group bg-white dark:bg-gray-800 rounded-2xl shadow-sm hover:shadow-xl border border-gray-100 dark:border-gray-700 overflow-hidden card-hover">
                    <div class="relative h-52 bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-700 dark:to-gray-800 overflow-hidden">
                        @if($content->preview_path)
                            <img src="{{ Storage::url($content->preview_path) }}" class="w-full h-full object-cover blur-preview transform group-hover:scale-105 transition-transform duration-500" alt="Preview">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-primary-500 to-purple-600">
                                <i class="fas fa-file-alt text-5xl text-white/30"></i>
                            </div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent flex items-center justify-center">
                            <div class="w-16 h-16 rounded-2xl bg-white/20 glass-effect flex items-center justify-center group-hover:scale-110 transition-transform">
                                <i class="fas fa-lock text-2xl text-white"></i>
                            </div>
                        </div>
                        @if($content->expiry_type !== 'none')
                            <div class="absolute top-4 right-4 bg-black/50 glass-effect text-white text-xs font-medium px-3 py-1.5 rounded-lg">
                                <i class="fas fa-clock mr-1"></i> {{ $content->expiry_hours }}h {{ $locale === 'id' ? 'akses' : 'access' }}
                            </div>
                        @endif
                    </div>
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2 line-clamp-1">{{ $content->title }}</h3>
                        @if($content->description)
                            <p class="text-gray-600 dark:text-gray-400 text-sm mb-5 line-clamp-2 leading-relaxed">{{ Str::limit($content->description, 100) }}</p>
                        @else
                            <div class="mb-5"></div>
                        @endif
                        <div class="flex items-center justify-between pt-4 border-t border-gray-100 dark:border-gray-700">
                            <div>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mb-0.5">{{ $locale === 'id' ? 'Harga' : 'Price' }}</p>
                                <span class="text-2xl font-bold bg-gradient-to-r from-primary-600 to-purple-600 bg-clip-text text-transparent">{{ $content->formatted_price }}</span>
                            </div>
                            <a href="/donate/{{ $content->id }}" class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white px-5 py-3 rounded-xl font-medium transition-all shadow-lg shadow-primary-600/25 hover:shadow-primary-600/40">
                                <i class="fas fa-unlock"></i>
                                <span class="hidden sm:inline">{{ $locale === 'id' ? 'Unlock' : 'Unlock' }}</span>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if($contents->hasPages())
            <div class="mt-12 flex justify-center">
                {{ $contents->links() }}
            </div>
        @endif
    @endif
</div>

<div class="bg-gray-100 dark:bg-gray-800/50 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900 dark:text-white mb-4">
                {{ $locale === 'id' ? 'Cara Kerjanya' : 'How It Works' }}
            </h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center">
                <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-primary-100 dark:bg-primary-900/30 flex items-center justify-center">
                    <i class="fas fa-hand-pointer text-2xl text-primary-600 dark:text-primary-400"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">{{ $locale === 'id' ? '1. Pilih Konten' : '1. Choose Content' }}</h3>
                <p class="text-gray-600 dark:text-gray-400 text-sm">{{ $locale === 'id' ? 'Pilih konten yang ingin Anda akses' : 'Select the content you want to access' }}</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-green-100 dark:bg-green-900/30 flex items-center justify-center">
                    <i class="fas fa-credit-card text-2xl text-green-600 dark:text-green-400"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">{{ $locale === 'id' ? '2. Lakukan Donasi' : '2. Make a Donation' }}</h3>
                <p class="text-gray-600 dark:text-gray-400 text-sm">{{ $locale === 'id' ? 'Bayar dengan metode yang tersedia' : 'Pay with available methods' }}</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-purple-100 dark:bg-purple-900/30 flex items-center justify-center">
                    <i class="fas fa-download text-2xl text-purple-600 dark:text-purple-400"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">{{ $locale === 'id' ? '3. Dapatkan Akses' : '3. Get Access' }}</h3>
                <p class="text-gray-600 dark:text-gray-400 text-sm">{{ $locale === 'id' ? 'Terima link download via email atau Telegram' : 'Receive download link via email or Telegram' }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
