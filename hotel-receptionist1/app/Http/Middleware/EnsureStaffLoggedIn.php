<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureStaffLoggedIn
{
    public function handle(Request $request, Closure $next)
    {
        if (!session()->has('staff')) {
            return redirect()->route('login')->with('error', 'Sesi berakhir, silakan login kembali.');
        }

        return $next($request);
    }
}