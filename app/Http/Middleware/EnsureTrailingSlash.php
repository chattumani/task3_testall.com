<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureTrailingSlash
{
    public function handle(Request $request, Closure $next)
    {
        $uri = $request->getRequestUri();

        // If the URL already ends with '/', skip
        if (preg_match('#/$#', parse_url($uri, PHP_URL_PATH))) {
            return $next($request);
        }

        // Don’t redirect for files like .css, .js, .png, etc.
        if (preg_match('/\.[a-zA-Z0-9]+$/', $uri)) {
            return $next($request);
        }

        // Add the trailing slash and keep query params
        $query = $request->getQueryString();
        $redirectTo = $uri . '/' . ($query ? '?' . $query : '');

        return redirect($redirectTo, 301);
    }
}
