<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class CheckLoginSession
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Periksa apakah session 'user_logged_in' ada dan nilainya true
        if (!Session::has('user_logged_in') || Session::get('user_logged_in') !== true) {
            
            // Jika tidak, paksa redirect ke halaman login
            return redirect('/login');
        }

        // Jika ya, izinkan melanjutkan ke halaman yang dituju
        return $next($request);
    }
}