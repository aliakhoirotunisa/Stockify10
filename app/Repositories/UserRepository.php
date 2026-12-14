<?php

namespace App\Repositories;

use App\Models\User;

class UserRepository
{
    // Mengambil semua pengguna
    public function getAll()
    {
        return User::latest()->get();
    }

    // Mencari pengguna berdasarkan ID
    public function findById($id)
    {
        return User::findOrFail($id);
    }

    // Mencari pengguna berdasarkan email
    public function findByEmail($email)
    {
        return User::where('email', $email)->first();
    }

    // Menambahkan pengguna
    public function create(array $data)
    {
        return User::create($data);
    }

    // Memperbarui pengguna
    public function update(User $user, array $data)
    {
        $user->update($data);

        return $user;
    }

    // Menghapus pengguna
    public function delete(User $user)
    {
        return $user->delete();
    }

    // Menghitung jumlah Admin yang masih aktif
    public function countActiveAdmins()
    {
        return User::where('role', 'admin')
            ->where('is_active', true)
            ->count();
    }
}
