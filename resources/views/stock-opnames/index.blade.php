<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock Opname | Stockify</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            background: #f3f7fb;
            color: #19344d;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 245px;
            height: 100vh;
            padding: 30px 18px;
            color: white;
            background: linear-gradient(180deg, #102a43, #164e63);
            overflow-y: auto;
        }

        .brand {
            font-size: 27px;
            font-weight: 800;
            margin: 4px 0 5px;
            letter-spacing: -.8px;
        }

        .brand span {
            color: #36c4d8;
        }

        .brand-subtitle {
            color: #c4d9e7;
            font-size: 10px;
            letter-spacing: 1.2px;
            line-height: 1.6;
            margin-bottom: 38px;
        }

        .menu-label {
            color: #a9c5d5;
            font-size: 10px;
            letter-spacing: 1.8px;
            margin: 25px 10px 13px;
        }

        .menu a {
            display: block;
            padding: 13px 12px;
            margin-bottom: 7px;
            color: #e0edf4;
            text-decoration: none;
            border-radius: 10px;
            font-size: 13px;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: #19758c;
            color: white;
        }

        .main {
            margin-left: 245px;
            padding: 35px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 28px;
        }

        .breadcrumb {
            font-size: 12px;
            color: #8a9baa;
            margin-bottom: 8px;
        }

        h1 {
            font-size: 29px;
            color: #102a43;
            margin-bottom: 7px;
        }

        .subtitle {
            color: #8193a3;
            font-size: 13px;
        }

        .top-badge {
            background: white;
            color: #19758c;
            padding: 13px 17px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(20, 50, 75, .05);
            font-size: 12px;
            white-space: nowrap;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            border-radius: 17px;
            padding: 23px;
            box-shadow: 0 5px 20px rgba(24, 54, 80, .04);
            border: 1px solid #edf2f6;
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: #e5f5f7;
            font-size: 21px;
            margin-bottom: 17px;
        }

        .stat-title {
            color: #8796a5;
            font-size: 12px;
            margin-bottom: 8px;
        }

        .stat-number {
            color: #102a43;
            font-size: 27px;
            font-weight: 750;
        }

        .card {
            background: white;
            border-radius: 17px;
            padding: 25px;
            margin-bottom: 24px;
            box-shadow: 0 5px 22px rgba(24, 54, 80, .045);
            border: 1px solid #edf2f6;
        }

        .card-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 7px;
        }

        h2 {
            font-size: 19px;
            color: #102a43;
        }

        .card-description {
            color: #8998a7;
            font-size: 12px;
            margin-bottom: 23px;
        }

        .section-icon {
            color: #19758c;
            font-size: 21px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 19px;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .field.full {
            grid-column: 1 / -1;
        }

        label {
            font-size: 13px;
            font-weight: 650;
            color: #40566a;
        }

        input, select, textarea {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #dce6ee;
            border-radius: 10px;
            outline: none;
            background: #fbfdff;
            color: #28435b;
            font-size: 13px;
            transition: .2s;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #19758c;
            box-shadow: 0 0 0 3px rgba(25, 117, 140, .10);
        }

        textarea {
            resize: vertical;
        }

        .hint {
            font-size: 11px;
            color: #91a0ae;
        }

        .submit-btn {
            width: 100%;
            border: none;
            border-radius: 10px;
            padding: 14px;
            color: white;
            background: linear-gradient(100deg, #19758c, #164e63);
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .submit-btn:hover {
            opacity: .9;
            transform: translateY(-1px);
        }

        .success {
            background: #e5f8ee;
            border: 1px solid #c5eed5;
            color: #218653;
            padding: 14px 17px;
            border-radius: 11px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .error {
            background: #fff0f0;
            color: #c0392b;
            padding: 13px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .info-box {
            background: #edf7fa;
            border-left: 4px solid #19758c;
            padding: 15px 17px;
            border-radius: 9px;
            color: #527083;
            font-size: 12px;
            line-height: 1.7;
            margin-top: 20px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th {
            background: #f0f6f9;
            color: #637d91;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .5px;
            padding: 15px 13px;
            text-align: left;
        }

        td {
            padding: 16px 13px;
            border-bottom: 1px solid #edf1f5;
            font-size: 12px;
            color: #52677a;
        }

        tbody tr:hover {
            background: #f8fbfd;
        }

        .product-name {
            font-weight: 700;
            color: #183b56;
        }

        .stock-badge {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            background: #e5f5f7;
            color: #19758c;
            font-weight: 700;
        }

        .positive, .negative, .neutral {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-weight: 700;
        }

        .positive {
            background: #e5f8ee;
            color: #218653;
        }

        .negative {
            background: #fff0f0;
            color: #d34444;
        }

        .neutral {
            background: #eef2f6;
            color: #687b8c;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #91a0ae;
        }

        .footer {
            text-align: center;
            color: #91a0ae;
            font-size: 11px;
            padding: 10px;
        }

        @media(max-width: 950px) {
            .stats {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media(max-width: 700px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .brand-subtitle {
                margin-bottom: 20px;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .stats, .form-grid {
                grid-template-columns: 1fr;
            }

            .field.full {
                grid-column: auto;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<div class="sidebar">
    <div class="brand">Stockify<span>.</span></div>
    <div class="brand-subtitle">
        INVENTORY MANAGEMENT<br>SYSTEM
    </div>

    <div class="menu">
        <div class="menu-label">MENU UTAMA</div>

        <a href="/dashboard">▦ Dashboard</a>
        <a href="/products">▣ Data Produk</a>
             @if(in_array(auth()->user()->role, ['admin', 'manager']))
            <a href="/suppliers">♙ Data Supplier</a>
        @endif
        <a href="/incomings">⇄ Barang Masuk</a>
        <a href="/outgoings">⇄ Barang Keluar</a>
        <a href="/stock-opnames" class="active">▤ Stock Opname</a>

        <div class="menu-label">AKUN</div>
        <a href="/dashboard">⌂ Kembali ke Dashboard</a>
    </div>
</div>

<div class="main">

    <div class="topbar">
        <div>
            <div class="breadcrumb">
                Stockify / Menu Utama / Stock Opname
            </div>

            <h1>Stock Opname</h1>

            <p class="subtitle">
                Periksa dan sesuaikan jumlah stok barang di gudang.
            </p>
        </div>

        <div class="top-badge">
            ✦ Sistem Persediaan Stockify
        </div>
    </div>

    @if(session('success'))
        <div class="success">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <p>• {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <!-- RINGKASAN STOCK OPNAME -->
    <div class="stats">

        <div class="stat-card">
            <div class="stat-icon">📋</div>
            <div class="stat-title">Total Pemeriksaan</div>
            <div class="stat-number">{{ $opnames->count() }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">📦</div>
            <div class="stat-title">Jenis Produk</div>
            <div class="stat-number">{{ $products->count() }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">⚠️</div>
            <div class="stat-title">Pemeriksaan dengan Selisih</div>
            <div class="stat-number">
                {{ $opnames->filter(function ($item) {
                    return $item->difference != 0;
                })->count() }}
            </div>
        </div>

    </div>

    <!-- FORM HANYA UNTUK MANAJER DAN STAFF -->
    @if(in_array(auth()->user()->role, ['manager', 'staff']))

        <div class="card">

            <div class="card-heading">
                <h2>＋ Tambah Pemeriksaan Stok</h2>
                <span class="section-icon">▤</span>
            </div>

            <p class="card-description">
                Masukkan hasil penghitungan fisik barang untuk
                membandingkannya dengan stok sistem.
            </p>

            <form action="/stock-opnames" method="POST">
                @csrf

                <div class="form-grid">

                    <div class="field">
                        <label>Nama Produk</label>

                        <select name="product_id" required>
                            <option value="">Pilih Produk</option>

                            @foreach($products as $product)
                                <option value="{{ $product->id }}"
                                    {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                    {{ $product->name }} — Stok Sistem:
                                    {{ $product->stock }}
                                </option>
                            @endforeach
                        </select>

                        <span class="hint">
                            Pilih produk yang akan diperiksa.
                        </span>
                    </div>

                    <div class="field">
                        <label>Stok Sebenarnya</label>

                        <input
                            type="number"
                            name="actual_stock"
                            min="0"
                            value="{{ old('actual_stock') }}"
                            placeholder="Masukkan jumlah stok fisik"
                            required
                        >

                        <span class="hint">
                            Isi sesuai jumlah barang yang tersedia di gudang.
                        </span>
                    </div>

                    <div class="field">
                        <label>Tanggal Pemeriksaan</label>

                        <input
                            type="date"
                            name="opname_date"
                            value="{{ old('opname_date', date('Y-m-d')) }}"
                            required
                        >
                    </div>

                    <div class="field">
                        <label>Keterangan</label>

                        <textarea
                            name="description"
                            rows="3"
                            placeholder="Contoh: Pemeriksaan stok rutin..."
                        >{{ old('description') }}</textarea>
                    </div>

                    <div class="field full">
                        <button type="submit" class="submit-btn">
                            ＋ Simpan Hasil Stock Opname
                        </button>
                    </div>

                </div>
            </form>

            <div class="info-box">
                <strong>Informasi:</strong>
                Stock opname digunakan untuk membandingkan jumlah stok
                yang tercatat di sistem dengan jumlah barang yang benar-benar
                tersedia di gudang. Selisih akan ditampilkan pada riwayat
                pemeriksaan.
            </div>

        </div>

    @endif

    <!-- RIWAYAT STOCK OPNAME UNTUK SEMUA ROLE -->
    <div class="card">

        <div class="card-heading">
            <h2>Riwayat Stock Opname</h2>
            <span class="section-icon">▥</span>
        </div>

        <p class="card-description">
            Daftar hasil pemeriksaan dan perbandingan stok barang yang sudah tersimpan.
        </p>

        <div class="table-wrap">

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Stok Sistem</th>
                        <th>Stok Aktual</th>
                        <th>Selisih</th>
                        <th>Tanggal</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($opnames as $opname)
                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td class="product-name">
                                {{ $opname->product->name ?? 'Produk dihapus' }}
                            </td>

                            <td>
                                <span class="stock-badge">
                                    {{ $opname->system_stock }} unit
                                </span>
                            </td>

                            <td>
                                <strong>
                                    {{ $opname->actual_stock }} unit
                                </strong>
                            </td>

                            <td>
                                @if($opname->difference > 0)

                                    <span class="positive">
                                        +{{ $opname->difference }} unit
                                    </span>

                                @elseif($opname->difference < 0)

                                    <span class="negative">
                                        {{ $opname->difference }} unit
                                    </span>

                                @else

                                    <span class="neutral">
                                        0 unit
                                    </span>

                                @endif
                            </td>

                            <td>{{ $opname->opname_date }}</td>

                            <td>{{ $opname->description ?? '-' }}</td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="empty">
                                Belum ada riwayat pemeriksaan stok.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

    <div class="footer">
        © {{ date('Y') }} Stockify · Inventory Management System
    </div>

</div>

</body>
</html>
