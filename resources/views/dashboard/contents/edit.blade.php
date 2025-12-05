@extends('layouts.dashboard')

@section('title', 'Edit Content')

@section('content')
<div class="max-w-2xl">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Edit Content</h1>

    <form action="/dashboard/contents/{{ $content->id }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl shadow p-6">
        @csrf
        @method('PUT')
        
        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-2">Title *</label>
            <input type="text" name="title" value="{{ old('title', $content->title) }}" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-2">Description</label>
            <textarea name="description" rows="3" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500">{{ old('description', $content->description) }}</textarea>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-gray-700 font-medium mb-2">Price *</label>
                <input type="number" name="price" value="{{ old('price', $content->price) }}" step="0.01" min="0" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500" required>
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-2">Currency *</label>
                <select name="currency" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500" required>
                    <option value="USD" {{ $content->currency === 'USD' ? 'selected' : '' }}>USD</option>
                    <option value="IDR" {{ $content->currency === 'IDR' ? 'selected' : '' }}>IDR</option>
                    <option value="EUR" {{ $content->currency === 'EUR' ? 'selected' : '' }}>EUR</option>
                    <option value="GBP" {{ $content->currency === 'GBP' ? 'selected' : '' }}>GBP</option>
                </select>
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-2">Replace File (optional)</label>
            <input type="file" name="file" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500">
            <p class="text-sm text-gray-500 mt-1">Current: {{ basename($content->file_path) }} ({{ $content->file_size_formatted }})</p>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-2">Replace Preview Image (optional)</label>
            <input type="file" name="preview" accept="image/*" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500">
            @if($content->preview_path)
                <div class="mt-2">
                    <img src="{{ Storage::url($content->preview_path) }}" class="w-24 h-24 object-cover rounded" alt="Current preview">
                </div>
            @endif
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-gray-700 font-medium mb-2">Access Expiry</label>
                <select name="expiry_type" id="expiryType" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500" onchange="toggleCustomExpiry()">
                    <option value="none" {{ $content->expiry_type === 'none' ? 'selected' : '' }}>No expiry (lifetime)</option>
                    <option value="24h" {{ $content->expiry_type === '24h' ? 'selected' : '' }}>24 hours</option>
                    <option value="48h" {{ $content->expiry_type === '48h' ? 'selected' : '' }}>48 hours</option>
                    <option value="72h" {{ $content->expiry_type === '72h' ? 'selected' : '' }}>72 hours</option>
                    <option value="custom" {{ $content->expiry_type === 'custom' ? 'selected' : '' }}>Custom</option>
                </select>
            </div>
            <div id="customExpiryField" class="{{ $content->expiry_type === 'custom' ? '' : 'hidden' }}">
                <label class="block text-gray-700 font-medium mb-2">Custom Hours</label>
                <input type="number" name="custom_expiry_hours" value="{{ $content->custom_expiry_hours }}" min="1" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500">
            </div>
        </div>

        <div class="mb-6">
            <label class="flex items-center">
                <input type="checkbox" name="is_active" value="1" class="mr-2" {{ $content->is_active ? 'checked' : '' }}>
                <span class="text-gray-700">Active (visible to public)</span>
            </label>
        </div>

        <div class="flex gap-4">
            <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition">
                Update Content
            </button>
            <a href="/dashboard/contents" class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300 transition">
                Cancel
            </a>
        </div>
    </form>
</div>

@push('scripts')
<script>
function toggleCustomExpiry() {
    const expiryType = document.getElementById('expiryType').value;
    const customField = document.getElementById('customExpiryField');
    customField.classList.toggle('hidden', expiryType !== 'custom');
}
</script>
@endpush
@endsection
