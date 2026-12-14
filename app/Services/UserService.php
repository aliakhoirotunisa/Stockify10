<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Hash;

class UserService
{
    protected $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function getAllUsers()
    {
        return $this->userRepository->getAll();
    }

    public function getUserById($id)
    {
        return $this->userRepository->findById($id);
    }

    public function createUser(array $data)
    {
        $data['password'] = Hash::make($data['password']);
        $data['is_active'] = true;

        return $this->userRepository->create($data);
    }

    public function updateUser(User $user, array $data)
    {
        $newActiveStatus = array_key_exists('is_active', $data)
            ? (bool) $data['is_active']
            : (bool) $user->is_active;

        // Admin aktif terakhir tidak boleh kehilangan status Admin aktif
        $removesActiveAdmin = $user->role === 'admin'
            && $user->is_active
            && (
                $data['role'] !== 'admin'
                || !$newActiveStatus
            );

        if (
            $removesActiveAdmin &&
            $this->userRepository->countActiveAdmins() <= 1
        ) {
            throw new \RuntimeException(
                'Admin aktif terakhir tidak dapat dinonaktifkan atau diubah rolenya.'
            );
        }

        $data['is_active'] = $newActiveStatus;

        // Password hanya diubah jika diisi
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        return $this->userRepository->update($user, $data);
    }

    public function deleteUser(User $user)
    {
        // Admin aktif terakhir tidak boleh dihapus
        if (
            $user->role === 'admin' &&
            $user->is_active &&
            $this->userRepository->countActiveAdmins() <= 1
        ) {
            throw new \RuntimeException(
                'Admin aktif terakhir tidak dapat dihapus.'
            );
        }

        return $this->userRepository->delete($user);
    }
}
