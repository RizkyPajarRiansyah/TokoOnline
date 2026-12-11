<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function loginBackend()
    {
            return view('backend.v_login.login', [
            'judul' => 'Halaman Login',
        ]);
    }

        public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

            if (Auth::attempt($credentials)) {
                if (Auth::user()->status == 0) {
                    Auth::logout();
                    return back()->with('error', 'Akun Anda tidak aktif.');
                }

                $request->session()->regenerate();
                return redirect()->intended(route('backend.beranda'));
            }

            return back()->with('error', 'Login Gagal.');
        }

        public function logout(Request $request)
        {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('backend.login');
        }
}