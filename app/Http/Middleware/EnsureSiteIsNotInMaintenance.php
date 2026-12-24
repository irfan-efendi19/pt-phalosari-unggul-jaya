<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSiteIsNotInMaintenance
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Setting::isMaintenanceMode()) {
            return $next($request);
        }

        if ($this->shouldBypass($request)) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Situs sedang dalam pemeliharaan.',
            ], 503);
        }

        return response()->view('errors.503', [], 503);
    }

    private function shouldBypass(Request $request): bool
    {
        if ($request->is('admin', 'admin/*', 'livewire*', 'storage/*')) {
            return true;
        }

        return $request->isMethod('get') && $request->is('up');
    }
}
