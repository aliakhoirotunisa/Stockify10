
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
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f7fa;
            color: #243746;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 18px;
            background: #102a43;
            color: white;
            overflow-y: auto;
        }

        .brand {
            font-size: 25px;
            font-weight: bold;
            margin: 5px 10px 35px;
            letter-spacing: .5px;
        }

        .brand span {
            color: #42b7cf;
        }

        .menu-title {
            margin: 22px 10px 10px;
            color: #9fb5c8;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1.2px;
        }

        .menu a {
            display: block;
            padding: 12px 14px;
            margin: 5px 0;
            border-radius: 9px;
            color: #dce8f1;
            text-decoration: none;
            font-size: 14px;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: #19758c;
            color: white;
        }

        .logout-form {
            margin-top: 30px;
        }

        .logout-btn {
            width: 100%;
            padding: 12px;
            border: 1px solid #66849b;
            border-radius: 9px;
            background: transparent;
            color: white;
            cursor: pointer;
            text-align: left;
            font-size: 14px;
        }

        .logout-btn:hover {
            background: #164e63;
        }

        .main {
            margin-left: 250px;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 28px;
        }

        .topbar h1 {
            color: #102a43;
            font-size: 27px;
            margin-bottom: 7px;
        }

        .subtitle {
            color: #718096;
            font-size: 14px;
        }

        .admin-label {
            background: #e0f2f7;
            color: #126078;
            padding: 10px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .alert {
            padding: 14px 17px;
            border-radius: 9px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .alert-success {
            background: #e5f7ed;
            color: #176b3a;
            border: 1px solid #b8e6ca;
        }

        .alert-error {
            background: #fff0f0;
            color: #a52a2a;
            border: 1px solid #f2c4c4;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 17px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            padding: 21px;
            border-radius: 13px;
            box-shadow: 0 3px 12px rgba(16, 42, 67, .05);
            border: 1px solid #e7eef3;
        }

        .stat-card p {
            color: #718096;
            font-size: 13px;
            margin-bottom: 12px;
        }

        .stat-card h2 {
            font-size: 28px;
            color: #102a43;
        }

        .stat-icon {
            font-size: 22px;
            margin-bottom: 12px;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 320px minmax(0, 1fr);
            gap: 20px;
            align-items: start;
        }

        .panel {
            background: white;
            padding: 23px;
            border-radius: 13px;
            box-shadow: 0 3px 12px rgba(16, 42, 67, .05);
            border: 1px solid #e7eef3;
        }

        .panel h3 {
            font-size: 18px;
            color: #102a43;
            margin-bottom: 7px;
        }

        .panel-description {
            color: #8493a1;
            font-size: 13px;
            margin-bottom: 22px;
            line-height: 1.5;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            color: #40566b;
            margin-bottom: 8px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #d8e2e9;
            border-radius: 8px;
            outline: none;
            background: white;
            color: #243746;
            font-size: 13px;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: #19758c;
            box-shadow: 0 0 0 3px rgba(25, 117, 140, .1);
        }

        .btn-primary {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: #19758c;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: .2s;
        }

        .btn-primary:hover {
            background: #125d72;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 620px;
        }

        th {
            padding: 14px 12px;
            text-align: left;
            background: #f3f7fa;
            color: #526779;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        td {
            padding: 15px 12px;
            border-bottom: 1px solid #edf1f4;
            font-size: 13px;
            color: #40566b;
        }

        tbody tr:hover {
            background: #f9fbfc;
        }

        .user-name {
            color: #102a43;
            font-weight: bold;
        }

        .role-badge,
        .status-badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .role-admin {
            background: #e9e5ff;
            color: #5942a8;
        }

        .role-manager {
            background: #e0f2f7;
            color: #126078;
        }

        .role-staff {
            background: #fff2dc;
            color: #94600c;
        }

        .status-active {
            background: #e3f7eb;
            color: #187343;
        }

        .status-inactive {
            background: #ffe9e9;
            color: #a52a2a;
        }

        .action-buttons {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .btn-edit,
        .btn-delete {
            display: inline-block;
            padding: 7px 10px;
            border-radius: 7px;
            font-size: 12px;
            text-decoration: none;
            cursor: pointer;
            border: none;
        }

        .btn-edit {
            background: #e0f2f7;
            color: #126078;
        }

        .btn-edit:hover {
            background: #c8e8ef;
        }

        .btn-delete {
            background: #fff0f0;
            color: #b52f2f;
        }

        .btn-delete:hover {
            background: #ffdddd;
        }

        .delete-form {
            display: inline;
        }

        .empty-state {
            padding: 30px;
            text-align: center;
            color: #8493a1;
        }

        @media (max-width: 1100px) {
            .content-grid {
                grid-template-columns: 1fr;
            }

            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 800px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                padding: 18px;
            }

            .brand {
                margin-bottom: 18px;
            }

            .menu {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 4px;
            }

            .menu-title {
                margin-top: 15px;
            }

            .logout-form {
                margin-top: 15px;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }
        }

        @media (max-width: 500px) {
            .stats {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }

            .stat-card {
                padding: 15px;
            }

            .stat-card h2 {
                font-size: 23px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .topbar h1 {
                font-size: 23px;
            }

            .panel {
                padding: 17px;
            }

            .menu {
                grid-template-columns: 1fr 1fr;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <div class="brand">Stock<span>ify</span></div>

        <nav class="menu">
            <div class="menu-title" style="grid-column: 1 / -1;">MENU UTAMA</div>

            <a href="{{ route('dashboard') }}">▦ Dashboard</a>
            <a href="{{ route('products.index') }}">▣ Data Produk</a>
            <a href="{{ route('suppliers.index') }}">♧ Data Supplier</a>
            <a href="{{ route('incomings.index') }}">↓ Barang Masuk</a>
            <a href="{{ route('outgoings.index') }}">↑ Barang Keluar</a>
            <a href="{{ route('stock-opnames.index') }}">▤ Stock Opname</a>
            <a href="{{ route('reports.index') }}">▥ Laporan</a>

            <div class="menu-title" style="grid-column: 1 / -1;">PENGELOLAAN</div>

            <a href="{{ route('users.index') }}" class="active">♙ Manajemen Pengguna</a>
            <a href="{{ route('categories.index') }}">▧ Kategori</a>
            <a href="{{ route('attributes.index') }}">⚙ Atribut</a>
            <a href="{{ route('audit-logs.index') }}">◷ Audit Log</a>
        </nav>

        <form action="{{ route('logout') }}" method="POST" class="logout-form">
            @csrf
            <button type="submit" class="logout-btn">⇥ Keluar</button>
        </form>
    </aside>

    <main class="main">

        <header class="topbar">
            <div>
                <h1>Manajemen Pengguna</h1>
                <p class="subtitle">
                    Kelola akun dan hak akses pengguna Stockify.
                </p>
            </div>

            <div class="admin-label">Administrator</div>
        </header>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <strong>Terjadi kesalahan:</strong>
                <ul style="margin: 8px 0 0 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="stats">
            <div class="stat-card">
                <div class="stat-icon">👥</div>
                <p>Total Pengguna</p>
                <h2>{{ $users->count() }}</h2>
            </div>

            <div class="stat-card">
                <div class="stat-icon">🛡️</div>
                <p>Administrator</p>
                <h2>{{ $users->where('role', 'admin')->count() }}</h2>
            </div>

            <div class="stat-card">
                <div class="stat-icon">📦</div>
                <p>Manajer Gudang</p>
                <h2>{{ $users->where('role', 'manager')->count() }}</h2>
            </div>

            <div class="stat-card">
                <div class="stat-icon">🧑‍💼</div>
                <p>Staff Gudang</p>
                <h2>{{ $users->where('role', 'staff')->count() }}</h2>
            </div>
        </section>

        <section class="content-grid">

            <div class="panel">
                <h3>Tambah Pengguna</h3>
                <p class="panel-description">
                    Masukkan informasi untuk membuat akun pengguna baru.
                </p>

                <form action="{{ route('users.store') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="name">Nama Lengkap</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Masukkan nama lengkap"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="contoh@email.com"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Minimal 8 karakter"
                            minlength="8"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="role">Peran Pengguna</label>
                        <select id="role" name="role" required>
                            <option value="">-- Pilih Peran --</option>
                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>
                                Admin
                            </option>
                            <option value="manager" {{ old('role') == 'manager' ? 'selected' : '' }}>
                                Manajer Gudang
                            </option>
                            <option value="staff" {{ old('role') == 'staff' ? 'selected' : '' }}>
                                Staff Gudang
                            </option>
                        </select>
                    </div>

                    <button type="submit" class="btn-primary">
                        + Tambah Pengguna
                    </button>
                </form>
            </div>

            <div class="panel">
                <h3>Daftar Pengguna</h3>
                <p class="panel-description">
                    Informasi akun, peran, status, dan pengelolaan pengguna.
                </p>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Pengguna</th>
                                <th>Email</th>
                                <th>Peran</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($users as $user)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        <span class="user-name">
                                            {{ $user->name }}
                                        </span>
                                    </td>

                                    <td>{{ $user->email }}</td>

                                    <td>
                                        @if($user->role === 'admin')
                                            <span class="role-badge role-admin">
                                                Admin
                                            </span>
                                        @elseif($user->role === 'manager')
                                            <span class="role-badge role-manager">
                                                Manajer Gudang
                                            </span>
                                        @else
                                            <span class="role-badge role-staff">
                                                Staff Gudang
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        @if($user->is_active)
                                            <span class="status-badge status-active">
                                                Aktif
                                            </span>
                                        @else
                                            <span class="status-badge status-inactive">
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="action-buttons">
                                            <a
                                                href="{{ route('users.edit', $user->id) }}"
                                                class="btn-edit"
                                            >
                                                Edit
                                            </a>

                                            <form
                                                action="{{ route('users.destroy', $user->id) }}"
                                                method="POST"
                                                class="delete-form"
                                                onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn-delete">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="empty-state">
                                        Belum ada data pengguna.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </section>

    </main>

</body>
</html>
