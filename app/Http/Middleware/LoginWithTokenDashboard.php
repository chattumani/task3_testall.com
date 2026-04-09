<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Laravel\Sanctum\Sanctum;

class LoginWithTokenDashboard
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $model = Sanctum::$personalAccessTokenModel;
        $user = $model::findToken(request('token'));

        if (!$request->expectsJson()) {
            if ($user) {
                $usr = auth('web')->loginUsingId($user->tokenable?->id);
            }
        }

        return $next($request);
    }
}
