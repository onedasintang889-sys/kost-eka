<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Hosting seperti Railway memakai proxy HTTPS di depan aplikasi.
        // Tanpa ini Laravel membuat link http:// dan IP di log aktivitas salah.
        $middleware->trustProxies(at: '*');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // "Page Expired" (419): form dibiarkan terbuka terlalu lama sehingga token keamanan kedaluwarsa.
        // Daripada menampilkan halaman error, kembalikan pengguna ke form dengan pesan yang jelas.
        $exceptions->render(function (HttpException $e, Request $request) {
            if ($e->getStatusCode() !== 419 || $request->expectsJson()) {
                return null;
            }
            if ($request->is('logout')) {
                return redirect()->route('login');
            }

            $pesan = 'Sesi sudah habis karena halaman terlalu lama dibuka. Silakan coba lagi.';

            $kembali = redirect()->back()
                ->withInput($request->except(['password', 'password_lama', 'password_baru', 'password_baru_confirmation', '_token']));

            // Halaman login menampilkan $errors, halaman lain menampilkan flash 'error' di layout
            return $request->is('login')
                ? $kembali->withErrors(['username' => $pesan])
                : $kembali->with('error', $pesan);
        });
    })->create();
