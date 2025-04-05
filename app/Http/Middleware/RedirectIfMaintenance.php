<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfMaintenance
{
    public function handle(Request $request, Closure $next)
    {
        $underMaintenance = config('hotel.site.maintenance');

        if ($underMaintenance && !$request->is('maintenance')) {
            return redirect()->route('maintenance');
        }

        return $next($request);
    }
}
