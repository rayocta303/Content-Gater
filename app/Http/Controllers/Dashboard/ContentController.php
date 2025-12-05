<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Content;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ContentController extends Controller
{
    public function index()
    {
        $contents = Content::orderBy('created_at', 'desc')->get();
        
        return view('dashboard.contents.index', [
            'contents' => $contents,
        ]);
    }

    public function data()
    {
        $contents = Content::withCount('orders')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($content) {
                return [
                    'id' => $content->id,
                    'title' => $content->title,
                    'price' => $content->formatted_price,
                    'expiry' => $content->expiry_type === 'none' ? 'Permanent' : ($content->expiry_hours . 'h'),
                    'status' => $content->is_active ? 'Active' : 'Inactive',
                    'orders' => $content->orders_count,
                    'created_at' => $content->created_at->format('Y-m-d H:i'),
                ];
            });

        return response()->json(['data' => $contents]);
    }

    public function create()
    {
        return view('dashboard.contents.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'currency' => 'required|in:USD,IDR,EUR,GBP',
            'file' => 'required|file|max:102400',
            'preview' => 'nullable|file|mimes:jpg,jpeg,png,gif,webp|max:5120',
            'expiry_type' => 'required|in:none,24h,48h,72h,custom',
            'custom_expiry_hours' => 'nullable|integer|min:1',
            'is_active' => 'boolean',
        ]);

        $filePath = $request->file('file')->store('contents', 'local');
        $fileType = $request->file('file')->getMimeType();
        $fileSize = $request->file('file')->getSize();

        $previewPath = null;
        $previewType = null;
        
        if ($request->hasFile('preview')) {
            $previewPath = $request->file('preview')->store('previews', 'public');
            $previewType = $request->file('preview')->getMimeType();
        }

        Content::create([
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'currency' => $request->currency,
            'file_path' => $filePath,
            'file_type' => $fileType,
            'file_size' => $fileSize,
            'preview_path' => $previewPath,
            'preview_type' => $previewType,
            'expiry_type' => $request->expiry_type,
            'custom_expiry_hours' => $request->expiry_type === 'custom' ? $request->custom_expiry_hours : null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect('/dashboard/contents')->with('success', 'Content created successfully');
    }

    public function edit(Content $content)
    {
        return view('dashboard.contents.edit', [
            'content' => $content,
        ]);
    }

    public function update(Request $request, Content $content)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'currency' => 'required|in:USD,IDR,EUR,GBP',
            'file' => 'nullable|file|max:102400',
            'preview' => 'nullable|file|mimes:jpg,jpeg,png,gif,webp|max:5120',
            'expiry_type' => 'required|in:none,24h,48h,72h,custom',
            'custom_expiry_hours' => 'nullable|integer|min:1',
            'is_active' => 'boolean',
        ]);

        $data = [
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'currency' => $request->currency,
            'expiry_type' => $request->expiry_type,
            'custom_expiry_hours' => $request->expiry_type === 'custom' ? $request->custom_expiry_hours : null,
            'is_active' => $request->boolean('is_active', true),
        ];

        if ($request->hasFile('file')) {
            if ($content->file_path) {
                Storage::disk('local')->delete($content->file_path);
            }
            $data['file_path'] = $request->file('file')->store('contents', 'local');
            $data['file_type'] = $request->file('file')->getMimeType();
            $data['file_size'] = $request->file('file')->getSize();
        }

        if ($request->hasFile('preview')) {
            if ($content->preview_path) {
                Storage::disk('public')->delete($content->preview_path);
            }
            $data['preview_path'] = $request->file('preview')->store('previews', 'public');
            $data['preview_type'] = $request->file('preview')->getMimeType();
        }

        $content->update($data);

        return redirect('/dashboard/contents')->with('success', 'Content updated successfully');
    }

    public function destroy(Content $content)
    {
        if ($content->file_path) {
            Storage::disk('local')->delete($content->file_path);
        }
        if ($content->preview_path) {
            Storage::disk('public')->delete($content->preview_path);
        }
        
        $content->delete();

        return redirect('/dashboard/contents')->with('success', 'Content deleted successfully');
    }

    public function toggle(Content $content)
    {
        $content->update(['is_active' => !$content->is_active]);
        
        return back()->with('success', 'Content status updated');
    }
}
