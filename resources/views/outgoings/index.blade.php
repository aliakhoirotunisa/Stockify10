<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barang Keluar | Stockify</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            background: #f3f7fb;
            color: #18344d;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 245px;
            height: 100vh;
            padding: 28px 17px;
            background: linear-gradient(180deg, #102a43, #164e63);
            color: white;
            overflow-y: auto;
        }

        .brand {
            font-size: 27px;
            font-weight: 800;
            margin: 0 12px 7px;
            letter-spacing: -1px;
        }

        .brand span {
            color: #42c4d8;
        }

        .brand-subtitle {
            font-size: 10px;
            color: #c5dce8;
            letter-spacing: 1.2px;
            line-height: 1.6;
            margin: 0 12px 38px;
        }

        .menu-label {
            font-size: 10px;
            letter-spacing: 1.5px;
            color: #a9c5d4;
            margin: 25px 12px 12px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 13px 14px;
            margin-bottom: 7px;
            border-radius: 10px;
            color: #e2edf3;
            text-decoration: none;
            font-size: 13px;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: #19758c;
            color: white;
            transform: translateX(3px);
        }

        .main {
            margin-left: 245px;
            padding: 32px;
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
            color: #8293a5;
            font-size: 12px;
            margin-bottom: 8px;
        }

        h1 {
            font-size: 29px;
            color: #102a43;
            margin-bottom: 7px;
        }

        .subtitle {
            color: #8293a5;
            font-size: 13px;
        }

        .top-badge {
            background: white;
            padding: 13px 17px;
            border-radius: 12px;
            color: #176b87;
            font-size: 12px;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(16,42,67,.05);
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
            border-radius: 16px;
            padding: 22px;
            box-shadow: 0 5px 20px rgba(16,42,67,.04);
            border: 1px solid #edf2f7;
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #e4f4f7;
            border-radius: 12px;
            font-size: 21px;
            margin-bottom: 17px;
        }

        .stat-title {
            color: #8493a4;
            font-size: 12px;
            margin-bottom: 8px;
        }

        .stat-value {
            font-size: 27px;
            font-weight: 750;
            color: #102a43;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 17px;
            margin-bottom: 24px;
            box-shadow: 0 5px 22px rgba(16,42,67,.04);
            border: 1px solid #edf2f7;
        }

        .card-heading {
            margin-bottom: 22px;
        }

        .card-heading h2 {
            font-size: 19px;
            color: #102a43;
            margin-bottom: 7px;
        }

        .card-heading p {
            font-size: 12px;
            color: #8998a8;
            line-height: 1.6;
        }

        .info {
            padding: 13px 16px;
            border-radius: 10px;
            background: #eaf5fa;
            color: #176b87;
            font-size: 12px;
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        label {
            font-size: 12px;
            font-weight: 700;
            color: #344e63;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #dce6ee;
            border-radius: 10px;
            background: #fbfdff;
            outline: none;
            color: #263f54;
            font-size: 13px;
            transition: .2s;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #19758c;
            box-shadow: 0 0 0 3px rgba(25,117,140,.10);
            background: white;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .full {
            grid-column: 1 / -1;
        }

        .submit-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 13px 23px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #19758c, #164e63);
            color: white;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(25,117,140,.22);
        }

        .success {
            padding: 14px 17px;
            border-radius: 10px;
            background: #e3f7ed;
            color: #237448;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .error {
            padding: 12px 17px;
            background: #fff0f0;
            color: #c0392b;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 1050px;
            border-collapse: collapse;
        }

        th {
            padding: 15px 13px;
            background: #f1f7fa;
            color: #62798b;
            font-size: 11px;
            text-align: left;
            font-weight: 700;
        }

        td {
            padding: 16px 13px;
            border-bottom: 1px solid #edf1f5;
            color: #52677a;
            font-size: 12px;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #f9fcfd;
        }

        .product-name {
            color: #183b56;
            font-weight: 700;
        }

        .quantity {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 20px;
            background: #fff0f0;
            color: #c0392b;
            font-weight: 700;
            white-space: nowrap;
        }

        .status {
            display: inline-block;
            padding: 7px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .pending {
            background: #fff4d8;
            color: #9a6700;
        }

        .confirmed {
            background: #e3f7ed;
            color: #237448;
        }

        .confirm-btn {
            background: #19758c;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .confirm-btn:hover {
            background: #12586b;
        }

        .delete-btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 8px 13px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 11px;
            font-weight: 700;
        }

        .delete-btn:hover {
            background: #b92535;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #91a0af;
        }

        .muted {
            color: #91a0af;
            font-size: 11px;
            line-height: 1.6;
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
                margin-bottom: 15px;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .stats,
            .form-grid {
                grid-template-columns: 1fr;
            }

            .full {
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

<aside class="sidebar">
    <div class="brand">Stockify<span>.</span></div>

    <div class="brand-subtitle">
        INVENTORY MANAGEMENT<br>
        SYSTEM
    </div>

    <div class="menu">
        <div class="menu-label">MENU UTAMA</div>

        <a href="{{ url('/dashboard') }}">▦ Dashboard</a>
        <a href="{{ url('/products') }}">▣ Data Produk</a>

        @if(auth()->user()->role !== 'staff')
            <a href="{{ url('/suppliers') }}">♙ Data Supplier</a>
        @endif

        <a href="{{ url('/incomings') }}">⇄ Barang Masuk</a>
        <a href="{{ url('/outgoings') }}" class="active">⇄ Barang Keluar</a>
        <a href="{{ url('/stock-opnames') }}">▤ Stock Opname</a>

        <div class="menu-label">AKUN</div>
        <a href="{{ url('/dashboard') }}">⌂ Kembali ke Dashboard</a>
    </div>
</aside>

<main class="main">

    <div class="topbar">
        <div>
            <div class="breadcrumb">Stockify / Menu Utama /</div>
            <h1>Barang Keluar</h1>
            <p class="subtitle">
                Catat dan pantau pengeluaran barang dari gudang.
            </p>
        </div>

        <div class="top-badge">✦ Sistem Persediaan Stockify</div>
    </div>

    {{-- Notifikasi berhasil --}}
    @if(session('success'))
        <div class="success">
            ✓ {{ session('success') }}
        </div>
    @endif

    {{-- Notifikasi kesalahan --}}
    @if($errors->any())
        <div class="error">
            <strong>Periksa kembali:</strong>
            <ul style="margin: 8px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Statistik barang keluar --}}
    <section class="stats">

        <div class="stat-card">
            <div class="stat-icon">📦</div>
            <div class="stat-title">Total Transaksi Keluar</div>
            <div class="stat-value">
                {{ $outgoings->count() }}
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">📊</div>
            <div class="stat-title">Total Barang Terkonfirmasi</div>
            <div class="stat-value">
                {{ number_format($outgoings->where('confirmation_status', 'confirmed')->sum('quantity')) }}
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">⏳</div>
            <div class="stat-title">Menunggu Konfirmasi</div>
            <div class="stat-value">
                {{ $outgoings->where('confirmation_status', 'pending')->count() }}
            </div>
        </div>

    </section>

    {{-- Form tambah hanya untuk Manager dan Staff --}}
    @if(in_array(auth()->user()->role, ['manager', 'staff']))

        <section class="card">

            <div class="card-heading">
                <h2>＋ Tambah Barang Keluar</h2>
                <p>
                    Masukkan informasi barang yang akan dikeluarkan dari gudang.
                </p>
            </div>

            <div class="info">
                ℹ️ Transaksi yang dicatat akan menunggu konfirmasi Staff.
                Stok produk baru berkurang setelah transaksi dikonfirmasi.
            </div>

            <form action="{{ url('/outgoings') }}" method="POST">
                @csrf

                <div class="form-grid">

                    <div class="field">
                        <label>Nama Produk</label>

                        <select name="product_id" required>
                            <option value="">Pilih Produk</option>

                            @foreach($products as $product)
                                <option
                                    value="{{ $product->id }}"
                                    {{ old('product_id') == $product->id ? 'selected' : '' }}
                                >
                                    {{ $product->name }} — Stok: {{ $product->stock }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label>Jumlah Barang Keluar</label>

                        <input
                            type="number"
                            name="quantity"
                            min="1"
                            value="{{ old('quantity') }}"
                            placeholder="Contoh: 5"
                            required
                        >
                    </div>

                    <div class="field">
                        <label>Tanggal Barang Keluar</label>

                        <input
                            type="date"
                            name="outgoing_date"
                            value="{{ old('outgoing_date', date('Y-m-d')) }}"
                            required
                        >
                    </div>

                    <div class="field">
                        <label>Nama Penerima</label>

                        <input
                            type="text"
                            name="recipient"
                            value="{{ old('recipient') }}"
                            placeholder="Contoh: Andi"
                        >
                    </div>

                    <div class="field full">
                        <label>Keterangan</label>

                        <textarea
                            name="description"
                            placeholder="Tambahkan keterangan jika diperlukan..."
                        >{{ old('description') }}</textarea>
                    </div>

                    <div class="field full">
                        <button type="submit" class="submit-btn">
                            ＋ Simpan Barang Keluar
                        </button>
                    </div>

                </div>
            </form>

        </section>

    @else

        <section class="card">
            <div class="card-heading">
                <h2>Informasi Hak Akses</h2>
                <p>Informasi akses halaman Barang Keluar.</p>
            </div>

            <div class="info">
                Anda masuk sebagai Admin. Halaman ini hanya dapat digunakan
                untuk melihat statistik dan riwayat barang keluar.
            </div>
        </section>

    @endif

    {{-- Riwayat transaksi dapat dilihat semua role --}}
    <section class="card">

        <div class="card-heading">
            <h2>Riwayat Barang Keluar</h2>
            <p>
                Daftar transaksi dan status konfirmasi pengeluaran barang.
            </p>
        </div>

        <div class="table-wrap">
            <table>

                <thead>
                    <tr>
                        <th>NO</th>
                        <th>NAMA PRODUK</th>
                        <th>JUMLAH</th>
                        <th>TANGGAL</th>
                        <th>PENERIMA</th>
                        <th>KETERANGAN</th>
                        <th>STATUS</th>
                        <th>DIKONFIRMASI OLEH</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($outgoings as $outgoing)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td class="product-name">
                                {{ $outgoing->product->name ?? 'Produk dihapus' }}
                            </td>

                            <td>
                                <span class="quantity">
                                    -{{ $outgoing->quantity }} unit
                                </span>
                            </td>

                            <td>
                                {{ $outgoing->outgoing_date
                                    ? \Carbon\Carbon::parse($outgoing->outgoing_date)->format('d-m-Y')
                                    : '-' }}
                            </td>

                            <td>
                                {{ $outgoing->recipient ?? '-' }}
                            </td>

                            <td>
                                {{ $outgoing->description ?? '-' }}
                            </td>

                            {{-- Status transaksi --}}
                            <td>
                                @if($outgoing->confirmation_status === 'confirmed')
                                    <span class="status confirmed">
                                        ✓ Terkonfirmasi
                                    </span>
                                @else
                                    <span class="status pending">
                                        ⏳ Menunggu
                                    </span>
                                @endif
                            </td>

                            {{-- Informasi petugas konfirmasi --}}
                            <td>
                                @if($outgoing->confirmation_status === 'confirmed')

                                    @if($outgoing->confirmer)
                                        {{ $outgoing->confirmer->name }}

                                        <div class="muted">
                                            {{ $outgoing->confirmed_at
                                                ? $outgoing->confirmed_at->format('d-m-Y H:i')
                                                : 'Waktu konfirmasi tidak tercatat' }}
                                        </div>
                                    @else
                                        <span class="muted">
                                            Petugas tidak tercatat (transaksi lama)
                                        </span>
                                    @endif

                                @else

                                    <span class="muted">
                                        Belum dikonfirmasi
                                    </span>

                                @endif
                            </td>

                            {{-- Tombol aksi --}}
                            <td>

                                {{-- Konfirmasi hanya untuk Staff --}}
                                @if(auth()->user()->role === 'staff')

                                    @if($outgoing->confirmation_status === 'pending')

                                        <form
                                            action="{{ route('outgoings.confirm', $outgoing->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Konfirmasi penyiapan barang keluar ini? Stok akan berkurang.');"
                                        >
                                            @csrf

                                            <button type="submit" class="confirm-btn">
                                                ✓ Konfirmasi
                                            </button>
                                        </form>

                                    @else

                                        <span class="muted">
                                            Sudah selesai
                                        </span>

                                    @endif

                                @endif

                                {{-- Hapus hanya untuk Manager --}}
                                @if(auth()->user()->role === 'manager')

                                    <form
                                        action="{{ route('outgoings.destroy', $outgoing->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus transaksi ini?');"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="delete-btn">
                                            Hapus
                                        </button>
                                    </form>

                                @endif

                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="empty">
                                Belum ada transaksi barang keluar.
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
