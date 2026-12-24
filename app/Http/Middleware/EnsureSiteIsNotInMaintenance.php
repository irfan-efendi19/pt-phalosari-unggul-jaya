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

        abort(503, 'Situs sedang dalam pemeliharaan.');
    }

    private function shouldBypass(Request $request): bool
    {
        if ($request->is('admin', 'admin/*', 'livewire*', 'storage/*')) {
            return true;
        }

        return $request->isMethod('get') && $request->is('up');
    }
}
