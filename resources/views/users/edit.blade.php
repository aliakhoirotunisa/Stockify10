
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pengguna | Stockify</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F3F7FA] text-slate-800">
    <div class="min-h-screen px-4 py-8 sm:px-6 lg:px-10">
        <div class="mx-auto max-w-4xl">

            <!-- HEADER -->
            <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <div class="mb-2 flex items-center gap-2">
                        <div class="rounded-lg bg-[#102A43] px-3 py-2 text-lg font-bold text-white">S</div>
                        <span class="text-xl font-extrabold text-[#102A43]">Stockify</span>
                    </div>
                    <p class="text-sm text-slate-500">Inventory Management System</p>
                </div>

                <a href="{{ route('users.index') }}"
                   class="rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-600 shadow-sm hover:border-cyan-300 hover:text-cyan-700">
                    ← Kembali
                </a>
            </div>

            <!-- CARD -->
            <div class="overflow-hidden rounded-3xl border border-slate-100 bg-white shadow-xl shadow-slate-200/60">

                <div class="bg-gradient-to-r from-[#102A43] via-[#164E63] to-[#19758C] px-6 py-8 sm:px-10">
                    <h1 class="text-2xl font-bold text-white sm:text-3xl">Edit Pengguna</h1>
                    <p class="mt-2 text-sm text-cyan-100">
                        Perbarui informasi, hak akses, dan status akun pengguna.
                    </p>
                </div>

                <div class="p-6 sm:p-10">

                    @if (session('error'))
                        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                            <p class="mb-2 font-bold">Periksa kembali data berikut:</p>
                            <ul class="list-inside list-disc space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="mb-7">
                        <h2 class="text-lg font-bold text-[#102A43]">Informasi Akun</h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Pastikan informasi pengguna sudah benar.
                        </p>
                    </div>

                    <form action="{{ route('users.update', $user->id) }}"
                          method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- NAMA -->
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">Nama Lengkap</label>
                            <input type="text" name="name"
                                   value="{{ old('name', $user->name) }}"
                                   required
                                   class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-sm outline-none focus:border-cyan-600 focus:bg-white focus:ring-4 focus:ring-cyan-100">
                        </div>

                        <!-- EMAIL -->
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">Alamat Email</label>
                            <input type="email" name="email"
                                   value="{{ old('email', $user->email) }}"
                                   required
                                   class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-sm outline-none focus:border-cyan-600 focus:bg-white focus:ring-4 focus:ring-cyan-100">
                        </div>

                        <!-- ROLE -->
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">Hak Akses Pengguna</label>
                            <select name="role" required
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-sm outline-none focus:border-cyan-600 focus:bg-white focus:ring-4 focus:ring-cyan-100">
                                <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                                <option value="manager" {{ old('role', $user->role) == 'manager' ? 'selected' : '' }}>Manajer Gudang</option>
                                <option value="staff" {{ old('role', $user->role) == 'staff' ? 'selected' : '' }}>Staff Gudang</option>
                            </select>
                        </div>

                        <!-- STATUS AKUN -->
                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                            <label class="mb-3 block text-sm font-bold text-[#102A43]">
                                Status Akun
                            </label>

                            <select name="is_active" required
                                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-sm outline-none focus:border-cyan-600 focus:ring-4 focus:ring-cyan-100">
                                <option value="1" {{ (string) old('is_active', (int) $user->is_active) === '1' ? 'selected' : '' }}>
                                    Aktif — Pengguna boleh login
                                </option>
                                <option value="0" {{ (string) old('is_active', (int) $user->is_active) === '0' ? 'selected' : '' }}>
                                    Nonaktif — Pengguna tidak boleh login
                                </option>
                            </select>

                            <p class="mt-2 text-xs text-slate-500">
                                Akun nonaktif tidak dapat melakukan login ke Stockify.
                                Admin tidak dapat menonaktifkan akun yang sedang digunakannya.
                            </p>
                        </div>

                        <!-- PASSWORD -->
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                Password Baru
                                <span class="font-normal text-slate-400">(Opsional)</span>
                            </label>
                            <input type="password" name="password"
                                   placeholder="Kosongkan jika tidak ingin mengganti password"
                                   class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-sm outline-none focus:border-cyan-600 focus:bg-white focus:ring-4 focus:ring-cyan-100">
                            <p class="mt-2 text-xs text-slate-500">
                                Password baru minimal 8 karakter.
                            </p>
                        </div>

                        <!-- TOMBOL -->
                        <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-7 sm:flex-row sm:justify-end">
                            <a href="{{ route('users.index') }}"
                               class="rounded-xl border border-slate-200 px-6 py-3.5 text-center text-sm font-semibold text-slate-600 hover:bg-slate-50">
                                Batal
                            </a>

                            <button type="submit"
                                    class="rounded-xl bg-gradient-to-r from-[#164E63] to-[#19758C] px-7 py-3.5 text-sm font-bold text-white shadow-lg shadow-cyan-900/20 transition hover:-translate-y-0.5">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <p class="mt-6 text-center text-xs text-slate-400">
                © {{ date('Y') }} Stockify · Inventory Management System
            </p>

        </div>
    </div>
</body>
</html>
