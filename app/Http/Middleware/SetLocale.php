<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\App;

class SetLocale
{
    public function handle($request, Closure $next)
    {
        // Get first URL segment (like 'fr' or 'es')
        $lang = $request->segment(1);

        // Define supported languages
        $supported = [
            'ar','cs','de','da','en','es','fr','fil','fi','el','hr','hu','id','is',
            'it','ja','ko','nl','no','pl','pt','ro','ru','sk','sv','tr','zh'
        ];

        // If it's supported, set the app locale, otherwise fallback to English
        if (in_array($lang, $supported)) {
            App::setLocale($lang);
        } else {
            App::setLocale('en');
        }

        return $next($request);
    }
}
