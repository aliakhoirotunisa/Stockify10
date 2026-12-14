<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Persediaan | Stockify</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f1f6fa;
            color: #102a43;
            min-height: 100vh;
            padding: 30px;
        }

        .container {
            max-width: 1350px;
            margin: auto;
        }

        /* HEADER */
        .hero {
            position: relative;
            overflow: hidden;
            background: linear-gradient(120deg, #102a43, #164e63, #19758c);
            color: white;
            padding: 35px;
            border-radius: 22px;
            margin-bottom: 25px;
            box-shadow: 0 12px 30px rgba(16, 42, 67, .15);
        }

        .hero::after {
            content: "";
            position: absolute;
            width: 240px;
            height: 240px;
            border: 25px solid rgba(255,255,255,.07);
            border-radius: 50%;
            right: -35px;
            top: -115px;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .eyebrow {
            font-size: 12px;
            letter-spacing: 2px;
            font-weight: bold;
            color: #a9e4ed;
            margin-bottom: 12px;
        }

        .hero h1 {
            font-size: 30px;
            margin-bottom: 10px;
        }

        .hero p {
            color: #d6eaf0;
            font-size: 14px;
            line-height: 1.7;
        }

        /* TOMBOL HEADER */
        .header-actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    max-width: 100%;
}

        .back-btn,
        .export-btn {
            display: inline-block;
            text-decoration: none;
            padding: 13px 20px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: bold;
            transition: .2s;
            text-align: center;
        }

        .back-btn {
            color: #164e63;
            background: white;
        }

        .back-btn:hover {
            background: #dff4f7;
            transform: translateY(-2px);
        }

        .export-btn {
            color: white;
            background: #16839a;
            border: 1px solid rgba(255,255,255,.25);
        }

        .export-btn:hover {
            background: #11677b;
            transform: translateY(-2px);
        }

        /* STATISTIK */
        .section-label {
            font-size: 13px;
            font-weight: bold;
            color: #647b8e;
            letter-spacing: 1px;
            margin: 28px 0 14px;
            text-transform: uppercase;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: white;
            border: 1px solid #e3edf3;
            border-radius: 17px;
            padding: 21px;
            display: flex;
            align-items: center;
            gap: 14px;
            box-shadow: 0 5px 18px rgba(16,42,67,.045);
            transition: .2s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(16,42,67,.09);
        }

        .stat-icon {
            width: 49px;
            height: 49px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            font-size: 23px;
            background: #e6f5f7;
        }

        .stat-info p {
            font-size: 12px;
            color: #718096;
            margin-bottom: 8px;
        }

        .stat-info h2 {
            font-size: 27px;
            color: #102a43;
        }

        /* PANEL */
        .panel {
            background: white;
            padding: 25px;
            border-radius: 18px;
            margin-bottom: 23px;
            border: 1px solid #e5edf3;
            box-shadow: 0 5px 20px rgba(16,42,67,.045);
        }

        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .panel-title {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .panel-icon {
            width: 43px;
            height: 43px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #e7f4f7;
            border-radius: 12px;
            font-size: 20px;
        }

        .panel-title h3 {
            font-size: 17px;
            color: #102a43;
            margin-bottom: 5px;
        }

        .panel-title p {
            font-size: 12px;
            color: #8494a5;
        }

        .total-badge {
            background: #e8f4f7;
            color: #17617a;
            padding: 8px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        /* TABLE */
        .table-wrap {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #e8eef3;
            border-radius: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th {
            background: #eff6f9;
            color: #426477;
            padding: 15px 14px;
            text-align: left;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .5px;
            white-space: nowrap;
        }

        td {
            padding: 15px 14px;
            border-bottom: 1px solid #edf1f5;
            font-size: 13px;
            color: #52677a;
        }

        tbody tr {
            transition: .2s;
        }

        tbody tr:hover {
            background: #f7fbfd;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .product-name {
            color: #102a43;
            font-weight: bold;
        }

        .sku {
            display: inline-block;
            background: #e9f4f6;
            color: #17617a;
            padding: 6px 9px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: bold;
        }

        .stock-badge {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            background: #e6f7ee;
            color: #16804a;
            white-space: nowrap;
        }

        .stock-low {
            background: #fff0e3;
            color: #c46a16;
        }

        .stock-in {
            background: #e4f7ec;
            color: #16804a;
        }

        .stock-out {
            background: #fff0ed;
            color: #d34b45;
        }

        .difference {
            display: inline-block;
            padding: 7px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            background: #edf1f5;
            color: #52677a;
            white-space: nowrap;
        }

        .difference.positive {
            background: #e4f7ec;
            color: #16804a;
        }

        .difference.negative {
            background: #fff0ed;
            color: #d34b45;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #8998a8;
        }

        .footer {
            text-align: center;
            padding: 15px;
            color: #8494a5;
            font-size: 12px;
        }

        /* RESPONSIVE */
        @media(max-width: 1300px) {
    .stats {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}

        @media(max-width: 650px) {
            body {
                padding: 14px;
            }

            .hero {
                padding: 25px 21px;
            }

            .hero h1 {
                font-size: 24px;
            }

            .header-actions {
                width: 100%;
            }

            .header-actions a {
                flex: 1;
            }

            .stats {
                grid-template-columns: repeat(2, 1fr);
                gap: 10px;
            }

            .stat-card {
                padding: 14px;
                gap: 9px;
            }

            .stat-icon {
                width: 39px;
                height: 39px;
                font-size: 18px;
            }

            .stat-info h2 {
                font-size: 22px;
            }

            .stat-info p {
                font-size: 11px;
            }

            .panel {
                padding: 17px;
            }
        }

        @media(max-width: 380px) {
            .stats {
                grid-template-columns: 1fr;
            }

            .header-actions {
                flex-direction: column;
            }

            .header-actions a {
                width: 100%;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <!-- HEADER -->
    <section class="hero">
        <div class="hero-content">
            <div>
                <div class="eyebrow">STOCKIFY / INVENTORY REPORT</div>

                <h1>📊 Laporan Persediaan</h1>

                <p>
                    Pantau kondisi persediaan, aktivitas barang masuk,
                    barang keluar, dan hasil pemeriksaan stok.
                </p>
            </div>

            <div class="header-actions">
                <a href="{{ route('reports.export') }}" class="export-btn">
                    ↓ Export Excel
                </a>

                <a href="{{ route('dashboard') }}" class="back-btn">
                    ← Kembali ke Dashboard
                </a>
            </div>
        </div>
    </section>

    <!-- STATISTIK -->
    <div class="section-label">Ringkasan Persediaan</div>

    <section class="stats">

        <div class="stat-card">
            <div class="stat-icon">📦</div>
            <div class="stat-info">
                <p>Total Produk</p>
                <h2>{{ number_format($totalProducts ?? 0, 0, ',', '.') }}</h2>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">🏬</div>
            <div class="stat-info">
                <p>Total Stok Saat Ini</p>
                <h2>{{ number_format($totalStock ?? 0, 0, ',', '.') }}</h2>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">📥</div>
            <div class="stat-info">
                <p>Total Barang Masuk</p>
                <h2>{{ number_format($totalIncoming ?? 0, 0, ',', '.') }}</h2>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">📤</div>
            <div class="stat-info">
                <p>Total Barang Keluar</p>
                <h2>{{ number_format($totalOutgoing ?? 0, 0, ',', '.') }}</h2>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">📋</div>
            <div class="stat-info">
                <p>Total Stock Opname</p>
                <h2>{{ number_format($totalOpname ?? 0, 0, ',', '.') }}</h2>
            </div>
        </div>

    </section>

    <!-- DAFTAR PRODUK -->
    <section class="panel">
        <div class="panel-header">
            <div class="panel-title">
                <div class="panel-icon">📦</div>
                <div>
                    <h3>Daftar Persediaan Produk</h3>
                    <p>Informasi stok dan batas minimum setiap produk.</p>
                </div>
            </div>

            <span class="total-badge">{{ $products->count() }} Produk</span>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>SKU</th>
                        <th>Stok</th>
                        <th>Stok Minimum</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($products as $product)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="product-name">{{ $product->name }}</td>
                        <td>{{ $product->categoryRelation->name ?? $product->category }}</td>
                        <td><span class="sku">{{ $product->sku }}</span></td>
                        <td><strong>{{ $product->stock }}</strong> unit</td>
                        <td>{{ $product->minimum_stock }} unit</td>
                        <td>
                            @if($product->stock <= $product->minimum_stock)
                                <span class="stock-badge stock-low">⚠ Stok Minimum</span>
                            @else
                                <span class="stock-badge">✓ Stok Aman</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="empty">Belum ada data produk.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- BARANG MASUK -->
    <section class="panel">
        <div class="panel-header">
            <div class="panel-title">
                <div class="panel-icon">📥</div>
                <div>
                    <h3>Riwayat Barang Masuk</h3>
                    <p>Daftar penerimaan barang dari supplier.</p>
                </div>
            </div>

            <span class="total-badge">{{ $incomings->count() }} Transaksi</span>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Produk</th>
                        <th>Supplier</th>
                        <th>Jumlah</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($incomings as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="product-name">{{ $item->product->name ?? '-' }}</td>
                        <td>{{ $item->supplier->name ?? '-' }}</td>
                        <td>
                            <span class="stock-badge stock-in">
                                +{{ $item->quantity }} unit
                            </span>
                        </td>
                        <td>{{ $item->incoming_date }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="empty">Belum ada riwayat barang masuk.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- BARANG KELUAR -->
    <section class="panel">
        <div class="panel-header">
            <div class="panel-title">
                <div class="panel-icon">📤</div>
                <div>
                    <h3>Riwayat Barang Keluar</h3>
                    <p>Daftar pengeluaran barang dari gudang.</p>
                </div>
            </div>

            <span class="total-badge">{{ $outgoings->count() }} Transaksi</span>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Produk</th>
                        <th>Penerima</th>
                        <th>Jumlah</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($outgoings as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="product-name">{{ $item->product->name ?? '-' }}</td>
                        <td>{{ $item->recipient ?? '-' }}</td>
                        <td>
                            <span class="stock-badge stock-out">
                                -{{ $item->quantity }} unit
                            </span>
                        </td>
                        <td>{{ $item->outgoing_date }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="empty">Belum ada riwayat barang keluar.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- STOCK OPNAME -->
    <section class="panel">
        <div class="panel-header">
            <div class="panel-title">
                <div class="panel-icon">📋</div>
                <div>
                    <h3>Riwayat Stock Opname</h3>
                    <p>Perbandingan stok sistem dengan stok aktual.</p>
                </div>
            </div>

            <span class="total-badge">{{ $opnames->count() }} Pemeriksaan</span>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Produk</th>
                        <th>Stok Sistem</th>
                        <th>Stok Aktual</th>
                        <th>Selisih</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($opnames as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="product-name">{{ $item->product->name ?? '-' }}</td>
                        <td>{{ $item->system_stock }} unit</td>
                        <td>{{ $item->actual_stock }} unit</td>
                        <td>
                            <span class="difference {{ $item->difference > 0 ? 'positive' : ($item->difference < 0 ? 'negative' : '') }}">
                                {{ $item->difference > 0 ? '+' : '' }}{{ $item->difference }} unit
                            </span>
                        </td>
                        <td>{{ $item->created_at->format('d-m-Y') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="empty">Belum ada riwayat stock opname.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <div class="footer">
        Stockify · Sistem Informasi Manajemen Persediaan Barang
    </div>

</div>
</body>
</html>
