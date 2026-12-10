<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class UMKMMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Session::has('user_id') || Session::get('role') !== 'umkm') {
            return redirect('/login')->with('error', 'Anda harus login sebagai UMKM.');
        }
        return $next($request);
    }
}