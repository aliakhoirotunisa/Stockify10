<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\AuditLog;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    // MENAMPILKAN DAFTAR PENGGUNA
    public function index()
    {
        $users = $this->userService->getAllUsers();

        return view('users.index', compact('users'));
    }

    // MENAMPILKAN FORM TAMBAH PENGGUNA
    public function create()
    {
        return redirect()->route('users.index');
    }

    // MENYIMPAN PENGGUNA BARU
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', Rule::in(['admin', 'manager', 'staff'])],
        ]);

        $user = $this->userService->createUser($validated);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'Tambah Pengguna',
            'description' => 'Menambahkan pengguna '
                . $user->name
                . ' dengan role '
                . $user->role,
            'auditable_type' => User::class,
            'auditable_id' => $user->id,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    // MENAMPILKAN FORM EDIT PENGGUNA
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    // MEMPERBARUI DATA PENGGUNA
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'role' => ['required', Rule::in(['admin', 'manager', 'staff'])],
            'password' => ['nullable', 'string', 'min:8'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $newActiveStatus = array_key_exists('is_active', $validated)
            ? (bool) $validated['is_active']
            : (bool) $user->is_active;

        // Admin tidak boleh menonaktifkan akunnya sendiri
        if ($user->id === auth()->id() && !$newActiveStatus) {
            return back()->withInput()->with(
                'error',
                'Kamu tidak dapat menonaktifkan akun yang sedang digunakan.'
            );
        }

        $oldName = $user->name;
        $oldRole = $user->role;
        $oldStatus = $user->is_active;

        try {
            $this->userService->updateUser($user, $validated);
        } catch (\RuntimeException $exception) {
            return back()->withInput()->with('error', $exception->getMessage());
        }

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'Edit Pengguna',
            'description' => 'Memperbarui pengguna '
                . $oldName
                . '. Role: '
                . $oldRole
                . ' menjadi '
                . $user->role
                . '. Status: '
                . ($oldStatus ? 'Aktif' : 'Nonaktif')
                . ' menjadi '
                . ($user->is_active ? 'Aktif' : 'Nonaktif'),
            'auditable_type' => User::class,
            'auditable_id' => $user->id,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    // MENGHAPUS PENGGUNA
    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with(
                'error',
                'Akun yang sedang digunakan tidak dapat dihapus.'
            );
        }

        $userName = $user->name;
        $userId = $user->id;

        try {
            $this->userService->deleteUser($user);
        } catch (\RuntimeException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'Hapus Pengguna',
            'description' => 'Menghapus pengguna ' . $userName,
            'auditable_type' => User::class,
            'auditable_id' => $userId,
            'ip_address' => request()->ip(),
        ]);

        return redirect()->route('users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}
