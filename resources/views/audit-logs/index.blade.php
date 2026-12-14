
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audit Log | Stockify</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            background: #f3f7fb;
            color: #243b53;
        }

        .container {
            width: min(1450px, 100%);
            margin: 0 auto;
            padding: 35px 28px;
        }

        /* HEADER */
        .hero {
            position: relative;
            overflow: hidden;
            background: linear-gradient(120deg, #102a43, #164e63, #19758c);
            padding: 35px;
            border-radius: 20px;
            color: white;
            margin-bottom: 30px;
            box-shadow: 0 12px 30px rgba(16, 42, 67, .14);
        }

        .hero::before {
            content: "";
            position: absolute;
            width: 250px;
            height: 250px;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 50%;
            right: -65px;
            top: -120px;
        }

        .hero::after {
            content: "";
            position: absolute;
            width: 180px;
            height: 180px;
            border: 1px solid rgba(255,255,255,.10);
            border-radius: 50%;
            right: 100px;
            bottom: -130px;
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .hero-label {
            display: inline-block;
            padding: 7px 13px;
            background: rgba(255,255,255,.13);
            border: 1px solid rgba(255,255,255,.16);
            border-radius: 30px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 15px;
        }

        .hero h1 {
            font-size: 30px;
            font-weight: 750;
            margin-bottom: 9px;
        }

        .hero p {
            color: #d9edf2;
            font-size: 14px;
            line-height: 1.7;
        }

        /* SECTION HEADER */
        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .section-heading h2 {
            color: #102a43;
            font-size: 21px;
            font-weight: 750;
            margin-bottom: 6px;
        }

        .section-heading p {
            color: #829ab1;
            font-size: 13px;
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 12px 18px;
            background: #164e63;
            color: white;
            border-radius: 10px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 650;
            transition: .2s;
        }

        .back-button:hover {
            background: #102a43;
            transform: translateY(-2px);
        }

        /* SUMMARY CARDS */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 27px;
        }

        .summary-card {
            background: white;
            border: 1px solid #e8eef3;
            border-radius: 16px;
            padding: 22px;
            box-shadow: 0 5px 18px rgba(16,42,67,.035);
            display: flex;
            align-items: center;
            gap: 17px;
            transition: .2s;
        }

        .summary-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 24px rgba(16,42,67,.08);
        }

        .summary-icon {
            width: 52px;
            height: 52px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #e6f4f7;
            color: #16758a;
            border-radius: 14px;
            font-size: 23px;
        }

        .summary-info p {
            color: #829ab1;
            font-size: 12px;
            margin-bottom: 7px;
        }

        .summary-info h3 {
            color: #102a43;
            font-size: 25px;
            font-weight: 750;
        }

        /* TABLE CARD */
        .table-card {
            background: white;
            border: 1px solid #e8eef3;
            border-radius: 18px;
            padding: 25px;
            box-shadow: 0 6px 22px rgba(16,42,67,.045);
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 21px;
        }

        .table-header h3 {
            color: #102a43;
            font-size: 18px;
            font-weight: 750;
            margin-bottom: 5px;
        }

        .table-header p {
            color: #829ab1;
            font-size: 12px;
        }

        .total-label {
            padding: 9px 13px;
            background: #eaf5f7;
            color: #126078;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 700;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #edf2f5;
            border-radius: 12px;
        }

        table {
            width: 100%;
            min-width: 900px;
            border-collapse: collapse;
        }

        thead th {
            background: #edf5f8;
            color: #164e63;
            padding: 16px 14px;
            text-align: left;
            font-size: 11px;
            font-weight: 750;
            text-transform: uppercase;
            letter-spacing: .5px;
            white-space: nowrap;
        }

        tbody td {
            padding: 17px 14px;
            border-bottom: 1px solid #edf2f5;
            font-size: 13px;
            color: #486581;
            vertical-align: middle;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr {
            transition: background .2s;
        }

        tbody tr:hover {
            background: #f7fbfc;
        }

        .number {
            color: #829ab1;
            font-weight: 700;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 150px;
        }

        .user-avatar {
            width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: #e6f4f7;
            color: #126078;
            font-size: 13px;
            font-weight: 800;
            flex-shrink: 0;
        }

        .user-name {
            color: #243b53;
            font-weight: 650;
        }

        .activity-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 11px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 750;
            white-space: nowrap;
        }

        .login-badge {
            background: #e1f5ed;
            color: #16805a;
        }

        .logout-badge {
            background: #fff0e7;
            color: #c46a32;
        }

        .other-badge {
            background: #eaf1fb;
            color: #4169a0;
        }

        .description {
            min-width: 220px;
            line-height: 1.6;
        }

        .ip-address {
            display: inline-block;
            padding: 6px 9px;
            background: #f1f5f9;
            border-radius: 7px;
            color: #52677d;
            font-size: 12px;
            white-space: nowrap;
        }

        .date {
            color: #52677d;
            white-space: nowrap;
            line-height: 1.6;
        }

        .empty {
            text-align: center;
            padding: 55px 20px !important;
            color: #829ab1;
        }

        .empty-icon {
            font-size: 35px;
            display: block;
            margin-bottom: 10px;
        }

        /* PAGINATION */
        .pagination {
            margin-top: 23px;
        }

        .pagination nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .pagination nav p {
            font-size: 12px;
            color: #829ab1;
        }

        /* RESPONSIVE */
        @media (max-width: 800px) {
            .container {
                padding: 22px 16px;
            }

            .summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .hero {
                padding: 28px 23px;
            }
        }

        @media (max-width: 520px) {
            .summary-grid {
                grid-template-columns: 1fr;
            }

            .hero h1 {
                font-size: 24px;
            }

            .table-card {
                padding: 16px;
            }

            .section-heading h2 {
                font-size: 19px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <!-- HEADER -->
    <header class="hero">
        <div class="hero-content">
            <span class="hero-label">STOCKIFY MANAGEMENT SYSTEM</span>
            <h1>Riwayat Aktivitas</h1>
            <p>
                Pantau dan kelola catatan aktivitas pengguna
                dalam sistem manajemen persediaan Stockify.
            </p>
        </div>
    </header>


    <!-- JUDUL HALAMAN -->
    <section class="section-heading">
        <div>
            <h2>Monitoring Aktivitas</h2>
            <p>Informasi aktivitas pengguna yang tercatat di dalam sistem.</p>
        </div>

        <a href="{{ route('dashboard') }}" class="back-button">
            <span>←</span>
            Kembali ke Dashboard
        </a>
    </section>


    <!-- RINGKASAN -->
    <section class="summary-grid">

        <div class="summary-card">
            <div class="summary-icon">📋</div>
            <div class="summary-info">
                <p>Total Seluruh Aktivitas</p>
                <h3>{{ number_format($logs->total()) }}</h3>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon">📑</div>
            <div class="summary-info">
                <p>Aktivitas di Halaman Ini</p>
                <h3>{{ number_format($logs->count()) }}</h3>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon">📄</div>
            <div class="summary-info">
                <p>Halaman Aktif</p>
                <h3>{{ $logs->currentPage() }}</h3>
            </div>
        </div>

    </section>


    <!-- TABEL RIWAYAT -->
    <section class="table-card">

        <div class="table-header">
            <div>
                <h3>Daftar Riwayat Aktivitas</h3>
                <p>Catatan aktivitas pengguna Stockify secara kronologis.</p>
            </div>

            <span class="total-label">
                {{ number_format($logs->total()) }} Catatan
            </span>
        </div>


        <div class="table-wrapper">
            <table>

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Pengguna</th>
                        <th>Aktivitas</th>
                        <th>Keterangan</th>
                        <th>Alamat IP</th>
                        <th>Waktu</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($logs as $log)

                        <tr>

                            <td class="number">
                                {{ $logs->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <div class="user-info">
                                    <div class="user-avatar">
                                        {{ strtoupper(substr($log->user->name ?? 'P', 0, 1)) }}
                                    </div>

                                    <span class="user-name">
                                        {{ $log->user->name ?? 'Pengguna dihapus' }}
                                    </span>
                                </div>
                            </td>

                            <td>
                                @php
                                    $action = strtolower($log->action ?? '');
                                @endphp

                                @if ($action === 'login')
                                    <span class="activity-badge login-badge">
                                        ● Login
                                    </span>
                                @elseif ($action === 'logout')
                                    <span class="activity-badge logout-badge">
                                        ● Logout
                                    </span>
                                @else
                                    <span class="activity-badge other-badge">
                                        ● {{ $log->action ?? 'Aktivitas' }}
                                    </span>
                                @endif
                            </td>

                            <td class="description">
                                {{ $log->description ?? '-' }}
                            </td>

                            <td>
                                <span class="ip-address">
                                    {{ $log->ip_address ?? '-' }}
                                </span>
                            </td>

                            <td class="date">
                                {{ $log->created_at ? $log->created_at->format('d-m-Y H:i') : '-' }}
                                WIB
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="empty">
                                <span class="empty-icon">📭</span>
                                Belum ada aktivitas yang tercatat.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>


        <!-- PAGINATION -->
        <div class="pagination">
            {{ $logs->links() }}
        </div>

    </section>

</div>

</body>
</html>
