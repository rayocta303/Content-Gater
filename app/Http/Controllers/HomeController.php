<?php

namespace App\Http\Controllers;

use App\Models\Content;
use App\Models\Setting;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $locale = $request->session()->get('locale', 'en');
        
        $contents = Content::active()
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('public.home', [
            'contents' => $contents,
            'siteName' => Setting::get('site_name', 'Donate to Unlock'),
            'siteDescription' => Setting::get('site_description', 'Unlock premium content with a donation'),
            'locale' => $locale,
        ]);
    }

    public function setLocale(Request $request, string $locale)
    {
        if (in_array($locale, ['en', 'id'])) {
            $request->session()->put('locale', $locale);
        }
        
        return redirect()->back();
    }
}
