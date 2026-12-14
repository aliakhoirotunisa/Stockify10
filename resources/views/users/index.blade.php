
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pengguna | Stockify</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            background: #f3f7fa;
            font-family: Arial, sans-serif;
            margin: 0;
        }

        .sidebar {
            background: #102a43;
            min-height: 100vh;
        }

        .main-content {
            margin-left: 250px;
            padding: 35px;
        }

        .panel {
            background: white;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 4px 18px rgba(16,42,67,.06);
        }

        .field {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #d8e1e8;
            border-radius: 9px;
            margin-top: 7px;
        }

        .btn {
            background: #19758c;
            color: white;
            padding: 11px 18px;
            border-radius: 9px;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            background: #145e72;
        }

        .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .status-active {
            background: #dcfce7;
            color: #166534;
        }

        .status-inactive {
            background: #fee2e2;
            color: #991b1b;
        }

        @media(max-width: 800px) {
            .sidebar {
                position: static !important;
                width: 100% !important;
                min-height: auto;
            }

            .main-content {
                margin-left: 0;
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar" style="width:250px; position:fixed; top:0; left:0; padding:28px 20px; color:white;">
    <h2 style="font-size:25px; font-weight:bold;">Stockify</h2>
    <p style="color:#a9c2d3; margin-top:5px;">Inventory Management</p>

    <div style="margin-top:45px; display:grid; gap:12px;">
        <a href="{{ route('dashboard') }}" style="color:white; text-decoration:none; padding:12px;">Dashboard</a>
        <a href="{{ route('products.index') }}" style="color:white; text-decoration:none; padding:12px;">Data Produk</a>
        <a href="{{ route('suppliers.index') }}" style="color:white; text-decoration:none; padding:12px;">Data Supplier</a>
        <a href="{{ route('incomings.index') }}" style="color:white; text-decoration:none; padding:12px;">Barang Masuk</a>
        <a href="{{ route('outgoings.index') }}" style="color:white; text-decoration:none; padding:12px;">Barang Keluar</a>
        <a href="{{ route('stock-opnames.index') }}" style="color:white; text-decoration:none; padding:12px;">Stock Opname</a>
        <a href="{{ route('reports.index') }}" style="color:white; text-decoration:none; padding:12px;">Laporan</a>
        <a href="{{ route('users.index') }}" style="background:#19758c; color:white; text-decoration:none; padding:12px; border-radius:9px;">Manajemen Pengguna</a>
    </div>

    <form action="{{ route('logout') }}" method="POST" style="margin-top:40px;">
        @csrf
        <button class="btn" type="submit">Keluar</button>
    </form>
</aside>

<main class="main-content">

    <div style="margin-bottom:28px;">
        <p style="color:#19758c; font-weight:bold;">PENGELOLAAN AKUN</p>
        <h1 style="font-size:30px; font-weight:bold; color:#102a43;">Manajemen Pengguna</h1>
        <p style="color:#64748b; margin-top:6px;">Kelola akun, status, dan hak akses pengguna Stockify.</p>
    </div>

    @if(session('success'))
        <div style="background:#dcfce7; color:#166534; padding:13px; border-radius:9px; margin-bottom:18px;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background:#fee2e2; color:#991b1b; padding:13px; border-radius:9px; margin-bottom:18px;">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div style="background:#fee2e2; color:#991b1b; padding:13px; border-radius:9px; margin-bottom:18px;">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="panel" style="margin-bottom:25px;">
        <h2 style="font-size:20px; font-weight:bold; color:#102a43; margin-bottom:18px;">
            Tambah Pengguna Baru
        </h2>

        <form action="{{ route('users.store') }}" method="POST">
            @csrf

            <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:16px;">

                <div>
                    <label>Nama Lengkap</label>
                    <input class="field" type="text" name="name" value="{{ old('name') }}" required>
                </div>

                <div>
                    <label>Email</label>
                    <input class="field" type="email" name="email" value="{{ old('email') }}" required>
                </div>

                <div>
                    <label>Password</label>
                    <input class="field" type="password" name="password" minlength="8" required>
                </div>

                <div>
                    <label>Role / Hak Akses</label>
                    <select class="field" name="role" required>
                        <option value="">Pilih Role</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="manager" {{ old('role') === 'manager' ? 'selected' : '' }}>Manajer Gudang</option>
                        <option value="staff" {{ old('role') === 'staff' ? 'selected' : '' }}>Staff Gudang</option>
                    </select>
                </div>

            </div>

            <button class="btn" type="submit" style="margin-top:20px;">
                + Tambah Pengguna
            </button>
        </form>
    </section>

    <section class="panel">
        <h2 style="font-size:20px; font-weight:bold; color:#102a43; margin-bottom:18px;">
            Daftar Pengguna
        </h2>

        <div style="overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse; min-width:800px;">

                <thead>
                    <tr style="background:#edf4f7; color:#102a43;">
                        <th style="padding:14px; text-align:left;">No.</th>
                        <th style="padding:14px; text-align:left;">Nama</th>
                        <th style="padding:14px; text-align:left;">Email</th>
                        <th style="padding:14px; text-align:left;">Role</th>
                        <th style="padding:14px; text-align:left;">Status Akun</th>
                        <th style="padding:14px; text-align:left;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $user)
                        <tr style="border-bottom:1px solid #e2e8f0;">

                            <td style="padding:14px;">{{ $loop->iteration }}</td>

                            <td style="padding:14px; font-weight:bold; color:#102a43;">
                                {{ $user->name }}
                            </td>

                            <td style="padding:14px;">
                                {{ $user->email }}
                            </td>

                            <td style="padding:14px;">
                                @if($user->role === 'admin')
                                    Admin
                                @elseif($user->role === 'manager')
                                    Manajer Gudang
                                @else
                                    Staff Gudang
                                @endif
                            </td>

                            <td style="padding:14px;">
                                @if($user->is_active)
                                    <span class="status status-active">
                                        Aktif
                                    </span>
                                @else
                                    <span class="status status-inactive">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td style="padding:14px; white-space:nowrap;">
                                <a href="{{ route('users.edit', $user->id) }}"
                                   style="color:#19758c; font-weight:bold; text-decoration:none;">
                                    Edit
                                </a>

                                <form action="{{ route('users.destroy', $user->id) }}"
                                      method="POST"
                                      style="display:inline;"
                                      onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            style="color:#dc2626; background:none; border:none; cursor:pointer; margin-left:10px;">
                                        Hapus
                                    </button>
                                </form>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="padding:20px; text-align:center; color:#64748b;">
                                Belum ada pengguna.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </section>

</main>

</body>
</html>
