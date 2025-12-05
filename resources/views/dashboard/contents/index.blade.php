@extends('layouts.dashboard')

@section('title', 'Contents')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Contents</h1>
    <a href="/dashboard/contents/create" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
        <i class="fas fa-plus mr-2"></i> Add Content
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-200">
    <div class="table-container">
    <table class="w-full" id="contentsTable">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Title</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Price</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Expiry</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Orders</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($contents as $content)
                <tr>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            @if($content->preview_path)
                                <img src="{{ Storage::url($content->preview_path) }}" class="w-12 h-12 rounded object-cover" alt="">
                            @else
                                <div class="w-12 h-12 bg-gray-200 rounded flex items-center justify-center">
                                    <i class="fas fa-file text-gray-400"></i>
                                </div>
                            @endif
                            <div>
                                <p class="font-medium text-gray-800">{{ $content->title }}</p>
                                <p class="text-sm text-gray-500">{{ $content->file_size_formatted }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-gray-800">{{ $content->formatted_price }}</td>
                    <td class="px-6 py-4 text-gray-600">
                        @if($content->expiry_type === 'none')
                            <span class="text-green-600">No expiry</span>
                        @else
                            {{ $content->expiry_hours }}h
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        @if($content->is_active)
                            <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">Active</span>
                        @else
                            <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-700">Inactive</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-gray-600">{{ $content->orders->count() }}</td>
                    <td class="px-6 py-4">
                        <div class="flex gap-2">
                            <a href="/dashboard/contents/{{ $content->id }}/edit" class="text-indigo-600 hover:text-indigo-800">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="/dashboard/contents/{{ $content->id }}/toggle" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="text-yellow-600 hover:text-yellow-800" title="{{ $content->is_active ? 'Deactivate' : 'Activate' }}">
                                    <i class="fas fa-{{ $content->is_active ? 'eye-slash' : 'eye' }}"></i>
                                </button>
                            </form>
                            <form action="/dashboard/contents/{{ $content->id }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                        No contents yet. <a href="/dashboard/contents/create" class="text-indigo-600">Add your first content</a>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    $('#contentsTable').DataTable({
        responsive: true,
        order: [[0, 'desc']]
    });
});
</script>
@endpush
@endsection
