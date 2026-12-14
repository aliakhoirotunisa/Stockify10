@php
    $isAdmin = auth()->user()->role === 'admin';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kategori | Stockify</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
            background: #f3f7fb;
            color: #102a43;
        }

        .page {
            max-width: 1250px;
            margin: auto;
            padding: 35px 28px 55px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        .breadcrumb {
            color: #19758c;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1.3px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .page-title {
            font-size: 30px;
            font-weight: 800;
            color: #102a43;
            letter-spacing: -0.8px;
            margin: 0;
        }

        .page-subtitle {
            color: #718096;
            font-size: 14px;
            margin-top: 9px;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            text-decoration: none;
            background: white;
            color: #164e63;
            border: 1px solid #dce7ef;
            border-radius: 12px;
            padding: 12px 17px;
            font-size: 13px;
            font-weight: 700;
            transition: .2s;
        }

        .back-btn:hover {
            background: #164e63;
            color: white;
            transform: translateY(-2px);
        }

        .welcome-banner {
            position: relative;
            overflow: hidden;
            background: linear-gradient(120deg, #102a43, #164e63 65%, #19758c);
            color: white;
            border-radius: 20px;
            padding: 27px 30px;
            margin-bottom: 25px;
            box-shadow: 0 12px 28px rgba(16, 42, 67, .13);
        }

        .welcome-banner::after {
            content: "";
            position: absolute;
            width: 210px;
            height: 210px;
            right: 35px;
            top: -100px;
            border: 35px solid rgba(255,255,255,.07);
            border-radius: 50%;
        }

        .welcome-banner h2 {
            font-size: 20px;
            font-weight: 800;
            margin: 0 0 8px;
            position: relative;
            z-index: 1;
        }

        .welcome-banner p {
            color: #d9edf3;
            font-size: 13px;
            margin: 0;
            position: relative;
            z-index: 1;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            border: 1px solid #e7eef4;
            border-radius: 17px;
            padding: 22px;
            display: flex;
            align-items: center;
            gap: 17px;
            box-shadow: 0 5px 18px rgba(16,42,67,.04);
        }

        .stat-icon {
            width: 52px;
            height: 52px;
            border-radius: 15px;
            background: #e5f4f7;
            color: #19758c;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            flex-shrink: 0;
        }

        .stat-label {
            color: #718096;
            font-size: 12px;
            margin-bottom: 5px;
        }

        .stat-number {
            color: #102a43;
            font-size: 25px;
            font-weight: 800;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 350px minmax(0, 1fr);
            gap: 22px;
            align-items: start;
        }

        .content-grid.manager-view {
            grid-template-columns: minmax(0, 1fr);
        }

        .panel {
            background: white;
            border: 1px solid #e7eef4;
            border-radius: 18px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(16,42,67,.045);
        }

        .panel-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 21px;
        }

        .panel-icon {
            width: 42px;
            height: 42px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 12px;
            background: #e8f4f7;
            color: #164e63;
            font-size: 19px;
        }

        .panel-heading h2 {
            margin: 0;
            font-size: 17px;
            font-weight: 800;
            color: #102a43;
        }

        .panel-heading p {
            color: #8493a3;
            font-size: 12px;
            margin: 4px 0 0;
        }

        .form-group {
            margin-bottom: 17px;
        }

        .form-group label {
            display: block;
            color: #334e68;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .field {
            width: 100%;
            border: 1px solid #dce5ec;
            background: #fbfdff;
            border-radius: 11px;
            padding: 12px 14px;
            font-size: 13px;
            color: #102a43;
            outline: none;
            transition: .2s;
        }

        .field:focus {
            border-color: #19758c;
            box-shadow: 0 0 0 3px rgba(25,117,140,.10);
            background: white;
        }

        textarea.field {
            min-height: 110px;
            resize: vertical;
        }

        .primary-btn {
            width: 100%;
            border: none;
            border-radius: 11px;
            padding: 13px 17px;
            background: linear-gradient(110deg, #164e63, #19758c);
            color: white;
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
            transition: .2s;
        }

        .primary-btn:hover {
            box-shadow: 0 7px 16px rgba(22,78,99,.2);
            transform: translateY(-2px);
        }

        .table-panel {
            min-width: 0;
        }

        .table-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .table-heading h2 {
            color: #102a43;
            font-size: 17px;
            font-weight: 800;
            margin: 0;
        }

        .total-badge {
            background: #e8f4f7;
            color: #164e63;
            border-radius: 30px;
            padding: 8px 13px;
            font-size: 11px;
            font-weight: 800;
        }

        .table-wrapper {
            overflow-x: auto;
            border: 1px solid #e9eff4;
            border-radius: 13px;
        }

        table {
            width: 100%;
            min-width: 620px;
            border-collapse: collapse;
        }

        th {
            background: #f3f8fb;
            color: #52677b;
            padding: 15px 14px;
            font-size: 11px;
            font-weight: 800;
            text-align: left;
            text-transform: uppercase;
            letter-spacing: .5px;
            white-space: nowrap;
        }

        td {
            padding: 16px 14px;
            border-top: 1px solid #edf1f5;
            color: #52677b;
            font-size: 13px;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #f9fcfd;
        }

        .number-cell {
            color: #94a3b8;
            font-weight: 700;
        }

        .category-name {
            color: #102a43;
            font-weight: 800;
        }

        .product-badge {
            display: inline-block;
            background: #e8f4f7;
            color: #164e63;
            padding: 7px 11px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }

        .action-group {
            display: flex;
            gap: 7px;
            align-items: center;
        }

        .action-btn {
            border: none;
            padding: 8px 11px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
            transition: .2s;
        }

        .edit-btn {
            background: #e5f4f7;
            color: #166477;
        }

        .edit-btn:hover {
            background: #cceaf0;
        }

        .delete-btn {
            background: #fff0f0;
            color: #c24141;
        }

        .delete-btn:hover {
            background: #ffe0e0;
        }

        .alert {
            padding: 14px 17px;
            border-radius: 12px;
            margin-bottom: 18px;
            font-size: 13px;
            font-weight: 600;
        }

        .alert-success {
            background: #e9f8ef;
            color: #217346;
            border: 1px solid #c9ecd5;
        }

        .alert-error {
            background: #fff0f0;
            color: #b42318;
            border: 1px solid #f5d0d0;
        }

        .empty-state {
            text-align: center;
            padding: 35px 15px;
            color: #8493a3;
        }

        .empty-icon {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .modal-overlay {
            position: fixed;
            inset: 0;
            z-index: 1000;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(9, 30, 48, .58);
            backdrop-filter: blur(4px);
        }

        .modal-box {
            width: 100%;
            max-width: 470px;
            background: white;
            border-radius: 19px;
            padding: 27px;
            box-shadow: 0 20px 60px rgba(0,0,0,.2);
            animation: modalIn .2s ease;
        }

        @keyframes modalIn {
            from {
                opacity: 0;
                transform: translateY(12px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-title {
            font-size: 19px;
            font-weight: 800;
            color: #102a43;
            margin: 0 0 7px;
        }

        .modal-description {
            font-size: 12px;
            color: #8493a3;
            margin-bottom: 22px;
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 22px;
        }

        .cancel-btn {
            border: none;
            background: #edf2f6;
            color: #52677b;
            border-radius: 10px;
            padding: 11px 16px;
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
        }

        .save-btn {
            border: none;
            background: #164e63;
            color: white;
            border-radius: 10px;
            padding: 11px 17px;
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
        }

        .save-btn:hover {
            background: #19758c;
        }

        @media (max-width: 850px) {
            .content-grid {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 560px) {
            .page {
                padding: 23px 15px 40px;
            }

            .page-title {
                font-size: 24px;
            }

            .welcome-banner {
                padding: 23px 20px;
            }

            .panel {
                padding: 19px;
            }

            .stats-grid {
                gap: 10px;
            }

            .stat-card {
                padding: 14px;
                gap: 10px;
            }

            .stat-icon {
                width: 40px;
                height: 40px;
                font-size: 18px;
            }

            .stat-number {
                font-size: 21px;
            }

            .stat-label {
                font-size: 10px;
            }
        }
    </style>
</head>

<body>
<div class="page">

    <!-- HEADER -->
    <header class="topbar">
        <div>
            <div class="breadcrumb">Stockify / Master Data / Kategori</div>
            <h1 class="page-title">Manajemen Kategori</h1>
            <p class="page-subtitle">
                Atur dan kelompokkan barang agar data persediaan lebih terorganisir.
            </p>
        </div>

        <a href="{{ url('/dashboard') }}" class="back-btn">
            <span>←</span> Kembali ke Dashboard
        </a>
    </header>

    <!-- BANNER -->
    <section class="welcome-banner">
        <h2>Manajemen Kategori Barang</h2>
        <p>
            @if($isAdmin)
                Buat, perbarui, dan pantau kategori yang digunakan dalam sistem persediaan Stockify.
            @else
                Lihat informasi kategori barang yang tersedia dalam sistem persediaan Stockify.
            @endif
        </p>
    </section>

    <!-- NOTIFIKASI -->
    @if(session('success'))
        <div class="alert alert-success">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul style="margin: 8px 0 0 18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- STATISTIK -->
    <section class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">▦</div>
            <div>
                <div class="stat-label">Total Kategori</div>
                <div class="stat-number">{{ $categories->count() }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">📦</div>
            <div>
                <div class="stat-label">Total Produk Terdaftar</div>
                <div class="stat-number">{{ $categories->sum('products_count') }}</div>
            </div>
        </div>
    </section>

    <!-- FORM DAN TABEL -->
    <main class="content-grid {{ $isAdmin ? '' : 'manager-view' }}">

        <!-- FORM TAMBAH: ADMIN SAJA -->
        @if($isAdmin)
            <section class="panel">
                <div class="panel-heading">
                    <div class="panel-icon">＋</div>
                    <div>
                        <h2>Tambah Kategori</h2>
                        <p>Masukkan kategori barang baru.</p>
                    </div>
                </div>

                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="name">Nama Kategori</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="field"
                            placeholder="Contoh: Elektronik"
                            value="{{ old('name') }}"
                            maxlength="255"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="description">Deskripsi</label>
                        <textarea
                            id="description"
                            name="description"
                            class="field"
                            placeholder="Tuliskan keterangan kategori (opsional)"
                            rows="4"
                        >{{ old('description') }}</textarea>
                    </div>

                    <button type="submit" class="primary-btn">
                        + Tambahkan Kategori
                    </button>
                </form>
            </section>
        @endif

        <!-- DAFTAR KATEGORI -->
        <section class="panel table-panel">
            <div class="table-heading">
                <div class="panel-heading" style="margin-bottom: 0;">
                    <div class="panel-icon">☷</div>
                    <div>
                        <h2>Daftar Kategori</h2>
                        <p>Informasi kategori barang yang tersedia.</p>
                    </div>
                </div>

                <span class="total-badge">
                    {{ $categories->count() }} Kategori
                </span>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th>Jumlah Produk</th>
                            @if($isAdmin)
                                <th>Aksi</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($categories as $category)
                            <tr>
                                <td class="number-cell">
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    <span class="category-name">
                                        {{ $category->name }}
                                    </span>
                                </td>

                                <td>
                                    {{ $category->description ?: 'Belum ada deskripsi' }}
                                </td>

                                <td>
                                    <span class="product-badge">
                                        {{ $category->products_count }} Produk
                                    </span>
                                </td>

                                @if($isAdmin)
                                    <td>
                                        <div class="action-group">
                                            <button
                                                type="button"
                                                class="action-btn edit-btn"
                                                onclick="editCategory(
                                                    {{ $category->id }},
                                                    {{ Js::from($category->name) }},
                                                    {{ Js::from($category->description) }}
                                                )"
                                            >
                                                ✎ Edit
                                            </button>

                                            <form
                                                action="{{ route('categories.destroy', $category) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus kategori {{ addslashes($category->name) }}?')"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="action-btn delete-btn">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $isAdmin ? 5 : 4 }}">
                                    <div class="empty-state">
                                        <div class="empty-icon">📂</div>
                                        <strong>Belum ada kategori</strong>
                                        <p>
                                            @if($isAdmin)
                                                Tambahkan kategori pertama melalui formulir.
                                            @else
                                                Belum ada kategori yang tersedia.
                                            @endif
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

    </main>
</div>

<!-- MODAL EDIT: ADMIN SAJA -->
@if($isAdmin)
    <div id="editModal" class="modal-overlay">
        <div class="modal-box">
            <h2 class="modal-title">Edit Kategori</h2>
            <p class="modal-description">
                Perbarui informasi kategori barang.
            </p>

            <form id="editForm" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="editName">Nama Kategori</label>
                    <input
                        type="text"
                        name="name"
                        id="editName"
                        class="field"
                        maxlength="255"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="editDescription">Deskripsi</label>
                    <textarea
                        name="description"
                        id="editDescription"
                        class="field"
                        rows="4"
                    ></textarea>
                </div>

                <div class="modal-actions">
                    <button
                        type="button"
                        class="cancel-btn"
                        onclick="closeModal()"
                    >
                        Batal
                    </button>

                    <button type="submit" class="save-btn">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function editCategory(id, name, description) {
            const modal = document.getElementById('editModal');

            document.getElementById('editForm').action = '/categories/' + id;
            document.getElementById('editName').value = name;
            document.getElementById('editDescription').value = description || '';

            modal.style.display = 'flex';
            document.getElementById('editName').focus();
        }

        function closeModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        document.getElementById('editModal').addEventListener('click', function(event) {
            if (event.target === this) {
                closeModal();
            }
        });

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeModal();
            }
        });
    </script>
@endif

</body>
</html>
