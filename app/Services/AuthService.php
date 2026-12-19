<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class AuthService
{
    protected $userRepository;
    protected $auditLogService;

    public function __construct(
        UserRepository $userRepository,
        AuditLogService $auditLogService
    ) {
        $this->userRepository = $userRepository;
        $this->auditLogService = $auditLogService;
    }

    // Mencari akun berdasarkan email Google
    public function findGoogleUser($email)
    {
        return $this->userRepository->findByEmail($email);
    }

    // Memeriksa apakah akun aktif
    public function isAccountActive(User $user)
    {
        return (bool) $user->is_active;
    }

    // Login menggunakan Google
    public function loginWithGoogle(User $user, $ipAddress)
    {
        return DB::transaction(function () use ($user, $ipAddress) {

            // Pastikan akun masih aktif sebelum login
            if (!$this->isAccountActive($user)) {
                throw new RuntimeException(
                    'Akun Anda sudah dinonaktifkan. Silakan hubungi Admin.'
                );
            }

            Auth::login($user);

            $this->auditLogService->createLog([
                'user_id' => $user->id,
                'action' => 'Login',
                'description' => 'Pengguna berhasil login ke Stockify menggunakan Google.',
                'auditable_type' => User::class,
                'auditable_id' => $user->id,
                'ip_address' => $ipAddress,
            ]);

            return $user;
        });
    }

    // Login menggunakan email dan password
    public function loginWithCredentials(array $credentials, $ipAddress)
    {
        $credentials['is_active'] = true;

        if (!Auth::attempt($credentials)) {
            return false;
        }

        $user = Auth::user();

        $this->auditLogService->createLog([
            'user_id' => $user->id,
            'action' => 'Login',
            'description' => 'Pengguna berhasil login ke sistem Stockify.',
            'auditable_type' => User::class,
            'auditable_id' => $user->id,
            'ip_address' => $ipAddress,
        ]);

        return true;
    }

    // Logout dan catat aktivitas
    public function logout($ipAddress)
    {
        $user = Auth::user();

        if ($user) {
            $this->auditLogService->createLog([
                'user_id' => $user->id,
                'action' => 'Logout',
                'description' => 'Pengguna berhasil logout dari sistem Stockify.',
                'auditable_type' => User::class,
                'auditable_id' => $user->id,
                'ip_address' => $ipAddress,
            ]);
        }

        Auth::logout();
    }
}
