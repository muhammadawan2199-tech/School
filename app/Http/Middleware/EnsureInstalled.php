<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureInstalled
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $this->installed()) {
            if ($request->is('install', 'install/*', 'up')) {
                return $next($request);
            }

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Application is not installed.'], 503);
            }

            return redirect('/install');
        }

        return $next($request);
    }

    private function installed(): bool
    {
        return file_exists(storage_path('app/installed.lock'));
    }
}
