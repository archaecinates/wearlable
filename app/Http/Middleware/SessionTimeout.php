<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SessionTimeout
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $loginAt = $request->session()->get('login_at');
            $maxSeconds = config('session.absolute_lifetime') * 60;

            if (! $loginAt || now()->timestamp - $loginAt >= $maxSeconds) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect('/login')->withErrors([
                    'email' => 'Sesi kamu sudah berakhir, silakan login lagi.',
                ]);
            }
        }

        return $next($request);
    }
}