@extends('layouts.public')

@section('title', $siteName)

@section('content')
<div class="gradient-bg py-16 text-white text-center">
    <div class="max-w-4xl mx-auto px-4">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">{{ $siteName }}</h1>
        <p class="text-xl opacity-90">{{ $siteDescription }}</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 py-12">
    @if($contents->isEmpty())
        <div class="text-center py-16">
            <i class="fas fa-box-open text-6xl text-gray-300 mb-4"></i>
            <p class="text-gray-500 text-lg">
                {{ $locale === 'id' ? 'Belum ada konten tersedia' : 'No content available yet' }}
            </p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($contents as $content)
                <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition">
                    <div class="relative h-48 bg-gray-200">
                        @if($content->preview_path)
                            <img src="{{ Storage::url($content->preview_path) }}" class="w-full h-full object-cover blur-preview" alt="Preview">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-indigo-500 to-purple-600">
                                <i class="fas fa-lock text-5xl text-white/50"></i>
                            </div>
                        @endif
                        <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                            <i class="fas fa-lock text-4xl text-white"></i>
                        </div>
                    </div>
                    <div class="p-5">
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">{{ $content->title }}</h3>
                        @if($content->description)
                            <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ Str::limit($content->description, 100) }}</p>
                        @endif
                        <div class="flex items-center justify-between">
                            <span class="text-2xl font-bold text-indigo-600">{{ $content->formatted_price }}</span>
                            <a href="/donate/{{ $content->id }}" class="bg-indigo-600 text-white px-5 py-2 rounded-lg hover:bg-indigo-700 transition font-medium">
                                <i class="fas fa-gift mr-2"></i>
                                {{ $locale === 'id' ? 'Donasi untuk Unlock' : 'Donate to Unlock' }}
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $contents->links() }}
        </div>
    @endif
</div>
@endsection
