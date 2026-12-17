
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Supplier | Stockify</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            background: #f3f7fb;
            color: #183b56;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            height: 100vh;
            padding: 30px 18px;
            overflow-y: auto;
            color: white;
            background: linear-gradient(180deg, #102a43, #164e63);
        }

        .brand {
            margin: 0 0 8px 12px;
            font-size: 27px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .brand span { color: #42c2d5; }

        .brand-caption {
            margin: 0 0 35px 13px;
            color: #b8d5e1;
            font-size: 11px;
            letter-spacing: 1px;
            line-height: 1.6;
        }

        .menu-title {
            margin: 25px 12px 12px;
            color: #9bb9c9;
            font-size: 11px;
            letter-spacing: 1.5px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 7px;
            padding: 13px 14px;
            border-radius: 10px;
            color: #e2edf3;
            text-decoration: none;
            font-size: 14px;
            transition: .25s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #19758c;
            color: white;
            transform: translateX(3px);
        }

        .main {
            min-height: 100vh;
            margin-left: 250px;
            padding: 32px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            margin-bottom: 27px;
        }

        .eyebrow {
            margin-bottom: 9px;
            color: #19758c;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        h1 {
            margin-bottom: 8px;
            color: #102a43;
            font-size: 32px;
            font-weight: 800;
        }

        .subtitle {
            color: #8294a5;
            font-size: 14px;
            line-height: 1.6;
        }

        .profile {
            padding: 14px 18px;
            border: 1px solid #edf2f7;
            border-radius: 14px;
            background: white;
            box-shadow: 0 5px 18px rgba(16,42,67,.05);
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
        }

        .hero {
            position: relative;
            overflow: hidden;
            margin-bottom: 27px;
            padding: 30px 35px;
            border-radius: 22px;
            color: white;
            background: linear-gradient(115deg, #102a43, #19758c);
            box-shadow: 0 12px 28px rgba(16,42,67,.12);
        }

        .hero::after {
            position: absolute;
            top: -75px;
            right: -25px;
            width: 220px;
            height: 220px;
            border: 22px solid rgba(255,255,255,.07);
            border-radius: 50%;
            content: "";
        }

        .hero-label {
            display: inline-block;
            margin-bottom: 17px;
            padding: 8px 14px;
            border-radius: 30px;
            background: rgba(255,255,255,.17);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .hero h2 {
            position: relative;
            z-index: 1;
            margin-bottom: 10px;
            font-size: 25px;
            font-weight: 600;
        }

        .hero p {
            position: relative;
            z-index: 1;
            color: #e1f1f5;
            font-size: 14px;
            line-height: 1.7;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card {
            padding: 23px;
            border: 1px solid #edf2f7;
            border-radius: 18px;
            background: white;
            box-shadow: 0 5px 20px rgba(16,42,67,.045);
            transition: .2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(16,42,67,.08);
        }

        .stat-icon {
            display: grid;
            width: 47px;
            height: 47px;
            margin-bottom: 17px;
            place-items: center;
            border-radius: 14px;
            background: #e5f5f8;
            font-size: 22px;
        }

        .stat-card p {
            margin-bottom: 8px;
            color: #8294a5;
            font-size: 13px;
        }

        .stat-card h2 {
            color: #102a43;
            font-size: 29px;
            font-weight: 800;
        }

        .card {
            margin-bottom: 24px;
            padding: 27px;
            border: 1px solid #edf2f7;
            border-radius: 19px;
            background: white;
            box-shadow: 0 5px 22px rgba(16,42,67,.045);
        }

        .card-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 23px;
        }

        .card-heading h2 {
            margin-bottom: 7px;
            color: #102a43;
            font-size: 20px;
        }

        .card-heading p {
            color: #8294a5;
            font-size: 13px;
            line-height: 1.6;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            color: #34536c;
            font-size: 13px;
            font-weight: 700;
        }

        input, textarea {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid #dce6ed;
            border-radius: 11px;
            outline: none;
            background: #fbfdff;
            color: #183b56;
            font-size: 13px;
            transition: .2s;
        }

        input:focus, textarea:focus {
            border-color: #19758c;
            background: white;
            box-shadow: 0 0 0 3px rgba(25,117,140,.10);
        }

        input::placeholder, textarea::placeholder {
            color: #a8b6c2;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .address-field { margin-top: 20px; }

        .save-btn {
            margin-top: 22px;
            padding: 14px 22px;
            border: none;
            border-radius: 11px;
            background: linear-gradient(135deg, #19758c, #164e63);
            color: white;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .save-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 16px rgba(25,117,140,.22);
        }

        .success, .error {
            margin-bottom: 20px;
            padding: 15px 18px;
            border-radius: 11px;
            font-size: 13px;
            line-height: 1.6;
        }

        .success {
            background: #e5f7ed;
            color: #237448;
        }

        .error {
            background: #fff0f0;
            color: #bd3838;
        }

        .error ul {
            margin: 8px 0 0 20px;
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 1000px;
            border-collapse: collapse;
        }

        th {
            padding: 16px 14px;
            background: #f1f7fa;
            color: #59768b;
            text-align: left;
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
        }

        th:first-child { border-radius: 9px 0 0 9px; }
        th:last-child { border-radius: 0 9px 9px 0; }

        td {
            padding: 17px 14px;
            border-bottom: 1px solid #edf2f5;
            color: #435e72;
            font-size: 13px;
            vertical-align: middle;
        }

        tbody tr {
            transition: .2s;
        }

        tbody tr:hover {
            background: #f8fbfd;
        }

        .supplier-name {
            color: #102a43;
            font-weight: 750;
        }

        .company-badge {
            display: inline-block;
            padding: 7px 10px;
            border-radius: 8px;
            background: #eaf4f7;
            color: #19758c;
            font-size: 11px;
            font-weight: 700;
        }

        .status {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }

        .status-active {
            background: #e5f7ed;
            color: #237448;
        }

        .status-inactive {
            background: #fff0f0;
            color: #bd3838;
        }

        .edit-btn, .action-btn {
            display: inline-block;
            padding: 9px 12px;
            border: none;
            border-radius: 8px;
            color: white;
            text-decoration: none;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .edit-btn {
            background: #19758c;
        }

        .edit-btn:hover { background: #164e63; }

        .deactivate-btn {
            background: #dc5656;
        }

        .deactivate-btn:hover { background: #c53f3f; }

        .activate-btn {
            background: #237448;
        }

        .activate-btn:hover { background: #185d38; }

        .action-form {
            display: inline-block;
            margin: 3px 0;
        }

        .view-only {
            color: #8294a5;
            font-size: 12px;
            font-style: italic;
        }

        .empty {
            padding: 40px 20px;
            color: #91a2b1;
            text-align: center;
            line-height: 1.8;
        }

        @media (max-width: 1000px) {
            .sidebar { width: 220px; }
            .main {
                margin-left: 220px;
                padding: 25px;
            }
            .stats { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 700px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .brand-caption, .menu-title { display: none; }

            .sidebar a {
                display: inline-flex;
                margin: 3px;
                padding: 10px;
            }

            .main {
                margin-left: 0;
                padding: 18px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .stats { grid-template-columns: 1fr; }
            .form-grid { grid-template-columns: 1fr; }
            .card { padding: 20px; }
            .hero { padding: 25px; }
            h1 { font-size: 26px; }
            .profile { white-space: normal; }
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <div class="brand">Stockify<span>.</span></div>
        <div class="brand-caption">INVENTORY MANAGEMENT SYSTEM</div>

        <div class="menu-title">MENU UTAMA</div>

        <a href="{{ url('/dashboard') }}">▦ Dashboard</a>
        <a href="{{ url('/products') }}">▣ Data Produk</a>

        @if(in_array(auth()->user()->role, ['admin', 'manager']))
            <a href="{{ url('/suppliers') }}" class="active">♙ Data Supplier</a>
        @endif

        <a href="{{ url('/incomings') }}">⇄ Barang Masuk</a>
        <a href="{{ url('/outgoings') }}">⇄ Barang Keluar</a>
        <a href="{{ url('/stock-opnames') }}">▤ Stock Opname</a>

        <div class="menu-title">AKUN</div>
        <a href="{{ url('/dashboard') }}">⚙ Kembali ke Dashboard</a>
    </aside>

    <main class="main">

        <div class="topbar">
            <div>
                <div class="eyebrow">PENGELOLAAN DATA / MASTER DATA</div>
                <h1>Data Supplier</h1>
                <p class="subtitle">
                    Kelola informasi pemasok dan hubungan kerja sama dengan mudah.
                </p>
            </div>

            <div class="profile">✦ Sistem Persediaan Stockify</div>
        </div>

        @if(session('success'))
            <div class="success">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="error">
                <strong>Periksa kembali data yang dimasukkan:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @php
            $totalSuppliers = $suppliers->count();
            $totalActiveSuppliers = $suppliers->where('is_active', true)->count();
            $totalInactiveSuppliers = $suppliers->where('is_active', false)->count();

            $totalCompanies = $suppliers
                ->whereNotNull('company')
                ->filter(function ($supplier) {
                    return trim($supplier->company) !== '';
                })
                ->count();

            $totalEmails = $suppliers
                ->whereNotNull('email')
                ->filter(function ($supplier) {
                    return trim($supplier->email) !== '';
                })
                ->count();
        @endphp

        <section class="hero">
            <span class="hero-label">MASTER DATA</span>
            <h2>Pengelolaan Supplier Stockify</h2>
            <p>
                Kelola informasi pemasok, perusahaan, kontak, dan alamat
                agar kebutuhan persediaan barang lebih terorganisasi.
            </p>
        </section>

        <section class="stats">
            <div class="stat-card">
                <div class="stat-icon">🤝</div>
                <p>Total Supplier</p>
                <h2>{{ $totalSuppliers }}</h2>
            </div>

            <div class="stat-card">
                <div class="stat-icon">✓</div>
                <p>Supplier Aktif</p>
                <h2>{{ $totalActiveSuppliers }}</h2>
            </div>

            <div class="stat-card">
                <div class="stat-icon">⏸</div>
                <p>Supplier Nonaktif</p>
                <h2>{{ $totalInactiveSuppliers }}</h2>
            </div>

            <div class="stat-card">
                <div class="stat-icon">🏢</div>
                <p>Supplier dengan Perusahaan</p>
                <h2>{{ $totalCompanies }}</h2>
            </div>

            <div class="stat-card">
                <div class="stat-icon">✉️</div>
                <p>Supplier dengan Email</p>
                <h2>{{ $totalEmails }}</h2>
            </div>
        </section>

        {{-- Form tambah supplier hanya untuk Admin --}}
        @if(auth()->user()->role === 'admin')
            <section class="card">
                <div class="card-heading">
                    <div>
                        <h2>＋ Tambah Supplier Baru</h2>
                        <p>
                            Masukkan informasi pemasok yang ingin ditambahkan
                            ke sistem Stockify.
                        </p>
                    </div>
                </div>

                <form action="{{ url('/suppliers') }}" method="POST">
                    @csrf

                    <div class="form-grid">
                        <div>
                            <label>Nama Supplier</label>
                            <input
                                type="text"
                                name="name"
                                placeholder="Contoh: Bapak Andi"
                                value="{{ old('name') }}"
                                required
                            >
                        </div>

                        <div>
                            <label>Nama Perusahaan</label>
                            <input
                                type="text"
                                name="company"
                                placeholder="Contoh: PT Sumber Sandang"
                                value="{{ old('company') }}"
                            >
                        </div>

                        <div>
                            <label>Nomor Telepon</label>
                            <input
                                type="text"
                                name="phone"
                                placeholder="Contoh: 081234567890"
                                value="{{ old('phone') }}"
                                required
                            >
                        </div>

                        <div>
                            <label>Email</label>
                            <input
                                type="email"
                                name="email"
                                placeholder="Contoh: supplier@email.com"
                                value="{{ old('email') }}"
                            >
                        </div>
                    </div>

                    <div class="address-field">
                        <label>Alamat Supplier</label>
                        <textarea
                            name="address"
                            rows="3"
                            placeholder="Masukkan alamat lengkap supplier"
                        >{{ old('address') }}</textarea>
                    </div>

                    <button type="submit" class="save-btn">
                        ＋ Simpan Supplier
                    </button>
                </form>
            </section>
        @endif

        <section class="card">
            <div class="card-heading">
                <div>
                    <h2>Daftar Supplier</h2>
                    <p>
                        Supplier aktif dan nonaktif tetap ditampilkan agar
                        riwayat data dan transaksi tetap terjaga.
                    </p>
                </div>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Supplier</th>
                            <th>Perusahaan</th>
                            <th>Telepon</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($suppliers as $index => $supplier)
                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td class="supplier-name">
                                    {{ $supplier->name }}
                                </td>

                                <td>
                                    <span class="company-badge">
                                        {{ $supplier->company ?: '-' }}
                                    </span>
                                </td>

                                <td>{{ $supplier->phone }}</td>

                                <td>{{ $supplier->email ?: '-' }}</td>

                                <td>
                                    @if($supplier->is_active)
                                        <span class="status status-active">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="status status-inactive">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if(auth()->user()->role === 'admin')
                                        <a
                                            class="edit-btn"
                                            href="{{ route('suppliers.edit', $supplier->id) }}"
                                        >
                                            Edit
                                        </a>

                                        @if($supplier->is_active)
                                            <form
                                                action="{{ route('suppliers.deactivate', $supplier->id) }}"
                                                method="POST"
                                                class="action-form"
                                                onsubmit="return confirm('Nonaktifkan supplier ini? Riwayat transaksi tetap tersimpan.')"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit" class="action-btn deactivate-btn">
                                                    Nonaktifkan
                                                </button>
                                            </form>
                                        @else
                                            <form
                                                action="{{ route('suppliers.activate', $supplier->id) }}"
                                                method="POST"
                                                class="action-form"
                                                onsubmit="return confirm('Aktifkan kembali supplier ini?')"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit" class="action-btn activate-btn">
                                                    Aktifkan
                                                </button>
                                            </form>
                                        @endif
                                    @else
                                        <span class="view-only">Hanya melihat</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="empty">
                                    <div style="font-size:30px;">🤝</div>
                                    <strong>Belum ada data supplier</strong>
                                    <br>
                                    Silakan hubungi Admin jika perlu menambahkan supplier.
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
