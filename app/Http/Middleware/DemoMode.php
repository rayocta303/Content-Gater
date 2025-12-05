<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DemoMode
{
    protected array $blockedMethods = ['POST', 'PUT', 'PATCH', 'DELETE'];
    
    protected array $allowedRoutes = [
        'dashboard.logout',
        'dashboard.login',
        'dashboard.setup',
        'dashboard.orders.resend',
        'dashboard.orders.export',
        'dashboard.settings.test-email',
        'dashboard.settings.test-telegram',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        if (!config('app.demo_mode')) {
            return $next($request);
        }

        if (!in_array($request->method(), $this->blockedMethods)) {
            return $next($request);
        }

        $routeName = $request->route()?->getName();
        
        if ($routeName && in_array($routeName, $this->allowedRoutes)) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'This action is disabled in demo mode.',
            ], 403);
        }

        return back()->with('error', 'This action is disabled in demo mode. All changes are blocked for demonstration purposes.');
    }
}
