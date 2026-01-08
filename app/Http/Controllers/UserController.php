<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function login(){
        return view('login');
    }

    public function masuk(Request $request){
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);
    
        $user = User::where('username', $credentials['username'])->first();
    
        if ($user) {
            if (!Hash::check($credentials['password'], $user->password)) {
                return back()->withErrors([
                    'username' => 'Username atau password salah.',
                ])->withInput();
            }
    
            if ($user->is_active == 0) {
                return back()->withErrors([
                    'username' => 'Akun Anda tidak aktif. Silakan hubungi admin.',
                ])->withInput();
            }
    
            // Jika semua valid, login
            Auth::login($user);
            $request->session()->regenerate();
    
            return redirect()->intended('/home');
        }
    
        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->withInput();
    }
    

    public function keluar(Request $request){
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('login')->with('succes','berhasil keluar');
    }
}
