
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barang Masuk | Stockify</title>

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
            overflow-y: auto;
            padding: 30px 18px;
            color: white;
            background: linear-gradient(180deg, #102a43, #164e63);
        }

        .brand {
            margin: 0 0 8px 12px;
            font-size: 27px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .brand span {
            color: #42c2d5;
        }

        .brand-caption {
            margin: 0 0 35px 13px;
            color: #b8d5e1;
            font-size: 11px;
            letter-spacing: 1px;
            line-height: 1.6;
        }

        .menu-title {
            margin: 20px 12px 12px;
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
            margin-bottom: 7px;
            color: #7890a3;
            font-size: 12px;
        }

        h1 {
            margin-bottom: 7px;
            color: #102a43;
            font-size: 29px;
        }

        .subtitle {
            color: #8294a5;
            font-size: 14px;
        }

        .profile {
            padding: 13px 17px;
            border: 1px solid #e8eef3;
            border-radius: 12px;
            background: white;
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
            padding: 23px;
            border: 1px solid #edf2f7;
            border-radius: 17px;
            background: white;
            box-shadow: 0 5px 20px rgba(16,42,67,.045);
            transition: .2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 9px 24px rgba(16,42,67,.08);
        }

        .stat-icon {
            display: grid;
            width: 45px;
            height: 45px;
            place-items: center;
            margin-bottom: 15px;
            border-radius: 13px;
            background: #e5f5f8;
            font-size: 21px;
        }

        .stat-title {
            margin-bottom: 7px;
            color: #8294a5;
            font-size: 13px;
        }

        .stat-value {
            color: #102a43;
            font-size: 27px;
            font-weight: 750;
        }

        .card {
            margin-bottom: 24px;
            padding: 26px;
            border: 1px solid #edf2f7;
            border-radius: 17px;
            background: white;
            box-shadow: 0 5px 22px rgba(16,42,67,.045);
        }

        .card-heading {
            margin-bottom: 22px;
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
            grid-template-columns: repeat(2, 1fr);
            gap: 19px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            color: #34536c;
            font-size: 13px;
            font-weight: 650;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #dce6ed;
            border-radius: 10px;
            outline: none;
            background: #fbfdff;
            color: #183b56;
            font-size: 13px;
            transition: .2s;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #19758c;
            background: white;
            box-shadow: 0 0 0 3px rgba(25,117,140,.10);
        }

        input::placeholder,
        textarea::placeholder {
            color: #a8b6c2;
        }

        textarea {
            min-height: 95px;
            resize: vertical;
        }

        .description-field {
            margin-top: 19px;
        }

        .save-btn {
            margin-top: 23px;
            padding: 13px 23px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #19758c, #164e63);
            color: white;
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
            margin-bottom: 20px;
            padding: 14px 17px;
            border-radius: 10px;
            background: #e5f7ed;
            color: #237448;
            font-size: 14px;
        }

        .error {
            margin-bottom: 20px;
            padding: 14px 17px;
            border-radius: 10px;
            background: #fff0f0;
            color: #bd3838;
            font-size: 13px;
        }

        .info {
            padding: 15px 18px;
            border-radius: 10px;
            background: #e9f5fb;
            color: #245b78;
            font-size: 13px;
            line-height: 1.7;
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
            padding: 15px 13px;
            background: #f1f7fa;
            color: #59768b;
            font-size: 12px;
            font-weight: 700;
            text-align: left;
            white-space: nowrap;
        }

        td {
            padding: 16px 13px;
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

        .product-name {
            color: #102a43;
            font-weight: 700;
        }

        .quantity {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 20px;
            background: #e3f7ed;
            color: #21804e;
            font-weight: 700;
            white-space: nowrap;
        }

        .status {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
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
            padding: 10px 13px;
            border: none;
            border-radius: 8px;
            background: #19758c;
            color: white;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .confirm-btn:hover {
            background: #164e63;
            transform: translateY(-1px);
        }

        .delete-btn {
            margin-top: 8px;
            padding: 10px 13px;
            border: none;
            border-radius: 8px;
            background: #dc3545;
            color: white;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .delete-btn:hover {
            background: #b02a37;
            transform: translateY(-1px);
        }

        .confirm-info {
            display: block;
            margin-top: 7px;
            color: #71869a;
            font-size: 11px;
            line-height: 1.7;
        }

        .empty {
            padding: 35px;
            color: #91a2b1;
            text-align: center;
        }

        @media (max-width: 1000px) {
            .sidebar {
                width: 210px;
            }

            .main {
                margin-left: 210px;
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

            .brand-caption,
            .menu-title {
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

        <div class="brand-caption">
            INVENTORY MANAGEMENT SYSTEM
        </div>

        <div class="menu-title">MENU UTAMA</div>

        <a href="{{ url('/dashboard') }}">▦ Dashboard</a>
        <a href="{{ url('/products') }}">▣ Data Produk</a>

        @if(in_array(auth()->user()->role, ['admin', 'manager']))
            <a href="{{ url('/suppliers') }}">♙ Data Supplier</a>
        @endif

        <a href="{{ url('/incomings') }}" class="active">⇄ Barang Masuk</a>
        <a href="{{ url('/outgoings') }}">⇄ Barang Keluar</a>
        <a href="{{ url('/stock-opnames') }}">▤ Stock Opname</a>

        <div class="menu-title">AKUN</div>

        <a href="{{ url('/dashboard') }}">⚙ Kembali ke Dashboard</a>

    </aside>

    <main class="main">

        <div class="topbar">

            <div>
                <div class="breadcrumb">Stockify / Menu Utama /</div>

                <h1>Barang Masuk</h1>

                <p class="subtitle">
                    Catat dan pantau penerimaan barang dari supplier.
                </p>
            </div>

            <div class="profile">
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

                <div class="stat-title">
                    Total Transaksi Masuk
                </div>

                <div class="stat-value">
                    {{ $incomings->count() }}
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">📊</div>

                <div class="stat-title">
                    Total Barang Terkonfirmasi
                </div>

                <div class="stat-value">
                    {{ number_format($incomings->where('confirmation_status', 'confirmed')->sum('quantity')) }}
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">⏳</div>

                <div class="stat-title">
                    Menunggu Konfirmasi
                </div>

                <div class="stat-value">
                    {{ $incomings->where('confirmation_status', 'pending')->count() }}
                </div>
            </div>

        </section>

        {{-- Form tambah hanya untuk Manager dan Staff --}}
        @if(in_array(auth()->user()->role, ['manager', 'staff']))

            <section class="card">

                <div class="card-heading">
                    <h2>＋ Tambah Barang Masuk</h2>

                    <p>
                        Masukkan informasi penerimaan barang dari supplier.
                        Stok akan bertambah setelah Staff Gudang mengonfirmasi penerimaan.
                    </p>
                </div>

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

                <div class="card-heading">
                    <h2>Informasi Hak Akses</h2>
                </div>

                <div class="info">
                    Anda masuk sebagai Admin. Halaman ini hanya dapat digunakan
                    untuk melihat statistik dan riwayat barang masuk.
                </div>

            </section>

        @endif

        {{-- Riwayat transaksi dapat dilihat semua role --}}
        <section class="card">

            <div class="card-heading">
                <h2>Riwayat Barang Masuk</h2>

                <p>
                    Pantau transaksi, status penerimaan, dan informasi konfirmasi barang.
                </p>
            </div>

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

                                <td class="product-name">
                                    {{ $incoming->product->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $incoming->supplier->name ?? '-' }}
                                </td>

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

                                <td>
                                    {{ $incoming->description ?? '-' }}
                                </td>

                                <td>

                                    @if($incoming->confirmation_status === 'confirmed')

                                        <span class="status status-confirmed">
                                            ✓ Sudah Dikonfirmasi
                                        </span>

                                        <div class="confirm-info">
                                            Oleh: {{ $incoming->confirmer->name ?? 'Petugas tidak tercatat' }}
                                            <br>

                                            Waktu:
                                            {{ $incoming->confirmed_at
                                                ? $incoming->confirmed_at->format('d-m-Y H:i')
                                                : 'Tidak tercatat' }}
                                        </div>

                                    @else

                                        <span class="status status-pending">
                                            ⏳ Menunggu Konfirmasi
                                        </span>

                                    @endif

                                </td>

                                <td>

                                    {{-- Konfirmasi hanya untuk Staff --}}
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

                                    @elseif(auth()->user()->role === 'staff'
                                        && $incoming->confirmation_status === 'confirmed')

                                        <span class="confirm-info">
                                            Penerimaan selesai.
                                        </span>

                                    @else

                                        <span class="confirm-info">
                                            Hanya melihat.
                                        </span>

                                    @endif

                                    {{-- Hapus hanya untuk Manager --}}
                                    @if(auth()->user()->role === 'manager')

                                        <form
                                            action="{{ route('incomings.destroy', $incoming->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus transaksi barang masuk ini? Jika sudah dikonfirmasi, stok produk akan dikurangi kembali.')"
                                        >

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="delete-btn">
                                                🗑 Hapus
                                            </button>

                                        </form>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="empty">
                                    📦
                                    <br><br>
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
