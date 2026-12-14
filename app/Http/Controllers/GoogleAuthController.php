<?php

namespace App\Http\Controllers;

use App\Services\AuthService;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Log;
use Throwable;

class GoogleAuthController extends Controller
{
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    // Mengarahkan pengguna ke halaman Google
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    // Memproses hasil login dari Google
    public function callback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            // Cari akun Stockify berdasarkan email Google
            $user = $this->authService->findGoogleUser(
                $googleUser->getEmail()
            );

            // Tolak jika akun belum terdaftar
            if (!$user) {
                return redirect('/login')->withErrors([
                    'email' => 'Email Google belum terdaftar di Stockify. Hubungi Admin.',
                ]);
            }

            // Tolak jika akun tidak aktif
            if (!$this->authService->isAccountActive($user)) {
                return redirect('/login')->withErrors([
                    'email' => 'Akun Stockify Anda sedang tidak aktif.',
                ]);
            }

            // Login dan catat aktivitas
            $this->authService->loginWithGoogle(
                $user,
                $request->ip()
            );

            // Perbarui sesi
            $request->session()->regenerate();

            return redirect()->intended('/dashboard');

        } catch (Throwable $e) {
            Log::error('Google Login gagal: ' . $e->getMessage());

            return redirect('/login')->withErrors([
                'email' => 'Login Google gagal. Silakan coba kembali.',
            ]);
        }
    }
}
