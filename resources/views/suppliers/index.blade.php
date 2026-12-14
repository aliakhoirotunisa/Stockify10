```blade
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
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: linear-gradient(180deg, #102a43, #164e63);
            padding: 30px 18px;
            color: white;
        }

        .brand {
            font-size: 27px;
            font-weight: 800;
            letter-spacing: 1px;
            margin: 0 0 8px 12px;
        }

        .brand span {
            color: #42c2d5;
        }

        .brand-caption {
            font-size: 11px;
            color: #b8d5e1;
            margin: 0 0 35px 13px;
            letter-spacing: 1px;
        }

        .menu-title {
            color: #9bb9c9;
            font-size: 11px;
            margin: 20px 12px 12px;
            letter-spacing: 1.5px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #e2edf3;
            text-decoration: none;
            padding: 13px 14px;
            margin-bottom: 7px;
            border-radius: 10px;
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
            margin-left: 250px;
            padding: 32px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 28px;
        }

        .breadcrumb {
            color: #7890a3;
            font-size: 12px;
            margin-bottom: 7px;
        }

        h1 {
            font-size: 29px;
            color: #102a43;
            margin-bottom: 7px;
        }

        .subtitle {
            color: #8294a5;
            font-size: 14px;
        }

        .profile {
            background: white;
            padding: 13px 17px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(16,42,67,.05);
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin: 25px 0;
        }

        .stat-card {
            background: white;
            padding: 22px;
            border-radius: 16px;
            box-shadow: 0 5px 20px rgba(16,42,67,.045);
            border: 1px solid #edf2f7;
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            background: #e5f5f8;
            border-radius: 12px;
            font-size: 21px;
            margin-bottom: 15px;
        }

        .stat-card p {
            color: #8294a5;
            font-size: 13px;
            margin-bottom: 7px;
        }

        .stat-card h2 {
            color: #102a43;
            font-size: 25px;
        }

        .card {
            background: white;
            padding: 26px;
            border-radius: 17px;
            margin-bottom: 24px;
            box-shadow: 0 5px 22px rgba(16,42,67,.045);
            border: 1px solid #edf2f7;
        }

        .card-heading {
            margin-bottom: 22px;
        }

        .card-heading h2 {
            font-size: 19px;
            color: #102a43;
            margin-bottom: 6px;
        }

        .card-heading p {
            font-size: 13px;
            color: #8294a5;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 19px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 650;
            margin-bottom: 9px;
            color: #34536c;
        }

        input, textarea {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #dce6ed;
            border-radius: 10px;
            outline: none;
            font-size: 13px;
            background: #fbfdff;
            transition: .2s;
        }

        textarea {
            resize: vertical;
            min-height: 95px;
        }

        input:focus, textarea:focus {
            border-color: #19758c;
            box-shadow: 0 0 0 3px rgba(25,117,140,.10);
            background: white;
        }

        input::placeholder, textarea::placeholder {
            color: #a8b6c2;
        }

        .address-field {
            margin-top: 19px;
        }

        .save-btn {
            margin-top: 23px;
            padding: 13px 23px;
            background: linear-gradient(135deg, #19758c, #164e63);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 650;
            cursor: pointer;
            transition: .2s;
        }

        .save-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(25,117,140,.2);
        }

        .success {
            background: #e5f7ed;
            color: #237448;
            padding: 14px 17px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .error {
            background: #fff0f0;
            color: #bd3838;
            padding: 14px 25px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        th {
            background: #f1f7fa;
            color: #59768b;
            font-size: 12px;
            font-weight: 700;
            text-align: left;
            padding: 15px 13px;
        }

        td {
            padding: 15px 13px;
            border-bottom: 1px solid #edf2f5;
            font-size: 13px;
            color: #435e72;
        }

        tbody tr:hover {
            background: #f8fbfd;
        }

        .supplier-name {
            color: #102a43;
            font-weight: 700;
        }

        .company-badge {
            display: inline-block;
            background: #eaf4f7;
            color: #19758c;
            padding: 6px 9px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 650;
        }

        .edit-btn {
            display: inline-block;
            background: #19758c;
            color: white;
            padding: 8px 11px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 11px;
        }

        .delete-btn {
            background: #dc5656;
            color: white;
            padding: 8px 11px;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-size: 11px;
            margin-left: 4px;
        }

        .view-only {
            color: #8294a5;
            font-size: 12px;
            font-style: italic;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #91a2b1;
        }

        @media (max-width: 900px) {
            .sidebar {
                width: 200px;
            }

            .main {
                margin-left: 200px;
                padding: 22px;
            }

            .stats {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 650px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .sidebar a {
                display: inline-flex;
                margin: 3px;
                padding: 10px;
            }

            .brand-caption, .menu-title {
                display: none;
            }

            .main {
                margin-left: 0;
                padding: 18px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .card {
                padding: 19px;
            }

            h1 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <div class="brand">Stockify<span>.</span></div>
        <div class="brand-caption">INVENTORY MANAGEMENT SYSTEM</div>

        <div class="menu-title">MENU UTAMA</div>

        <a href="/dashboard">▦ Dashboard</a>
        <a href="/products">▣ Data Produk</a>
        <a href="/suppliers" class="active">♙ Data Supplier</a>
        <a href="/incomings">⇄ Barang Masuk</a>
        <a href="/outgoings">⇄ Barang Keluar</a>
        <a href="/stock-opnames">▤ Stock Opname</a>

        <div class="menu-title">AKUN</div>
        <a href="/dashboard">⚙ Kembali ke Dashboard</a>
    </aside>

    <main class="main">

        <div class="topbar">
            <div>
                <div class="breadcrumb">Stockify / Menu Utama /</div>
                <h1>Data Supplier</h1>
                <p class="subtitle">
                    Kelola informasi pemasok barang dan hubungan kerja sama dengan mudah.
                </p>
            </div>

            <div class="profile">
                ✦ Sistem Persediaan Stockify
            </div>
        </div>

        @if (session('success'))
            <div class="success">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="error">
                <strong>Periksa kembali data yang dimasukkan:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @php
            $totalSuppliers = $suppliers->count();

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

        <section class="stats">

            <div class="stat-card">
                <div class="stat-icon">🤝</div>
                <p>Total Supplier</p>
                <h2>{{ $totalSuppliers }}</h2>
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
        @if (auth()->user()->role === 'admin')
            <section class="card">

                <div class="card-heading">
                    <h2>＋ Tambah Supplier Baru</h2>
                    <p>
                        Masukkan informasi pemasok yang ingin ditambahkan ke sistem Stockify.
                    </p>
                </div>

                <form action="{{ url('/suppliers') }}" method="POST">
                    @csrf

                    <div class="form-grid">

                        <div>
                            <label>Nama Supplier</label>
                            <input type="text"
                                   name="name"
                                   placeholder="Contoh: Bapak Andi"
                                   value="{{ old('name') }}"
                                   required>
                        </div>

                        <div>
                            <label>Nama Perusahaan</label>
                            <input type="text"
                                   name="company"
                                   placeholder="Contoh: PT Sumber Sandang"
                                   value="{{ old('company') }}">
                        </div>

                        <div>
                            <label>Nomor Telepon</label>
                            <input type="text"
                                   name="phone"
                                   placeholder="Contoh: 081234567890"
                                   value="{{ old('phone') }}"
                                   required>
                        </div>

                        <div>
                            <label>Email</label>
                            <input type="email"
                                   name="email"
                                   placeholder="Contoh: supplier@email.com"
                                   value="{{ old('email') }}">
                        </div>

                    </div>

                    <div class="address-field">
                        <label>Alamat Supplier</label>
                        <textarea name="address"
                                  rows="3"
                                  placeholder="Masukkan alamat lengkap supplier">{{ old('address') }}</textarea>
                    </div>

                    <button type="submit" class="save-btn">
                        ＋ Simpan Supplier
                    </button>

                </form>
            </section>
        @endif

        <section class="card">

            <div class="card-heading">
                <h2>Daftar Supplier</h2>
                <p>
                    Informasi pemasok yang sudah tersimpan dalam sistem Stockify.
                </p>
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
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($suppliers as $index => $supplier)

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
                                    {{-- Tombol edit dan hapus hanya untuk Admin --}}
                                    @if (auth()->user()->role === 'admin')

                                        <a class="edit-btn"
                                           href="{{ url('/suppliers/' . $supplier->id . '/edit') }}">
                                            Edit
                                        </a>

                                        <form action="{{ url('/suppliers/' . $supplier->id) }}"
                                              method="POST"
                                              style="display:inline;"
                                              onsubmit="return confirm('Yakin ingin menghapus supplier ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="delete-btn">
                                                Hapus
                                            </button>

                                        </form>

                                    @else
                                        <span class="view-only">Hanya melihat</span>
                                    @endif
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="empty">
                                    🤝
                                    <br><br>
                                    Belum ada data supplier.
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
```