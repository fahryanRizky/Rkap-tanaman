<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckActiveUser
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();
        
        // Jika tidak ada user atau user tidak aktif
        if ($user && $user->is_active == 0) {
            Auth::logout(); // Logout jika akun dinonaktifkan
            return redirect('/login')->with('error', 'Akun Anda telah dinonaktifkan. Silakan hubungi admin.');
        }

        return $next($request); // Lanjutkan request jika user aktif
    }
}
