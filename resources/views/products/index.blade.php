
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#102a43">
    <title>Data Produk | Stockify</title>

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
            overflow-x: hidden;
        }

        .mobile-menu-toggle {
            display: none;
        }

        .sidebar-backdrop {
            display: none;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            height: 100dvh;
            position: fixed;
            top: 0;
            left: 0;
            background: linear-gradient(180deg, #102a43, #164e63);
            padding: 30px 18px;
            color: white;
            overflow-y: auto;
            z-index: 200;
            transition: transform .3s ease;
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
            min-height: 100vh;
            min-width: 0;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            gap: 15px;
        }

        .topbar small {
            color: #7890a3;
        }

        .profile {
            background: white;
            padding: 10px 16px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(16,42,67,.05);
            font-size: 13px;
            font-weight: 600;
        }

        h1 {
            font-size: 29px;
            color: #102a43;
            margin-bottom: 7px;
        }

        .subtitle {
            color: #8294a5;
            font-size: 14px;
            line-height: 1.6;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin: 25px 0;
        }

        .stat-card {
            background: white;
            padding: 22px;
            border-radius: 16px;
            box-shadow: 0 5px 20px rgba(16,42,67,.045);
            border: 1px solid #edf2f7;
            min-width: 0;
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
            overflow-wrap: anywhere;
        }

        .card {
            background: white;
            padding: 26px;
            border-radius: 17px;
            margin-bottom: 24px;
            box-shadow: 0 5px 22px rgba(16,42,67,.045);
            border: 1px solid #edf2f7;
            min-width: 0;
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
            line-height: 1.6;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 19px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 650;
            margin-bottom: 9px;
            color: #34536c;
        }

        input,
        select {
            width: 100%;
            min-width: 0;
            padding: 13px 14px;
            border: 1px solid #dce6ed;
            border-radius: 10px;
            outline: none;
            font-size: 13px;
            background: #fbfdff;
            transition: .2s;
            color: #183b56;
        }

        input:focus,
        select:focus {
            border-color: #19758c;
            box-shadow: 0 0 0 3px rgba(25,117,140,.10);
            background: white;
        }

        input::placeholder {
            color: #a8b6c2;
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

        .action-buttons {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            min-width: 0;
        }

        .import-form {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            min-width: 0;
        }

        .import-form input[type="file"] {
            width: 220px;
            max-width: 100%;
            padding: 8px;
            background: #f8fbfd;
            font-size: 12px;
        }

        .import-btn {
            padding: 11px 16px;
            background: #eaf4fb;
            color: #17618a;
            border: 1px solid #c7e1f1;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
        }

        .export-btn {
            display: inline-block;
            padding: 11px 16px;
            background: #e5f7ed;
            color: #237448;
            border: 1px solid #bce8ce;
            border-radius: 9px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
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

        .error ul {
            padding-left: 20px;
            margin-top: 8px;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            gap: 15px;
        }

        .table-header .card-heading {
            margin-bottom: 0;
        }

        .table-wrap {
            width: 100%;
            max-width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            border-radius: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1050px;
        }

        th {
            background: #f1f7fa;
            color: #59768b;
            font-size: 12px;
            font-weight: 700;
            text-align: left;
            padding: 15px 13px;
            white-space: nowrap;
        }

        td {
            padding: 15px 13px;
            border-bottom: 1px solid #edf2f5;
            font-size: 13px;
            color: #435e72;
            white-space: nowrap;
        }

        tbody tr:hover {
            background: #f8fbfd;
        }

        .product-name {
            color: #102a43;
            font-weight: 700;
        }

        .sku {
            background: #eaf4f7;
            color: #19758c;
            padding: 5px 9px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
        }

        .stock-badge {
            display: inline-block;
            background: #e5f7ed;
            color: #237448;
            padding: 6px 10px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 11px;
        }

        .low-stock {
            background: #fff2df;
            color: #b56a12;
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

        .empty {
            text-align: center;
            padding: 35px;
            color: #91a2b1;
            white-space: normal;
        }

        @media (max-width: 1100px) {
            .main {
                padding: 25px;
            }

            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .table-header {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        @media (max-width: 650px) {
            .mobile-menu-toggle {
                display: flex;
                position: fixed;
                top: 14px;
                left: 14px;
                z-index: 300;
                width: 46px;
                height: 46px;
                align-items: center;
                justify-content: center;
                border: none;
                border-radius: 12px;
                background: #102a43;
                color: white;
                font-size: 23px;
                cursor: pointer;
                box-shadow: 0 4px 12px rgba(16,42,67,.2);
            }

            .sidebar {
                position: fixed;
                top: 0;
                left: 0;
                width: min(280px, 85vw);
                height: 100vh;
                height: 100dvh;
                padding: 25px 16px;
                transform: translateX(-105%);
                transition: transform .3s ease;
                z-index: 200;
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .sidebar-backdrop {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(10,30,45,.5);
                z-index: 150;
                opacity: 0;
                visibility: hidden;
                transition: .3s;
            }

            .sidebar-backdrop.show {
                opacity: 1;
                visibility: visible;
            }

            .brand-caption {
                margin-bottom: 25px;
            }

            .menu-title {
                display: block;
            }

            .sidebar a {
                display: flex;
                width: 100%;
                margin: 0 0 7px;
                padding: 13px 14px;
            }

            .main {
                width: 100%;
                margin-left: 0;
                padding: 78px 15px 25px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
                gap: 12px;
                margin-bottom: 22px;
            }

            h1 {
                font-size: 24px;
            }

            .profile {
                font-size: 12px;
            }

            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
                margin: 20px 0;
            }

            .stat-card {
                padding: 15px;
            }

            .stat-card h2 {
                font-size: 23px;
            }

            .stat-card p {
                font-size: 11px;
            }

            .card {
                padding: 18px 15px;
                border-radius: 14px;
            }

            .form-grid {
                grid-template-columns: minmax(0, 1fr);
                gap: 15px;
            }

            .save-btn {
                width: 100%;
            }

            .table-header {
                align-items: flex-start;
                flex-direction: column;
                gap: 15px;
            }

            .action-buttons {
                width: 100%;
                flex-direction: column;
                align-items: stretch;
            }

            .import-form {
                width: 100%;
                flex-direction: column;
                align-items: stretch;
            }

            .import-form input[type="file"] {
                width: 100%;
            }

            .import-btn,
            .export-btn {
                width: 100%;
                text-align: center;
            }

            .table-wrap {
                margin-top: 5px;
            }

            table {
                min-width: 1050px;
            }
        }

        @media (max-width: 380px) {
            .stats {
                grid-template-columns: minmax(0, 1fr);
            }

            .main {
                padding-left: 12px;
                padding-right: 12px;
            }
        }
    </style>
</head>

<body>

    <button
        class="mobile-menu-toggle"
        id="mobileMenuToggle"
        type="button"
        aria-label="Buka menu"
        aria-expanded="false">
        ☰
    </button>

    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <aside class="sidebar" id="sidebar">

        <div class="brand">Stockify<span>.</span></div>
        <div class="brand-caption">INVENTORY MANAGEMENT SYSTEM</div>

        <div class="menu-title">MENU UTAMA</div>

        <a href="{{ url('/dashboard') }}">▦ Dashboard</a>
        <a href="{{ url('/products') }}" class="active">▣ Data Produk</a>

        @if(in_array(auth()->user()->role, ['admin', 'manager']))
            <a href="{{ url('/suppliers') }}">♧ Data Supplier</a>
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
                <small>Stockify / Menu Utama /</small>
                <h1>Data Produk</h1>
                <p class="subtitle">
                    Kelola dan pantau seluruh persediaan produk dengan mudah.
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
            $totalProducts = $products->count();
            $totalStock = $products->sum('stock');

            $lowStockCount = $products->filter(function ($product) {
                return $product->stock <= $product->minimum_stock;
            })->count();

            $canManageProducts = auth()->user()->role === 'manager';

            $canExportProducts = in_array(
                auth()->user()->role,
                ['admin', 'manager', 'staff']
            );
        @endphp

        <section class="stats">

            <div class="stat-card">
                <div class="stat-icon">📦</div>
                <p>Total Jenis Produk</p>
                <h2>{{ $totalProducts }}</h2>
            </div>

            <div class="stat-card">
                <div class="stat-icon">📊</div>
                <p>Total Stok Barang</p>
                <h2>{{ number_format($totalStock, 0, ',', '.') }}</h2>
            </div>

            <div class="stat-card">
                <div class="stat-icon">⚠️</div>
                <p>Produk Stok Menipis</p>
                <h2>{{ $lowStockCount }}</h2>
            </div>

        </section>

        @if ($canManageProducts)
            <section class="card">

                <div class="card-heading">
                    <h2>＋ Tambah Produk Baru</h2>
                    <p>
                        Masukkan informasi produk yang ingin ditambahkan ke persediaan.
                    </p>
                </div>

                <form action="{{ url('/products') }}" method="POST">
                    @csrf

                    <div class="form-grid">

                        <div>
                            <label>Nama Produk</label>
                            <input
                                type="text"
                                name="name"
                                placeholder="Contoh: Kemeja Casual"
                                value="{{ old('name') }}"
                                required>
                        </div>

                        <div>
                            <label>Kategori</label>
                            <select name="category_id" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($categories as $category)
                                    <option
                                        value="{{ $category->id }}"
                                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label>Kode Produk (SKU)</label>
                            <input
                                type="text"
                                name="sku"
                                placeholder="Contoh: KMS001"
                                value="{{ old('sku') }}"
                                required>
                        </div>

                        <div>
                            <label>Ukuran</label>
                            <input
                                type="text"
                                name="size"
                                placeholder="Contoh: M, L, XL"
                                value="{{ old('size') }}">
                        </div>

                        <div>
                            <label>Warna</label>
                            <input
                                type="text"
                                name="color"
                                placeholder="Contoh: Hitam"
                                value="{{ old('color') }}">
                        </div>

                        <div>
                            <label>Berat</label>
                            <input
                                type="number"
                                name="weight"
                                min="0"
                                step="any"
                                placeholder="Contoh: 0.5 (kg)"
                                value="{{ old('weight') }}">
                        </div>

                        <div>
                            <label>Harga Produk (Rp)</label>
                            <input
                                type="number"
                                name="price"
                                placeholder="Contoh: 150000"
                                min="0"
                                value="{{ old('price') }}"
                                required>
                        </div>

                        <div>
                            <label>Jumlah Stok</label>
                            <input
                                type="number"
                                name="stock"
                                placeholder="Contoh: 25"
                                min="0"
                                value="{{ old('stock') }}"
                                required>
                        </div>

                        <div>
                            <label>Minimum Stok</label>
                            <input
                                type="number"
                                name="minimum_stock"
                                placeholder="Contoh: 5"
                                min="0"
                                value="{{ old('minimum_stock', 5) }}"
                                required>
                        </div>

                    </div>

                    <button type="submit" class="save-btn">
                        ＋ Simpan Produk
                    </button>
                </form>

            </section>
        @endif

        <section class="card">

            <div class="table-header">

                <div class="card-heading">
                    <h2>Daftar Produk</h2>
                    <p>
                        Informasi produk yang tersimpan dalam sistem Stockify.
                    </p>
                </div>

                <div class="action-buttons">

                    @if ($canManageProducts)
                        <form
                            action="{{ route('products.import') }}"
                            method="POST"
                            enctype="multipart/form-data"
                            class="import-form">

                            @csrf

                            <input
                                type="file"
                                name="file"
                              accept=".xlsx,.xls"
                                required>

                            <button type="submit" class="import-btn">
                                ↑ Import Excel
                            </button>

                        </form>
                    @endif

                    @if ($canExportProducts)
                        <a
                            href="{{ route('products.export') }}"
                            class="export-btn">
                            ↓ Export Excel
                        </a>
                    @endif

                </div>

            </div>

            <div class="table-wrap">

                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>SKU</th>
                            <th>Ukuran</th>
                            <th>Warna</th>
                            <th>Berat</th>
                            <th>Harga</th>
                            <th>Stok</th>

                            @if ($canManageProducts)
                                <th>Aksi</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($products as $index => $product)

                            @php
                                $productAttributes = $product->attributes->keyBy('name');

                                $size = $productAttributes->get('Ukuran')?->pivot->value
                                    ?? $product->size;

                                $color = $productAttributes->get('Warna')?->pivot->value
                                    ?? $product->color;

                                $weight = $productAttributes->get('Berat')?->pivot->value;
                            @endphp

                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td class="product-name">
                                    {{ $product->name }}
                                </td>

                                <td>
                                    {{ $product->categoryRelation?->name ?? $product->category ?? '-' }}
                                </td>

                                <td>
                                    <span class="sku">
                                        {{ $product->sku }}
                                    </span>
                                </td>

                                <td>{{ $size ?: '-' }}</td>
                                <td>{{ $color ?: '-' }}</td>
                                <td>{{ $weight ? $weight . ' kg' : '-' }}</td>

                                <td>
                                    Rp{{ number_format($product->price, 0, ',', '.') }}
                                </td>

                                <td>
                                    <span class="stock-badge {{ $product->stock <= $product->minimum_stock ? 'low-stock' : '' }}">
                                        {{ $product->stock }} unit
                                    </span>
                                </td>

                                @if ($canManageProducts)
                                    <td>

                                        <a
                                            href="{{ url('/products/' . $product->id . '/edit') }}"
                                            class="edit-btn">
                                            Edit
                                        </a>

                                        <form
                                            action="{{ url('/products/' . $product->id) }}"
                                            method="POST"
                                            style="display:inline;"
                                            onsubmit="return confirm('Yakin ingin menghapus produk ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="delete-btn">
                                                Hapus
                                            </button>

                                        </form>

                                    </td>
                                @endif

                            </tr>

                        @empty

                            <tr>
                                <td
                                    colspan="{{ $canManageProducts ? 10 : 9 }}"
                                    class="empty">

                                    📦
                                    <br><br>

                                    Belum ada produk yang tersimpan.
                                    <br>

                                    @if ($canManageProducts)
                                        Silakan tambahkan produk melalui formulir di atas.
                                    @else
                                        Belum ada data produk untuk ditampilkan.
                                    @endif

                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>

            </div>

        </section>

    </main>

    <script>
        const menuButton = document.getElementById('mobileMenuToggle');
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('sidebarBackdrop');

        function closeMenu() {
            sidebar.classList.remove('open');
            backdrop.classList.remove('show');

            menuButton.setAttribute('aria-expanded', 'false');
            menuButton.setAttribute('aria-label', 'Buka menu');
            menuButton.textContent = '☰';
        }

        menuButton.addEventListener('click', function () {
            const isOpen = sidebar.classList.toggle('open');

            backdrop.classList.toggle('show', isOpen);

            menuButton.setAttribute('aria-expanded', isOpen);
            menuButton.setAttribute(
                'aria-label',
                isOpen ? 'Tutup menu' : 'Buka menu'
            );

            menuButton.textContent = isOpen ? '✕' : '☰';
        });

        backdrop.addEventListener('click', closeMenu);

        document.querySelectorAll('.sidebar a').forEach(link => {
            link.addEventListener('click', closeMenu);
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 650) {
                closeMenu();
            }
        });
    </script>

</body>
</html>
