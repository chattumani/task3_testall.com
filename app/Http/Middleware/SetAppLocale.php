<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\App;

class SetAppLocale
{
    public function handle($request, Closure $next)
    {
        $lang = $request->segment(1);

        $supported = [
            'ar','cs','de','da','en','es','fr','fil','fi','el','hr','hu','id','is',
            'it','ja','ko','nl','no','pl','pt','ro','ru','sk','sv','tr','zh'
        ];

        if (in_array($lang, $supported)) {
            App::setLocale($lang);
        } else {
            App::setLocale('en');
        }

        return $next($request);
    }
}
