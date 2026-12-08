<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Jaring pengaman kedua setelah cek login di Fortify: bila akun
 * dinonaktifkan Admin saat sesi masih berjalan (atau masuk lewat
 * jalur selain kata sandi, mis. passkey), sesi langsung diakhiri
 * pada request berikutnya.
 */
class EnsureUserIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Hanya blokir bila eksplisit nonaktif (false). Nilai null berarti
        // bawaan DB belum termuat di objek memori (mis. user factory pada test).
        if ($user && $user->is_active === false) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Akun Anda telah dinonaktifkan. Hubungi Admin untuk mengaktifkannya kembali.',
            ]);
        }

        return $next($request);
    }
}
