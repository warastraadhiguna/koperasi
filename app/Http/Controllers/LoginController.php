<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    public function index()
    {
        return view('authentification.login');
    }

    public function store(Request $request)
    {
        // 1) Validasi input
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // 2) Rate limit per email+IP (maks 5 percobaan)
        $this->ensureIsNotRateLimited($request);

        $remember = $request->boolean('remember');

        // 3) Attempt login pada guard web
        if (! Auth::guard('web')->attempt($credentials, $remember)) {
            RateLimiter::hit($this->throttleKey($request));
            throw ValidationException::withMessages([
                'email' => 'Email atau password salah.',
            ]);
        }

        // 4) Berhasil: bersihkan limiter & amankan sesi
        RateLimiter::clear($this->throttleKey($request));
        $request->session()->regenerate();

        // 5) Redirect ke halaman yang diminta / beranda
        return redirect()->intended(route('home')); // ganti 'home' sesuai route kamu
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }

    // ====== Tambahkan dua method ini ======
    private function throttleKey(Request $request): string
    {
        return Str::lower($request->input('email')).'|'.$request->ip();
    }

    private function ensureIsNotRateLimited(Request $request): void
    {
        $key = $this->throttleKey($request);

        if (! RateLimiter::tooManyAttempts($key, 5)) {
            return;
        }

        $seconds = RateLimiter::availableIn($key);

        throw ValidationException::withMessages([
            'email' => "Terlalu banyak percobaan. Coba lagi dalam {$seconds} detik.",
        ])->status(429);
    }
}
