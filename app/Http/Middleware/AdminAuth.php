<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\AdminUser;

class AdminAuth
{
    public function handle(Request $request, Closure $next)
    {
        if (!AdminUser::exists()) {
            return redirect('/admin/setup');
        }

        if (!Auth::guard('admin')->check()) {
            return redirect('/admin/login');
        }

        return $next($request);
    }
}
