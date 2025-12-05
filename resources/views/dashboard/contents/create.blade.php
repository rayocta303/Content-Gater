@extends('layouts.dashboard')

@section('title', 'Add Content')

@section('content')
<div class="max-w-2xl">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Add Content</h1>

    <form action="/dashboard/contents" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl shadow p-6">
        @csrf
        
        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-2">Title *</label>
            <input type="text" name="title" value="{{ old('title') }}" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-2">Description</label>
            <textarea name="description" rows="3" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500">{{ old('description') }}</textarea>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-gray-700 font-medium mb-2">Price *</label>
                <input type="number" name="price" value="{{ old('price', 0) }}" step="0.01" min="0" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500" required>
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-2">Currency *</label>
                <select name="currency" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500" required>
                    <option value="USD" {{ old('currency') === 'USD' ? 'selected' : '' }}>USD</option>
                    <option value="IDR" {{ old('currency') === 'IDR' ? 'selected' : '' }}>IDR</option>
                    <option value="EUR" {{ old('currency') === 'EUR' ? 'selected' : '' }}>EUR</option>
                    <option value="GBP" {{ old('currency') === 'GBP' ? 'selected' : '' }}>GBP</option>
                </select>
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-2">File * (max 100MB)</label>
            <input type="file" name="file" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-2">Preview Image (optional)</label>
            <input type="file" name="preview" accept="image/*" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500">
            <p class="text-sm text-gray-500 mt-1">This will be shown as a blurred preview on the public page</p>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-gray-700 font-medium mb-2">Access Expiry</label>
                <select name="expiry_type" id="expiryType" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500" onchange="toggleCustomExpiry()">
                    <option value="none">No expiry (lifetime)</option>
                    <option value="24h">24 hours</option>
                    <option value="48h">48 hours</option>
                    <option value="72h">72 hours</option>
                    <option value="custom">Custom</option>
                </select>
            </div>
            <div id="customExpiryField" class="hidden">
                <label class="block text-gray-700 font-medium mb-2">Custom Hours</label>
                <input type="number" name="custom_expiry_hours" min="1" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500">
            </div>
        </div>

        <div class="mb-6">
            <label class="flex items-center">
                <input type="checkbox" name="is_active" value="1" class="mr-2" checked>
                <span class="text-gray-700">Active (visible to public)</span>
            </label>
        </div>

        <div class="flex gap-4">
            <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition">
                Create Content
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
