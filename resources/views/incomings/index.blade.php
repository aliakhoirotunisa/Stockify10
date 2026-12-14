<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barang Masuk - Stockify</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #f3f7fc;
            color: #183b56;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            height: 100vh;
            background: linear-gradient(180deg, #102A43, #164E63);
            padding: 28px 16px;
            color: white;
            overflow-y: auto;
        }

        .brand {
            font-size: 27px;
            font-weight: bold;
            margin: 0 0 8px 8px;
        }

        .brand span { color: #38bdf8; }

        .brand-subtitle {
            color: #b8d5e5;
            font-size: 11px;
            letter-spacing: 1px;
            margin: 0 8px 38px;
            line-height: 1.6;
        }

        .menu-label {
            color: #a9c5d8;
            font-size: 11px;
            letter-spacing: 1.5px;
            margin: 25px 8px 12px;
        }

        .sidebar a {
            display: block;
            color: #e1edf5;
            text-decoration: none;
            padding: 14px 12px;
            border-radius: 10px;
            margin-bottom: 7px;
            font-size: 14px;
            transition: 0.2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #19758c;
            color: white;
        }

        .main {
            margin-left: 250px;
            padding: 35px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 28px;
        }

        .breadcrumb {
            color: #7890a5;
            font-size: 13px;
            margin-bottom: 8px;
        }

        h1 {
            margin: 0 0 8px;
            font-size: 29px;
            color: #102a43;
        }

        .subtitle {
            color: #8293a3;
            font-size: 14px;
            margin: 0;
        }

        .top-badge {
            background: white;
            padding: 13px 18px;
            border-radius: 13px;
            box-shadow: 0 4px 15px rgba(16, 42, 67, 0.05);
            font-size: 13px;
            white-space: nowrap;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            padding: 23px;
            border-radius: 17px;
            box-shadow: 0 5px 20px rgba(16, 42, 67, 0.04);
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #e5f5f8;
            border-radius: 12px;
            font-size: 22px;
            margin-bottom: 15px;
        }

        .stat-title {
            color: #8293a3;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .stat-value {
            color: #102a43;
            font-size: 27px;
            font-weight: bold;
        }

        .card {
            background: white;
            padding: 27px;
            border-radius: 17px;
            margin-bottom: 25px;
            box-shadow: 0 5px 20px rgba(16, 42, 67, 0.04);
        }

        .card h2 {
            margin: 0 0 8px;
            font-size: 20px;
            color: #102a43;
        }

        .card-description {
            color: #8293a3;
            font-size: 13px;
            margin: 0 0 25px;
            line-height: 1.6;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 8px;
            color: #34536c;
        }

        input, select, textarea {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #d9e4ed;
            border-radius: 10px;
            font-size: 14px;
            color: #183b56;
            background: #fbfdff;
            outline: none;
            transition: 0.2s;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #19758c;
            box-shadow: 0 0 0 3px rgba(25, 117, 140, 0.10);
        }

        textarea { resize: vertical; }

        .description-field { margin-top: 20px; }

        .save-btn {
            background: linear-gradient(135deg, #19758c, #164e63);
            color: white;
            border: none;
            padding: 14px 22px;
            border-radius: 10px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 22px;
            transition: 0.2s;
        }

        .save-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 13px rgba(25, 117, 140, 0.25);
        }

        .success {
            background: #e2f7eb;
            color: #237448;
            padding: 14px 17px;
            border-radius: 10px;
            margin-bottom: 22px;
        }

        .error {
            background: #fff0f0;
            color: #bd3c3c;
            padding: 12px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .info {
            background: #e9f5fb;
            color: #245b78;
            padding: 15px 18px;
            border-radius: 10px;
            margin-bottom: 22px;
            font-size: 13px;
            line-height: 1.6;
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1050px;
        }

        th, td {
            padding: 16px 13px;
            text-align: left;
            border-bottom: 1px solid #e9eff4;
            font-size: 13px;
            vertical-align: middle;
        }

        th {
            background: #f0f6fa;
            color: #557187;
            font-weight: bold;
        }

        td { color: #456176; }

        .quantity {
            display: inline-block;
            background: #e3f7ed;
            color: #21804e;
            padding: 7px 11px;
            border-radius: 20px;
            font-weight: bold;
            white-space: nowrap;
        }

        .status {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }

        .status-pending {
            background: #fff3d6;
            color: #946200;
        }

        .status-confirmed {
            background: #e2f7eb;
            color: #237448;
        }

        .confirm-btn {
            background: #19758c;
            color: white;
            border: none;
            padding: 9px 12px;
            border-radius: 7px;
            cursor: pointer;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 7px;
        }

        .confirm-btn:hover { background: #164e63; }

        .delete-btn {
            background: #df5757;
            color: white;
            border: none;
            padding: 9px 13px;
            border-radius: 7px;
            cursor: pointer;
            font-size: 12px;
        }

        .delete-btn:hover { background: #c53f3f; }

        .confirm-info {
            color: #71869a;
            font-size: 11px;
            line-height: 1.6;
            margin-top: 6px;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #8a9baa;
        }

        @media (max-width: 950px) {
            .sidebar { width: 210px; }

            .main {
                margin-left: 210px;
                padding: 25px;
            }

            .stats { grid-template-columns: 1fr; }
        }

        @media (max-width: 650px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .form-grid { grid-template-columns: 1fr; }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">Stockify<span>.</span></div>
    <p class="brand-subtitle">INVENTORY MANAGEMENT<br>SYSTEM</p>

    <div class="menu-label">MENU UTAMA</div>

    <a href="{{ url('/dashboard') }}">▦ Dashboard</a>
    <a href="{{ url('/products') }}">▣ Data Produk</a>

    @if(in_array(auth()->user()->role, ['admin', 'manager']))
        <a href="{{ url('/suppliers') }}">♙ Data Supplier</a>
    @endif

    <a href="{{ url('/incomings') }}" class="active">⇄ Barang Masuk</a>
    <a href="{{ url('/outgoings') }}">⇄ Barang Keluar</a>
    <a href="{{ url('/stock-opnames') }}">▤ Stock Opname</a>

    <div class="menu-label">AKUN</div>
    <a href="{{ url('/dashboard') }}">⚙ Kembali ke Dashboard</a>
</aside>

<main class="main">

    <div class="topbar">
        <div>
            <div class="breadcrumb">Stockify / Menu Utama /</div>
            <h1>Barang Masuk</h1>
            <p class="subtitle">Catat dan pantau penerimaan barang dari supplier.</p>
        </div>

        <div class="top-badge">✦ Sistem Persediaan Stockify</div>
    </div>

    @if(session('success'))
        <div class="success">✓ {{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="error">
            <strong>Periksa kembali proses transaksi:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="stats">
        <div class="stat-card">
            <div class="stat-icon">📦</div>
            <div class="stat-title">Total Transaksi Masuk</div>
            <div class="stat-value">{{ $incomings->count() }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">📊</div>
            <div class="stat-title">Total Barang Terkonfirmasi</div>
            <div class="stat-value">
                {{ number_format($incomings->where('confirmation_status', 'confirmed')->sum('quantity')) }}
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">⏳</div>
            <div class="stat-title">Menunggu Konfirmasi</div>
            <div class="stat-value">
                {{ $incomings->where('confirmation_status', 'pending')->count() }}
            </div>
        </div>
    </section>

    {{-- Form tambah hanya untuk Manager dan Staff --}}
    @if(in_array(auth()->user()->role, ['manager', 'staff']))
        <section class="card">
            <h2>＋ Tambah Barang Masuk</h2>
            <p class="card-description">
                Masukkan informasi penerimaan barang dari supplier.
                Stok akan bertambah setelah Staff mengonfirmasi penerimaan.
            </p>

            <form action="{{ url('/incomings') }}" method="POST">
                @csrf

                <div class="form-grid">
                    <div>
                        <label>Nama Produk</label>
                        <select name="product_id" required>
                            <option value="">Pilih Produk</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}"
                                    {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                    {{ $product->name }} (Stok: {{ $product->stock }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label>Supplier</label>
                        <select name="supplier_id" required>
                            <option value="">Pilih Supplier</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}"
                                    {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                    {{ $supplier->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label>Jumlah Barang Masuk</label>
                        <input
                            type="number"
                            name="quantity"
                            min="1"
                            placeholder="Contoh: 20"
                            value="{{ old('quantity') }}"
                            required
                        >
                    </div>

                    <div>
                        <label>Tanggal Masuk</label>
                        <input
                            type="date"
                            name="incoming_date"
                            value="{{ old('incoming_date') }}"
                            required
                        >
                    </div>
                </div>

                <div class="description-field">
                    <label>Keterangan</label>
                    <textarea
                        name="description"
                        rows="3"
                        placeholder="Tambahkan keterangan jika diperlukan..."
                    >{{ old('description') }}</textarea>
                </div>

                <button type="submit" class="save-btn">
                    ＋ Simpan Barang Masuk
                </button>
            </form>
        </section>
    @else
        <section class="card">
            <h2>Informasi Hak Akses</h2>
            <div class="info">
                Anda masuk sebagai Admin. Halaman ini hanya dapat digunakan
                untuk melihat statistik dan riwayat barang masuk.
            </div>
        </section>
    @endif

    {{-- Riwayat transaksi dapat dilihat semua role --}}
    <section class="card">
        <h2>Riwayat Barang Masuk</h2>
        <p class="card-description">
            Pantau transaksi, status penerimaan, dan informasi konfirmasi barang.
        </p>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Produk</th>
                        <th>Supplier</th>
                        <th>Jumlah</th>
                        <th>Tanggal</th>
                        <th>Keterangan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($incomings as $index => $incoming)
                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                <strong>{{ $incoming->product->name ?? '-' }}</strong>
                            </td>

                            <td>{{ $incoming->supplier->name ?? '-' }}</td>

                            <td>
                                <span class="quantity">
                                    +{{ $incoming->quantity }} unit
                                </span>
                            </td>

                            <td>
                                {{ $incoming->incoming_date
                                    ? \Carbon\Carbon::parse($incoming->incoming_date)->format('d-m-Y')
                                    : '-' }}
                            </td>

                            <td>{{ $incoming->description ?? '-' }}</td>

                            <td>
                                @if($incoming->confirmation_status === 'confirmed')
                                    <span class="status status-confirmed">
                                        ✓ Sudah Dikonfirmasi
                                    </span>

                                    <div class="confirm-info">
                                        Oleh: {{ $incoming->confirmer->name ?? 'Pengguna' }}<br>
                                        Waktu:
                                        {{ $incoming->confirmed_at
                                            ? $incoming->confirmed_at->format('d-m-Y H:i')
                                            : '-' }}
                                    </div>
                                @else
                                    <span class="status status-pending">
                                        ⏳ Menunggu Konfirmasi
                                    </span>
                                @endif
                            </td>

                            <td>
                                @if(auth()->user()->role === 'staff'
                                    && $incoming->confirmation_status === 'pending')
                                    <form
                                        action="{{ route('incomings.confirm', $incoming->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Konfirmasi bahwa barang sudah diterima? Stok produk akan bertambah.')"
                                    >
                                        @csrf
                                        <button type="submit" class="confirm-btn">
                                            ✓ Konfirmasi Penerimaan
                                        </button>
                                    </form>
                                @endif

                                @if(auth()->user()->role === 'manager')
                                    <form
                                        action="{{ route('incomings.destroy', $incoming->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus catatan barang masuk ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button class="delete-btn" type="submit">
                                            Hapus
                                        </button>
                                    </form>
                                @endif

                                @if(auth()->user()->role === 'staff'
                                    && $incoming->confirmation_status === 'confirmed')
                                    <span class="confirm-info">Penerimaan selesai.</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty">
                                Belum ada riwayat barang masuk.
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
