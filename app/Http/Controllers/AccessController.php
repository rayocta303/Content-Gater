<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AccessController extends Controller
{
    public function show(Request $request, string $token)
    {
        $locale = $request->session()->get('locale', 'en');
        
        $order = Order::where('access_token', $token)->first();

        if (!$order) {
            return view('public.access-invalid', [
                'reason' => 'not_found',
                'siteName' => Setting::get('site_name', 'Donate to Unlock'),
                'locale' => $locale,
            ]);
        }

        if (!$order->isTokenValid()) {
            $reason = $order->status !== 'paid' ? 'not_paid' : 'expired';
            return view('public.access-invalid', [
                'reason' => $reason,
                'siteName' => Setting::get('site_name', 'Donate to Unlock'),
                'locale' => $locale,
            ]);
        }

        $order->recordAccess();
        $content = $order->content;

        return view('public.access', [
            'order' => $order,
            'content' => $content,
            'siteName' => Setting::get('site_name', 'Donate to Unlock'),
            'locale' => $locale,
        ]);
    }

    public function download(string $token)
    {
        $order = Order::where('access_token', $token)->first();

        if (!$order || !$order->isTokenValid()) {
            abort(403, 'Invalid or expired access token');
        }

        $content = $order->content;
        $filePath = $content->file_path;

        if (!Storage::disk('local')->exists($filePath)) {
            abort(404, 'File not found');
        }

        $order->recordAccess();

        $fileName = basename($filePath);
        $mimeType = Storage::disk('local')->mimeType($filePath);

        return new StreamedResponse(function () use ($filePath) {
            $stream = Storage::disk('local')->readStream($filePath);
            fpassthru($stream);
            fclose($stream);
        }, 200, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            'Content-Length' => Storage::disk('local')->size($filePath),
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }

    public function stream(string $token)
    {
        $order = Order::where('access_token', $token)->first();

        if (!$order || !$order->isTokenValid()) {
            abort(403, 'Invalid or expired access token');
        }

        $content = $order->content;
        $filePath = $content->file_path;

        if (!Storage::disk('local')->exists($filePath)) {
            abort(404, 'File not found');
        }

        $mimeType = Storage::disk('local')->mimeType($filePath);
        $size = Storage::disk('local')->size($filePath);

        return new StreamedResponse(function () use ($filePath) {
            $stream = Storage::disk('local')->readStream($filePath);
            fpassthru($stream);
            fclose($stream);
        }, 200, [
            'Content-Type' => $mimeType,
            'Content-Length' => $size,
            'Accept-Ranges' => 'bytes',
            'Cache-Control' => 'no-cache',
        ]);
    }
}
