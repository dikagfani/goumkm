<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Session::has('user_id') || Session::get('role') !== 'admin') {
            return redirect('/login')->with('error', 'Akses ditolak.');
        }
        return $next($request);
    }
}