<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pengguna | Stockify</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --navy: #102A43;
            --navy-light: #164E63;
            --teal: #19758C;
            --cyan: #42B4C7;
            --background: #F3F7FA;
            --text: #243746;
            --muted: #718096;
            --border: #E7EEF3;
            --white: #FFFFFF;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            background: var(--background);
            color: var(--text);
            min-height: 100vh;
        }

        button, input, select {
            font: inherit;
        }

        [hidden] {
            display: none !important;
        }

        /* SIDEBAR */

        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            padding: 26px 18px;
            background: linear-gradient(180deg, #102A43, #123B53);
            color: white;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            z-index: 100;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 4px 10px;
            margin-bottom: 42px;
        }

        .brand-mark {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: linear-gradient(135deg, #19758C, #42B4C7);
            font-weight: 800;
            font-size: 21px;
            color: white;
        }

        .brand-name {
            font-size: 23px;
            font-weight: 800;
            letter-spacing: -.5px;
        }

        .brand-name span {
            color: var(--cyan);
        }

        .menu-title {
            margin: 18px 10px 12px;
            color: #91AABD;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 12px;
            border-radius: 10px;
            color: #DCE8F1;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: .2s ease;
        }

        .menu a:hover {
            background: rgba(255,255,255,.09);
            color: white;
        }

        .menu a.active {
            background: linear-gradient(100deg, #19758C, #165C73);
            color: white;
            box-shadow: 0 5px 14px rgba(0,0,0,.13);
        }

        .nav-icon {
            width: 30px;
            height: 30px;
            display: grid;
            place-items: center;
            border-radius: 8px;
            background: rgba(255,255,255,.08);
            color: #9DD9E3;
            font-size: 10px;
            font-weight: 800;
            flex-shrink: 0;
        }

        .menu a.active .nav-icon {
            color: white;
            background: rgba(255,255,255,.17);
        }

        .logout-form {
            margin-top: auto;
            padding-top: 25px;
        }

        .logout-btn {
            width: 100%;
            padding: 12px;
            border: 1px solid rgba(255,255,255,.22);
            border-radius: 10px;
            background: transparent;
            color: white;
            cursor: pointer;
            text-align: left;
            font-size: 13px;
            transition: .2s;
        }

        .logout-btn:hover {
            background: #164E63;
        }

        /* MAIN CONTENT */

        .main {
            margin-left: 260px;
            padding: 34px 38px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 29px;
        }

        .eyebrow {
            color: var(--teal);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.6px;
            margin-bottom: 8px;
        }

        .topbar h1 {
            color: var(--navy);
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -.7px;
            margin-bottom: 7px;
        }

        .subtitle {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.6;
        }

        .admin-label {
            display: flex;
            align-items: center;
            gap: 9px;
            background: white;
            color: var(--navy);
            padding: 10px 15px;
            border: 1px solid var(--border);
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            box-shadow: 0 3px 12px rgba(16,42,67,.04);
        }

        .admin-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #20A36B;
        }

        /* ALERT */

        .alert {
            padding: 14px 17px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 13px;
            line-height: 1.6;
        }

        .alert-success {
            background: #E7F7EF;
            color: #176B3A;
            border: 1px solid #B8E6CA;
        }

        .alert-error {
            background: #FFF0F0;
            color: #A52A2A;
            border: 1px solid #F2C4C4;
        }

        /* STATISTICS */

        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 17px;
            margin-bottom: 25px;
        }

        .stat-card {
            position: relative;
            background: white;
            padding: 21px;
            border: 1px solid var(--border);
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(16,42,67,.035);
            transition: .2s;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 9px 22px rgba(16,42,67,.08);
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 900;
        }

        .icon-total {
            background: #E4F3F7;
            color: #19758C;
        }

        .icon-admin {
            background: #EEEAFE;
            color: #6951B2;
        }

        .icon-manager {
            background: #E0F2F7;
            color: #126078;
        }

        .icon-staff {
            background: #FFF2DC;
            color: #94600C;
        }

        .stat-label {
            color: var(--muted);
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .stat-value {
            color: var(--navy);
            font-size: 29px;
            font-weight: 800;
            letter-spacing: -.7px;
        }

        .stat-description {
            color: #9AA8B4;
            font-size: 11px;
            margin-top: 6px;
        }

        /* CONTENT GRID */

        .content-grid {
            display: grid;
            grid-template-columns: minmax(275px, 320px) minmax(0, 1fr);
            gap: 20px;
            align-items: start;
        }

        .panel {
            background: white;
            padding: 23px;
            border: 1px solid var(--border);
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(16,42,67,.035);
            min-width: 0;
        }

        .panel-heading {
            margin-bottom: 21px;
        }

        .panel-heading h3 {
            color: var(--navy);
            font-size: 17px;
            font-weight: 800;
            margin-bottom: 7px;
        }

        .panel-description {
            color: #8292A1;
            font-size: 12px;
            line-height: 1.6;
        }

        /* FORM */

        .form-group {
            margin-bottom: 17px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #40566B;
            margin-bottom: 8px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid #DAE4EB;
            border-radius: 9px;
            outline: none;
            background: #FBFCFD;
            color: var(--text);
            font-size: 12px;
            transition: .2s;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: var(--teal);
            background: white;
            box-shadow: 0 0 0 3px rgba(25,117,140,.10);
        }

        .form-group input::placeholder {
            color: #A2AFBA;
        }

        .btn-primary {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 9px;
            background: linear-gradient(105deg, #164E63, #19758C);
            color: white;
            font-weight: 700;
            font-size: 12px;
            cursor: pointer;
            transition: .2s;
            box-shadow: 0 5px 12px rgba(25,117,140,.15);
        }

        .btn-primary:hover {
            background: linear-gradient(105deg, #123E53, #125D72);
            transform: translateY(-1px);
        }

        /* TABLE */

        .table-panel {
            overflow: hidden;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .table-header h3 {
            color: var(--navy);
            font-size: 17px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .table-header p {
            color: #8292A1;
            font-size: 12px;
        }

        .user-count {
            background: #E7F3F6;
            color: #126078;
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .search-box {
            position: relative;
            width: 100%;
            margin-bottom: 17px;
        }

        .search-box input {
            width: 100%;
            padding: 12px 14px 12px 39px;
            border: 1px solid #E1E8EE;
            border-radius: 9px;
            background: #FBFCFD;
            outline: none;
            font-size: 12px;
            color: var(--text);
            transition: .2s;
        }

        .search-box input:focus {
            border-color: var(--teal);
            box-shadow: 0 0 0 3px rgba(25,117,140,.08);
            background: white;
        }

        .search-symbol {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #8493A1;
            font-size: 15px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #E9EEF2;
            border-radius: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th {
            padding: 14px 13px;
            text-align: left;
            background: #F5F8FA;
            color: #617486;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .7px;
            white-space: nowrap;
        }

        td {
            padding: 14px 13px;
            border-bottom: 1px solid #EDF1F4;
            font-size: 12px;
            color: #526779;
            vertical-align: middle;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #F8FBFC;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 150px;
        }

        .user-avatar {
            width: 35px;
            height: 35px;
            display: grid;
            place-items: center;
            border-radius: 10px;
            background: #E2F1F5;
            color: #126078;
            font-size: 13px;
            font-weight: 800;
            flex-shrink: 0;
        }

        .user-name {
            color: var(--navy);
            font-weight: 700;
            font-size: 12px;
        }

        .role-badge,
        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }

        .role-admin {
            background: #EEEAFE;
            color: #6248A9;
        }

        .role-manager {
            background: #E0F2F7;
            color: #126078;
        }

        .role-staff {
            background: #FFF2DC;
            color: #94600C;
        }

        .status-badge {
            gap: 6px;
        }

        .status-badge::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .status-active {
            background: #E3F7EB;
            color: #187343;
        }

        .status-inactive {
            background: #FFE9E9;
            color: #A52A2A;
        }

        /* ACTIONS */

        .action-buttons {
            display: flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        .btn-edit,
        .btn-delete {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 10px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: .2s;
        }

        .btn-edit {
            background: #E0F2F7;
            color: #126078;
        }

        .btn-edit:hover {
            background: #C8E8EF;
        }

        .btn-delete {
            background: #FFF0F0;
            color: #B52F2F;
        }

        .btn-delete:hover {
            background: #FFDDDD;
        }

        .delete-form {
            display: inline;
        }

        .empty-state {
            padding: 35px 20px;
            text-align: center;
            color: #8493A1;
            font-size: 12px;
        }

        .empty-icon {
            display: block;
            color: #42B4C7;
            font-size: 26px;
            font-weight: 800;
            margin-bottom: 9px;
        }

        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0,0,0,0);
            white-space: nowrap;
            border: 0;
        }

        /* RESPONSIVE */

        @media (max-width: 1250px) {
            .main {
                padding: 28px 25px;
            }

            .content-grid {
                grid-template-columns: 1fr;
            }

            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 800px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                padding: 17px;
            }

            .brand {
                margin-bottom: 20px;
            }

            .menu {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 5px;
            }

            .menu-title {
                grid-column: 1 / -1;
            }

            .logout-form {
                margin-top: 18px;
                padding-top: 10px;
            }

            .main {
                margin-left: 0;
                padding: 22px 17px;
            }
        }

        @media (max-width: 500px) {
            .stats {
                gap: 10px;
            }

            .stat-card {
                padding: 15px;
            }

            .stat-value {
                font-size: 24px;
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

            .menu a {
                font-size: 11px;
                padding: 9px;
                gap: 7px;
            }

            .nav-icon {
                width: 26px;
                height: 26px;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <div class="brand">
            <div class="brand-mark">S</div>
            <div class="brand-name">Stock<span>ify</span></div>
        </div>

        <nav class="menu" aria-label="Navigasi utama">

            <div class="menu-title">MENU UTAMA</div>

            <a href="{{ route('dashboard') }}">
                <span class="nav-icon">DB</span>
                Dashboard
            </a>

            <a href="{{ route('products.index') }}">
                <span class="nav-icon">PR</span>
                Data Produk
            </a>

            <a href="{{ route('suppliers.index') }}">
                <span class="nav-icon">SP</span>
                Data Supplier
            </a>

            <a href="{{ route('incomings.index') }}">
                <span class="nav-icon">BM</span>
                Barang Masuk
            </a>

            <a href="{{ route('outgoings.index') }}">
                <span class="nav-icon">BK</span>
                Barang Keluar
            </a>

            <a href="{{ route('stock-opnames.index') }}">
                <span class="nav-icon">SO</span>
                Stock Opname
            </a>

            <a href="{{ route('reports.index') }}">
                <span class="nav-icon">LP</span>
                Laporan
            </a>

            <div class="menu-title">PENGELOLAAN</div>

            <a href="{{ route('users.index') }}"
               class="active"
               aria-current="page">
                <span class="nav-icon">US</span>
                Manajemen Pengguna
            </a>

            <a href="{{ route('categories.index') }}">
                <span class="nav-icon">KT</span>
                Kategori
            </a>

            <a href="{{ route('attributes.index') }}">
                <span class="nav-icon">AT</span>
                Atribut
            </a>

            <a href="{{ route('audit-logs.index') }}">
                <span class="nav-icon">AL</span>
                Audit Log
            </a>

        </nav>

        <form action="{{ route('logout') }}" method="POST" class="logout-form">
            @csrf
            <button type="submit" class="logout-btn">
                Keluar dari Stockify
            </button>
        </form>
    </aside>

    <main class="main">

        <header class="topbar">
            <div>
                <div class="eyebrow">PENGELOLAAN SISTEM</div>
                <h1>Manajemen Pengguna</h1>
                <p class="subtitle">
                    Kelola akun, peran, dan hak akses pengguna Stockify.
                </p>
            </div>

            <div class="admin-label">
                <span class="admin-dot"></span>
                Administrator
            </div>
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

        {{-- STATISTIK PENGGUNA --}}

        <section class="stats">

            <div class="stat-card">
                <div class="stat-top">
                    <p class="stat-label">Total Pengguna</p>
                    <div class="stat-icon icon-total">USR</div>
                </div>
                <h2 class="stat-value">{{ $users->count() }}</h2>
                <p class="stat-description">Seluruh akun terdaftar</p>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <p class="stat-label">Administrator</p>
                    <div class="stat-icon icon-admin">ADM</div>
                </div>
                <h2 class="stat-value">
                    {{ $users->where('role', 'admin')->count() }}
                </h2>
                <p class="stat-description">Pengelola sistem</p>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <p class="stat-label">Manajer Gudang</p>
                    <div class="stat-icon icon-manager">MGR</div>
                </div>
                <h2 class="stat-value">
                    {{ $users->where('role', 'manager')->count() }}
                </h2>
                <p class="stat-description">Pengelola operasional gudang</p>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <p class="stat-label">Staff Gudang</p>
                    <div class="stat-icon icon-staff">STF</div>
                </div>
                <h2 class="stat-value">
                    {{ $users->where('role', 'staff')->count() }}
                </h2>
                <p class="stat-description">Pelaksana kegiatan gudang</p>
            </div>

        </section>

        {{-- FORM DAN DAFTAR PENGGUNA --}}

        <section class="content-grid">

            {{-- TAMBAH PENGGUNA --}}

            <div class="panel">

                <div class="panel-heading">
                    <h3>Tambah Pengguna</h3>
                    <p class="panel-description">
                        Buat akun baru dan tentukan peran pengguna dalam sistem.
                    </p>
                </div>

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
                            <option value="">Pilih peran pengguna</option>

                            <option value="admin"
                                {{ old('role') == 'admin' ? 'selected' : '' }}>
                                Admin
                            </option>

                            <option value="manager"
                                {{ old('role') == 'manager' ? 'selected' : '' }}>
                                Manajer Gudang
                            </option>

                            <option value="staff"
                                {{ old('role') == 'staff' ? 'selected' : '' }}>
                                Staff Gudang
                            </option>
                        </select>
                    </div>

                    <button type="submit" class="btn-primary">
                        + Tambah Pengguna
                    </button>
                </form>

            </div>

            {{-- DAFTAR PENGGUNA --}}

            <div class="panel table-panel">

                <div class="table-header">
                    <div>
                        <h3>Daftar Pengguna</h3>
                        <p>Informasi akun, peran, status, dan tindakan.</p>
                    </div>

                    <span class="user-count">
                        <span id="visibleUserCount">{{ $users->count() }}</span>
                        Pengguna
                    </span>
                </div>

                <div class="search-box">
                    <label for="userSearch" class="sr-only">
                        Cari pengguna
                    </label>
                    <span class="search-symbol">⌕</span>
                    <input
                        type="search"
                        id="userSearch"
                        placeholder="Cari nama, email, peran, atau status..."
                        autocomplete="off"
                    >
                </div>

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

                                <tr
                                    data-user-row
                                    data-search="{{ strtolower($user->name . ' ' . $user->email . ' ' . $user->role . ' ' . ($user->is_active ? 'aktif' : 'nonaktif')) }}"
                                >

                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        <div class="user-info">
                                            <div class="user-avatar">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>

                                            <span class="user-name">
                                                {{ $user->name }}
                                            </span>
                                        </div>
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

                                                <button
                                                    type="submit"
                                                    class="btn-delete"
                                                >
                                                    Hapus
                                                </button>
                                            </form>

                                        </div>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="empty-state">
                                        <span class="empty-icon">+</span>
                                        Belum ada data pengguna.
                                    </td>
                                </tr>

                            @endforelse

                            <tr id="searchEmptyState" hidden>
                                <td colspan="6" class="empty-state">
                                    Pengguna yang dicari tidak ditemukan.
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>

            </div>

        </section>

    </main>

    {{-- PENCARIAN PENGGUNA --}}

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('userSearch');
            const rows = Array.from(
                document.querySelectorAll('[data-user-row]')
            );

            const emptyState = document.getElementById('searchEmptyState');
            const visibleCount = document.getElementById('visibleUserCount');

            if (!searchInput) return;

            function filterUsers() {
                const keyword = searchInput.value
                    .trim()
                    .toLowerCase();

                let visible = 0;

                rows.forEach(function (row) {
                    const searchText = row.dataset.search.toLowerCase();
                    const matched = searchText.includes(keyword);

                    row.hidden = !matched;

                    if (matched) {
                        visible++;
                    }
                });

                if (emptyState) {
                    emptyState.hidden = visible !== 0 || rows.length === 0;
                }

                if (visibleCount) {
                    visibleCount.textContent = visible;
                }
            }

            searchInput.addEventListener('input', filterUsers);
            filterUsers();
        });
    </script>

</body>
</html>