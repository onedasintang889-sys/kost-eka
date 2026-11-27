<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Services\BackupService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

class AuthController extends Controller
{
    private const MAX_PERCOBAAN = 5;

    private const KUNCI_DETIK = 300;

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username dan password wajib diisi',
            'password.required' => 'Username dan password wajib diisi',
        ]);

        $kunci = 'login|'.$request->ip();

        if (RateLimiter::tooManyAttempts($kunci, self::MAX_PERCOBAAN)) {
            $sisa = RateLimiter::availableIn($kunci);

            return back()->withInput($request->only('username'))
                ->withErrors(['username' => "Terlalu banyak percobaan. Coba lagi dalam {$sisa} detik."]);
        }

        if (Auth::attempt(['username' => trim($data['username']), 'password' => $data['password']])) {
            $request->session()->regenerate();
            RateLimiter::clear($kunci);
            ActivityLog::catat('login', 'User '.$data['username'].' berhasil login');
            app(BackupService::class)->otomatisHarian();

            return redirect()->intended(route('dashboard'));
        }

        RateLimiter::hit($kunci, self::KUNCI_DETIK);
        ActivityLog::catat('login_failed', 'Percobaan login gagal untuk: '.$data['username']);
        $sisa = max(0, self::MAX_PERCOBAAN - RateLimiter::attempts($kunci));

        return back()->withInput($request->only('username'))
            ->withErrors(['username' => "Username atau password salah! ({$sisa} percobaan tersisa)"]);
    }

    public function logout(Request $request)
    {
        ActivityLog::catat('logout', 'User logout');
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
