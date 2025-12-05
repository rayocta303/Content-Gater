<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Content;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ContentController extends Controller
{
    public function index()
    {
        $contents = Content::orderBy('created_at', 'desc')->get();
        
        return view('admin.contents.index', [
            'contents' => $contents,
        ]);
    }

    public function create()
    {
        return view('admin.contents.create');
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

        return redirect('/admin/contents')->with('success', 'Content created successfully');
    }

    public function edit(Content $content)
    {
        return view('admin.contents.edit', [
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

        return redirect('/admin/contents')->with('success', 'Content updated successfully');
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

        return redirect('/admin/contents')->with('success', 'Content deleted successfully');
    }

    public function toggle(Content $content)
    {
        $content->update(['is_active' => !$content->is_active]);
        
        return back()->with('success', 'Content status updated');
    }
}
