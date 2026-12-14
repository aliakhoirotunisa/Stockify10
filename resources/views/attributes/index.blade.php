
@php
    $isAdmin = auth()->user()->role === 'admin';

    $totalAttributes = $attributes->count();

    $totalSystemAttributes = $attributes->filter(function ($attribute) {
        return in_array($attribute->name, ['Ukuran', 'Warna', 'Berat'], true);
    })->count();

    $totalCustomAttributes = $totalAttributes - $totalSystemAttributes;
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manajemen Atribut - Stockify</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Segoe UI', sans-serif;
            background: #f2f6fa;
            color: #243b53;
            min-height: 100vh;
        }

        .page {
            width: 100%;
            max-width: 1500px;
            margin: auto;
            padding: 30px 38px;
        }

        /* TOP NAVIGATION */

        .top-navigation {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
            gap: 15px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #102a43, #19758c);
            color: white;
            border-radius: 13px;
            font-size: 21px;
            font-weight: 800;
        }

        .brand-name {
            font-size: 17px;
            font-weight: 800;
            color: #102a43;
        }

        .brand-subtitle {
            font-size: 11px;
            color: #829ab1;
            margin-top: 4px;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 11px 17px;
            background: white;
            border: 1px solid #dce6ee;
            border-radius: 10px;
            color: #164e63;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            transition: .2s;
        }

        .btn-back:hover {
            background: #e8f4f7;
            border-color: #a9d3df;
            transform: translateY(-2px);
        }

        /* HEADER */

        .header {
            position: relative;
            overflow: hidden;
            background: linear-gradient(120deg, #102a43, #164e63, #19758c);
            color: white;
            padding: 34px;
            border-radius: 20px;
            margin-bottom: 25px;
            box-shadow: 0 10px 25px rgba(16, 42, 67, .13);
        }

        .header::after {
            content: "";
            position: absolute;
            width: 220px;
            height: 220px;
            border: 35px solid rgba(255,255,255,.06);
            border-radius: 50%;
            right: -50px;
            top: -110px;
        }

        .header-content {
            position: relative;
            z-index: 1;
        }

        .header-label {
            display: inline-block;
            padding: 7px 12px;
            background: rgba(255,255,255,.13);
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 14px;
        }

        .header h1 {
            font-size: 29px;
            font-weight: 800;
            margin-bottom: 10px;
            letter-spacing: -.5px;
        }

        .header p {
            color: #d9edf4;
            font-size: 13px;
            line-height: 1.7;
            max-width: 600px;
        }

        /* STATISTICS */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            border: 1px solid #e4edf3;
            border-radius: 16px;
            padding: 21px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: 0 5px 18px rgba(16,42,67,.035);
            transition: .2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 9px 22px rgba(16,42,67,.08);
        }

        .stat-icon {
            width: 49px;
            height: 49px;
            min-width: 49px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .icon-total {
            background: #e4f3f7;
        }

        .icon-system {
            background: #e6f6ed;
        }

        .icon-custom {
            background: #eeeaff;
        }

        .stat-label {
            font-size: 11px;
            color: #829ab1;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .stat-number {
            font-size: 25px;
            font-weight: 800;
            color: #102a43;
        }

        /* CONTENT */

        .content {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 22px;
        }

        .card {
            background: white;
            border-radius: 17px;
            padding: 26px;
            border: 1px solid #e5edf3;
            box-shadow: 0 5px 20px rgba(16,42,67,.04);
        }

        .card-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 22px;
        }

        .heading-left {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .heading-icon {
            width: 43px;
            height: 43px;
            min-width: 43px;
            background: #e8f4f7;
            color: #19758c;
            border-radius: 12px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 20px;
        }

        .card h2 {
            font-size: 17px;
            color: #102a43;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .card-description {
            color: #829ab1;
            font-size: 11px;
            line-height: 1.6;
        }

        .section-tag {
            background: #e8f4f7;
            color: #155e75;
            padding: 8px 13px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* FORM */

        .form-group {
            margin-bottom: 19px;
        }

        .form-group label {
            display: block;
            margin-bottom: 9px;
            font-size: 12px;
            font-weight: 700;
            color: #334e68;
        }

        .field {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #d9e2ec;
            border-radius: 10px;
            outline: none;
            font-family: inherit;
            font-size: 13px;
            background: #fcfdfe;
            color: #243b53;
            transition: .2s;
        }

        .field:focus {
            border-color: #19758c;
            background: white;
            box-shadow: 0 0 0 4px rgba(25,117,140,.09);
        }

        .field::placeholder {
            color: #9fb3c8;
        }

        textarea.field {
            resize: vertical;
            min-height: 100px;
        }

        .btn {
            border: none;
            padding: 12px 19px;
            border-radius: 10px;
            cursor: pointer;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            transition: .2s;
        }

        .btn-primary {
            background: linear-gradient(120deg, #164e63, #19758c);
            color: white;
            box-shadow: 0 4px 10px rgba(22,78,99,.15);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 15px rgba(22,78,99,.2);
        }

        .btn-edit {
            background: #e1f0f5;
            color: #12617a;
        }

        .btn-edit:hover {
            background: #cceaf0;
        }

        .btn-delete {
            background: #fde8e8;
            color: #b42318;
        }

        .btn-delete:hover {
            background: #fbd0d0;
        }

        /* READ ONLY */

        .readonly {
            background: #eaf5f8;
            border: 1px solid #d4eaf0;
            color: #155e75;
            padding: 17px 19px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 12px;
            line-height: 1.7;
        }

        /* ALERT */

        .alert {
            padding: 15px 18px;
            border-radius: 11px;
            margin-bottom: 18px;
            font-size: 12px;
            line-height: 1.7;
        }

        .success {
            background: #e3fcef;
            color: #176b45;
            border: 1px solid #b7e8cc;
        }

        .error {
            background: #fde8e8;
            color: #a61b1b;
            border: 1px solid #f7caca;
        }

        /* TABLE */

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #e8eef3;
            border-radius: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }

        th {
            background: #f0f6f9;
            color: #486581;
            text-align: left;
            padding: 16px 15px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .5px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        td {
            padding: 16px 15px;
            border-bottom: 1px solid #edf2f7;
            font-size: 12px;
            color: #334e68;
            line-height: 1.6;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover td {
            background: #f8fbfd;
        }

        .number-cell {
            color: #829ab1;
            font-weight: 700;
        }

        .attribute-name {
            color: #102a43;
            font-weight: 800;
        }

        .badge {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .badge-text {
            background: #e1f0f5;
            color: #12617a;
        }

        .badge-number {
            background: #e8e7ff;
            color: #5145a5;
        }

        .badge-system {
            background: #e3fcef;
            color: #176b45;
        }

        .actions {
            display: flex;
            gap: 7px;
            align-items: center;
        }

        .actions .btn {
            padding: 8px 12px;
            font-size: 10px;
        }

        .empty {
            text-align: center;
            padding: 40px 20px;
            color: #829ab1;
            font-size: 13px;
        }

        /* MODAL */

        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(16,42,67,.62);
            justify-content: center;
            align-items: center;
            padding: 20px;
            z-index: 1000;
            backdrop-filter: blur(4px);
        }

        .modal-box {
            background: white;
            width: 100%;
            max-width: 490px;
            padding: 28px;
            border-radius: 18px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0,0,0,.2);
        }

        .modal-title {
            font-size: 20px;
            color: #102a43;
            margin-bottom: 8px;
            font-weight: 800;
        }

        .modal-description {
            color: #829ab1;
            font-size: 12px;
            margin-bottom: 23px;
            line-height: 1.6;
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 22px;
        }

        .cancel-btn {
            background: #edf2f7;
            color: #334e68;
        }

        .save-btn {
            background: #164e63;
            color: white;
        }

        /* RESPONSIVE */

        @media (max-width: 800px) {
            .page {
                padding: 20px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .header {
                padding: 25px;
            }

            .header h1 {
                font-size: 23px;
            }

            .card {
                padding: 19px;
            }
        }

        @media (max-width: 480px) {
            .page {
                padding: 14px;
            }

            .brand-name {
                font-size: 14px;
            }

            .btn-back {
                padding: 10px;
                font-size: 10px;
            }

            .top-navigation {
                align-items: flex-start;
            }

            .card-heading {
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>

<div class="page">

    <!-- NAVIGATION -->
    <div class="top-navigation">

        <div class="brand">
            <div class="brand-icon">S</div>
            <div>
                <div class="brand-name">STOCKIFY</div>
                <div class="brand-subtitle">Sistem Informasi Persediaan</div>
            </div>
        </div>

        <a href="{{ route('dashboard') }}" class="btn-back">
            ← Kembali ke Dashboard
        </a>

    </div>

    <!-- HEADER -->
    <header class="header">
        <div class="header-content">
            <div class="header-label">MASTER DATA</div>

            <h1>Manajemen Atribut</h1>

            <p>
                Kelola atribut tambahan untuk melengkapi informasi produk.
                Atur jenis data dan deskripsi atribut dalam satu halaman.
            </p>
        </div>
    </header>

    <!-- ALERT -->
    @if(session('success'))
        <div class="alert success">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert error">
            <strong>Terjadi kesalahan:</strong>
            <ul style="margin: 8px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- STATISTICS -->
    <section class="stats-grid">

        <div class="stat-card">
            <div class="stat-icon icon-total">▦</div>
            <div>
                <div class="stat-label">Total Atribut</div>
                <div class="stat-number">{{ $totalAttributes }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon icon-system">✓</div>
            <div>
                <div class="stat-label">Atribut Bawaan</div>
                <div class="stat-number">{{ $totalSystemAttributes }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon icon-custom">✦</div>
            <div>
                <div class="stat-label">Atribut Tambahan</div>
                <div class="stat-number">{{ $totalCustomAttributes }}</div>
            </div>
        </div>

    </section>

    <!-- CONTENT -->
    <div class="content">

        @if($isAdmin)

            <!-- FORM TAMBAH -->
            <section class="card">

                <div class="card-heading">
                    <div class="heading-left">
                        <div class="heading-icon">＋</div>
                        <div>
                            <h2>Tambah Atribut Baru</h2>
                            <p class="card-description">
                                Tambahkan atribut untuk melengkapi informasi produk.
                            </p>
                        </div>
                    </div>

                    <span class="section-tag">ADMIN</span>
                </div>

                <form action="{{ route('attributes.store') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="name">Nama Atribut</label>

                        <input
                            type="text"
                            name="name"
                            id="name"
                            class="field"
                            placeholder="Contoh: Material"
                            maxlength="255"
                            value="{{ old('name') }}"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="type">Jenis Data</label>

                        <select name="type" id="type" class="field" required>
                            <option value="">Pilih jenis data</option>
                            <option value="text" {{ old('type') === 'text' ? 'selected' : '' }}>
                                Teks
                            </option>
                            <option value="number" {{ old('type') === 'number' ? 'selected' : '' }}>
                                Angka
                            </option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="description">Deskripsi</label>

                        <textarea
                            name="description"
                            id="description"
                            class="field"
                            rows="3"
                            placeholder="Keterangan atribut (opsional)"
                        >{{ old('description') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        ＋ Tambah Atribut
                    </button>

                </form>
            </section>

        @else

            <div class="readonly">
                <strong>Mode lihat saja.</strong>
                Kamu dapat melihat daftar atribut, tetapi tidak dapat menambah,
                mengubah, atau menghapus data.
            </div>

        @endif

        <!-- DAFTAR ATRIBUT -->
        <section class="card">

            <div class="card-heading">

                <div class="heading-left">
                    <div class="heading-icon">☷</div>

                    <div>
                        <h2>Daftar Atribut</h2>
                        <p class="card-description">
                            Seluruh atribut yang tersedia dalam sistem Stockify.
                        </p>
                    </div>
                </div>

                <span class="section-tag">
                    {{ $totalAttributes }} Atribut
                </span>

            </div>

            <div class="table-wrapper">
                <table>

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Atribut</th>
                            <th>Jenis Data</th>
                            <th>Deskripsi</th>
                            <th>Status</th>

                            @if($isAdmin)
                                <th>Aksi</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($attributes as $attribute)

                            @php
                                $isSystem = in_array($attribute->name, [
                                    'Ukuran',
                                    'Warna',
                                    'Berat'
                                ], true);
                            @endphp

                            <tr>

                                <td class="number-cell">
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    <span class="attribute-name">
                                        {{ $attribute->name }}
                                    </span>
                                </td>

                                <td>
                                    @if($attribute->type === 'number')
                                        <span class="badge badge-number">Angka</span>
                                    @else
                                        <span class="badge badge-text">Teks</span>
                                    @endif
                                </td>

                                <td>
                                    {{ $attribute->description ?: '-' }}
                                </td>

                                <td>
                                    @if($isSystem)
                                        <span class="badge badge-system">
                                            Atribut Bawaan
                                        </span>
                                    @else
                                        <span class="badge badge-text">
                                            Tambahan
                                        </span>
                                    @endif
                                </td>

                                @if($isAdmin)
                                    <td>
                                        <div class="actions">

                                            <button
                                                type="button"
                                                class="btn btn-edit"
                                                onclick="editAttribute(
                                                    {{ $attribute->id }},
                                                    {{ Js::from($attribute->name) }},
                                                    {{ Js::from($attribute->type) }},
                                                    {{ Js::from($attribute->description ?? '') }}
                                                )"
                                            >
                                                ✎ Edit
                                            </button>

                                            @if(!$isSystem)
                                                <form
                                                    action="{{ route('attributes.destroy', $attribute->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus atribut ini?')"
                                                >
                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        class="btn btn-delete"
                                                    >
                                                        Hapus
                                                    </button>
                                                </form>
                                            @endif

                                        </div>
                                    </td>
                                @endif

                            </tr>

                        @empty

                            <tr>
                                <td
                                    colspan="{{ $isAdmin ? 6 : 5 }}"
                                    class="empty"
                                >
                                    Belum ada data atribut.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>

        </section>

    </div>
</div>

<!-- MODAL EDIT: ADMIN SAJA -->
@if($isAdmin)

    <div id="editModal" class="modal-overlay">

        <div class="modal-box">

            <h2 class="modal-title">Edit Atribut</h2>

            <p class="modal-description">
                Perbarui informasi atribut barang.
            </p>

            <form id="editForm" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="editName">Nama Atribut</label>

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
                    <label for="editType">Jenis Data</label>

                    <select name="type" id="editType" class="field" required>
                        <option value="text">Teks</option>
                        <option value="number">Angka</option>
                    </select>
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
                        class="btn cancel-btn"
                        onclick="closeModal()"
                    >
                        Batal
                    </button>

                    <button type="submit" class="btn save-btn">
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>
    </div>

    <script>
        function editAttribute(id, name, type, description) {
            const modal = document.getElementById('editModal');

            document.getElementById('editForm').action =
                '/attributes/' + id;

            document.getElementById('editName').value = name;
            document.getElementById('editType').value = type;
            document.getElementById('editDescription').value =
                description || '';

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
