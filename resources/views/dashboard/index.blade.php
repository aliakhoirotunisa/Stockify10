
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#102A43">
    <title>Dashboard | Stockify</title>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
        }

        body {
            background: #F3F7FA;
            color: #19364D;
            overflow-x: hidden;
        }

        /* MENU MOBILE */
        .mobile-menu-toggle,
        .sidebar-backdrop {
            display: none;
        }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            height: 100vh;
            height: 100dvh;
            position: fixed;
            top: 0;
            left: 0;
            background: linear-gradient(180deg, #102A43, #123B55);
            padding: 28px 18px;
            overflow-y: auto;
            z-index: 200;
            transition: transform .3s ease;
        }

        .logo {
            color: white;
            font-size: 29px;
            font-weight: 800;
            padding: 0 12px;
            margin-bottom: 12px;
            letter-spacing: -1px;
        }

        .logo span {
            color: #42B4C7;
        }

        .logo-description {
            color: #A8C5D5;
            font-size: 11px;
            padding: 0 13px;
            margin-bottom: 35px;
        }

        .menu-title {
            color: #91AFC2;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            margin: 25px 12px 12px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 14px;
            margin-bottom: 7px;
            text-decoration: none;
            color: #D5E4EC;
            border-radius: 11px;
            font-size: 13px;
            font-weight: 500;
            transition: .25s;
        }

        .menu-icon {
            width: 23px;
            flex-shrink: 0;
            text-align: center;
            font-size: 17px;
        }

        .menu a:hover,
        .menu a.active {
            background: linear-gradient(135deg, #19758C, #2394A5);
            color: white;
            box-shadow: 0 5px 14px rgba(0, 0, 0, .12);
        }

        .logout {
            margin-top: 35px;
            padding-bottom: 15px;
        }

        .logout button {
            width: 100%;
            border: 1px solid rgba(255,255,255,.12);
            padding: 13px;
            border-radius: 11px;
            background: #284B63;
            color: white;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            text-align: left;
            transition: .2s;
        }

        .logout button:hover {
            background: #19758C;
        }

        /* KONTEN UTAMA */
        .main {
            margin-left: 260px;
            padding: 32px;
            min-height: 100vh;
            min-width: 0;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
        }

        .topbar h2 {
            color: #102A43;
            font-size: 25px;
            font-weight: 800;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 11px;
            background: white;
            padding: 10px 17px;
            border-radius: 13px;
            color: #19758C;
            font-size: 13px;
            font-weight: 700;
            border: 1px solid #E5EEF3;
            box-shadow: 0 4px 15px rgba(16,42,67,.04);
            min-width: 0;
        }

        .profile span {
            overflow-wrap: anywhere;
        }

        .profile-icon {
            width: 35px;
            height: 35px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #E3F2F5;
            color: #164E63;
            font-weight: 800;
        }

        /* SAMBUTAN */
        .welcome {
            position: relative;
            overflow: hidden;
            background: linear-gradient(120deg, #102A43, #164E63, #19758C);
            color: white;
            padding: 32px;
            border-radius: 19px;
            margin-bottom: 25px;
            box-shadow: 0 9px 25px rgba(16,42,67,.12);
        }

        .welcome::after {
            content: "";
            position: absolute;
            width: 230px;
            height: 230px;
            border: 35px solid rgba(255,255,255,.06);
            border-radius: 50%;
            right: -65px;
            top: -100px;
            pointer-events: none;
        }

        .welcome-label {
            display: inline-block;
            background: rgba(255,255,255,.13);
            color: #D9F2F6;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 15px;
        }

        .welcome h2 {
            position: relative;
            z-index: 1;
            font-size: 27px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .welcome p {
            position: relative;
            z-index: 1;
            color: #D9EDF4;
            font-size: 13px;
            line-height: 1.8;
            max-width: 620px;
        }

        /* STATISTIK */
        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 17px;
            margin-bottom: 27px;
        }

        .stat-card {
            background: white;
            padding: 22px;
            border: 1px solid #E5EEF3;
            border-radius: 16px;
            box-shadow: 0 5px 20px rgba(16,42,67,.035);
            transition: .25s;
            min-width: 0;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 9px 23px rgba(16,42,67,.08);
        }

        .stat-icon {
            width: 46px;
            height: 46px;
            display: grid;
            place-items: center;
            background: #E8F4F7;
            border-radius: 13px;
            font-size: 22px;
            margin-bottom: 17px;
        }

        .stat-card p {
            color: #8195A5;
            font-size: 12px;
            font-weight: 500;
            margin-bottom: 7px;
        }

        .stat-card h2 {
            color: #164E63;
            font-size: 28px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        /* PANEL DASHBOARD */
        .dashboard-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.35fr) minmax(300px, 1fr);
            gap: 20px;
            align-items: stretch;
        }

        .feature-panel,
        .chart-panel {
            background: white;
            padding: 24px;
            border: 1px solid #E5EEF3;
            border-radius: 17px;
            box-shadow: 0 5px 20px rgba(16,42,67,.035);
            min-width: 0;
        }

        .section-heading {
            margin-bottom: 20px;
        }

        .section-heading h3 {
            color: #102A43;
            font-size: 18px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .section-heading p {
            color: #8195A5;
            font-size: 12px;
            line-height: 1.6;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px;
        }

        .feature-card {
            display: block;
            text-decoration: none;
            background: #F8FBFC;
            border: 1px solid #E5EEF3;
            padding: 18px;
            border-radius: 14px;
            transition: .25s;
            min-width: 0;
        }

        .feature-card:hover {
            transform: translateY(-3px);
            border-color: #19758C;
            background: #F0F8FA;
            box-shadow: 0 7px 17px rgba(25,117,140,.09);
        }

        .feature-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            background: #E3F2F5;
            border-radius: 12px;
            font-size: 21px;
            margin-bottom: 14px;
        }

        .feature-card h3 {
            font-size: 13px;
            font-weight: 700;
            color: #102A43;
            margin-bottom: 7px;
        }

        .feature-card p {
            color: #8195A5;
            font-size: 11px;
            line-height: 1.7;
        }

        .feature-arrow {
            color: #19758C;
            font-size: 11px;
            margin-top: 13px;
            display: block;
            font-weight: 700;
        }

        /* GRAFIK */
        .chart-container {
            position: relative;
            width: 100%;
            height: 300px;
        }

        /* INFORMASI */
        .information {
            margin-top: 22px;
            padding: 24px;
            background: linear-gradient(120deg, #EAF4F7, #F4FAFC);
            border-radius: 16px;
            border: 1px solid #D8EAF0;
        }

        .information h3 {
            color: #102A43;
            font-size: 16px;
            font-weight: 800;
            margin-bottom: 9px;
        }

        .information p {
            color: #647D8E;
            font-size: 12px;
            line-height: 1.9;
        }

        /* TABLET */
        @media (max-width: 1200px) {
            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .dashboard-grid {
                grid-template-columns: minmax(0, 1fr);
            }
        }

        /* MOBILE */
        @media (max-width: 750px) {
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
                background: #102A43;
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

            .menu {
                display: flex;
                flex-direction: column;
                gap: 0;
            }

            .menu-title {
                margin: 20px 12px 10px;
            }

            .menu a {
                width: 100%;
                padding: 13px 14px;
            }

            .logout {
                margin-top: 20px;
            }

            .main {
                margin-left: 0;
                width: 100%;
                padding: 78px 15px 25px;
            }

            .topbar {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
                margin-bottom: 20px;
            }

            .topbar h2 {
                font-size: 22px;
            }

            .welcome {
                padding: 24px 18px;
                border-radius: 15px;
            }

            .welcome h2 {
                font-size: 22px;
            }

            .welcome p {
                font-size: 12px;
            }

            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }

            .stat-card {
                padding: 15px;
            }

            .stat-card h2 {
                font-size: 23px;
            }

            .dashboard-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            .feature-panel,
            .chart-panel {
                padding: 17px;
            }

            .feature-grid {
                grid-template-columns: 1fr;
            }

            .chart-container {
                height: 250px;
            }

            .information {
                padding: 18px;
            }
        }

        @media (max-width: 380px) {
            .stats {
                grid-template-columns: 1fr;
            }

            .welcome h2 {
                font-size: 20px;
            }
        }
    </style>
</head>

<body>

    @php
        $role = auth()->user()->role;
        $isAdmin = $role === 'admin';
        $isManager = $role === 'manager';
        $isStaff = $role === 'staff';
    @endphp

    <!-- TOMBOL MENU MOBILE -->
    <button
        class="mobile-menu-toggle"
        id="mobileMenuToggle"
        type="button"
        aria-label="Buka menu"
        aria-expanded="false">
        ☰
    </button>

    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">

        <div class="logo">Stockify<span>.</span></div>
        <p class="logo-description">Sistem Informasi Persediaan</p>

        <nav class="menu">

            <p class="menu-title">MENU UTAMA</p>

            <a href="{{ route('dashboard') }}" class="active">
                <span class="menu-icon">▦</span>
                Dashboard
            </a>

            <a href="{{ route('products.index') }}">
                <span class="menu-icon">📦</span>
                Data Produk
            </a>

            @if($isAdmin || $isManager)
                <a href="{{ route('suppliers.index') }}">
                    <span class="menu-icon">🏢</span>
                    Data Supplier
                </a>
            @endif

            <a href="{{ route('incomings.index') }}">
                <span class="menu-icon">📥</span>
                Barang Masuk
            </a>

            <a href="{{ route('outgoings.index') }}">
                <span class="menu-icon">📤</span>
                Barang Keluar
            </a>

            <a href="{{ route('stock-opnames.index') }}">
                <span class="menu-icon">📊</span>
                Stock Opname
            </a>

            <p class="menu-title">LAPORAN</p>

            <a href="{{ route('reports.index') }}">
                <span class="menu-icon">📑</span>
                Laporan Persediaan
            </a>

            @if($isAdmin)
                <p class="menu-title">MANAJEMEN</p>

                <a href="{{ route('categories.index') }}">
                    <span class="menu-icon">🗂️</span>
                    Manajemen Kategori
                </a>

                <a href="{{ route('attributes.index') }}">
                    <span class="menu-icon">🏷️</span>
                    Manajemen Atribut
                </a>

                <a href="{{ route('users.index') }}">
                    <span class="menu-icon">👥</span>
                    Manajemen Pengguna
                </a>

                <a href="{{ route('audit-logs.index') }}">
                    <span class="menu-icon">📋</span>
                    Audit Log
                </a>
            @endif

        </nav>

        <form class="logout" action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">↪ Keluar dari Stockify</button>
        </form>

    </aside>

    <!-- KONTEN UTAMA -->
    <main class="main">

        <header class="topbar">

            <h2>Dashboard</h2>

            <div class="profile">
                <div class="profile-icon">
                    {{ strtoupper(substr(Auth::user()->name ?? 'P', 0, 1)) }}
                </div>

                <span>{{ Auth::user()->name ?? 'Pengguna Stockify' }}</span>
            </div>

        </header>

        <!-- SAMBUTAN -->
        <section class="welcome">

            <span class="welcome-label">SISTEM INFORMASI PERSEDIAAN</span>

            <h2>
                Selamat Datang,
                {{ Auth::user()->name ?? 'Pengguna Stockify' }}!
            </h2>

            <p>
                @if($isAdmin)
                    Anda masuk sebagai Admin. Kelola data master, pengguna,
                    persediaan, transaksi, dan laporan Stockify melalui dashboard ini.
                @elseif($isManager)
                    Anda masuk sebagai Manajer Gudang. Pantau produk, supplier,
                    transaksi, stok, dan laporan persediaan gudang.
                @else
                    Anda masuk sebagai Staff Gudang. Catat transaksi barang,
                    lakukan konfirmasi, dan pantau persediaan gudang.
                @endif
            </p>

        </section>

        <!-- RINGKASAN DATA -->
        <section class="stats">

            <div class="stat-card">
                <div class="stat-icon">📦</div>
                <p>Total Produk</p>
                <h2>{{ number_format($totalProducts ?? 0, 0, ',', '.') }}</h2>
            </div>

            <div class="stat-card">
                <div class="stat-icon">🏷️</div>
                <p>Total Stok</p>
                <h2>{{ number_format($totalStock ?? 0, 0, ',', '.') }}</h2>
            </div>

            <div class="stat-card">
                <div class="stat-icon">⚠️</div>
                <p>Stok Hampir Habis</p>
                <h2>{{ number_format($lowStock ?? 0, 0, ',', '.') }}</h2>
            </div>

            <div class="stat-card">
                <div class="stat-icon">🏢</div>
                <p>Total Supplier</p>
                <h2>{{ number_format($totalSuppliers ?? 0, 0, ',', '.') }}</h2>
            </div>

        </section>

        <!-- FITUR DAN GRAFIK -->
        <section class="dashboard-grid">

            <div class="feature-panel">

                <div class="section-heading">
                    <h3>Fitur Stockify</h3>
                    <p>
                        Pilih menu sesuai dengan hak akses akun Anda.
                    </p>
                </div>

                <div class="feature-grid">

                    <!-- PRODUK -->
                    <a href="{{ route('products.index') }}" class="feature-card">
                        <div class="feature-icon">📦</div>
                        <h3>Data Produk</h3>
                        <p>
                            Lihat informasi produk dan pantau jumlah persediaan barang.
                        </p>
                        <span class="feature-arrow">Buka fitur →</span>
                    </a>

                    <!-- BARANG MASUK -->
                    <a href="{{ route('incomings.index') }}" class="feature-card">
                        <div class="feature-icon">📥</div>
                        <h3>Barang Masuk</h3>
                        <p>
                            Catat dan pantau transaksi barang yang masuk ke gudang.
                        </p>
                        <span class="feature-arrow">Buka fitur →</span>
                    </a>

                    <!-- BARANG KELUAR -->
                    <a href="{{ route('outgoings.index') }}" class="feature-card">
                        <div class="feature-icon">📤</div>
                        <h3>Barang Keluar</h3>
                        <p>
                            Catat dan pantau transaksi barang yang keluar dari gudang.
                        </p>
                        <span class="feature-arrow">Buka fitur →</span>
                    </a>

                    <!-- SUPPLIER: ADMIN DAN MANAGER -->
                    @if($isAdmin || $isManager)
                        <a href="{{ route('suppliers.index') }}" class="feature-card">
                            <div class="feature-icon">🏢</div>
                            <h3>Data Supplier</h3>
                            <p>
                                Lihat informasi pemasok barang perusahaan.
                            </p>
                            <span class="feature-arrow">Buka fitur →</span>
                        </a>
                    @endif

                    <!-- STOCK OPNAME -->
                    <a href="{{ route('stock-opnames.index') }}" class="feature-card">
                        <div class="feature-icon">📊</div>
                        <h3>Stock Opname</h3>
                        <p>
                            Bandingkan jumlah stok sistem dengan stok aktual.
                        </p>
                        <span class="feature-arrow">Buka fitur →</span>
                    </a>

                    <!-- LAPORAN -->
                    <a href="{{ route('reports.index') }}" class="feature-card">
                        <div class="feature-icon">📑</div>
                        <h3>Laporan Persediaan</h3>
                        <p>
                            Lihat ringkasan persediaan dan riwayat transaksi barang.
                        </p>
                        <span class="feature-arrow">Buka fitur →</span>
                    </a>

                    <!-- KHUSUS ADMIN -->
                    @if($isAdmin)

                        <a href="{{ route('categories.index') }}" class="feature-card">
                            <div class="feature-icon">🗂️</div>
                            <h3>Manajemen Kategori</h3>
                            <p>
                                Kelola kelompok atau jenis kategori barang.
                            </p>
                            <span class="feature-arrow">Buka fitur →</span>
                        </a>

                        <a href="{{ route('attributes.index') }}" class="feature-card">
                            <div class="feature-icon">🏷️</div>
                            <h3>Manajemen Atribut</h3>
                            <p>
                                Kelola spesifikasi seperti ukuran, warna, dan berat produk.
                            </p>
                            <span class="feature-arrow">Buka fitur →</span>
                        </a>

                        <a href="{{ route('users.index') }}" class="feature-card">
                            <div class="feature-icon">👥</div>
                            <h3>Manajemen Pengguna</h3>
                            <p>
                                Kelola akun pengguna dan hak akses sistem.
                            </p>
                            <span class="feature-arrow">Buka fitur →</span>
                        </a>

                        <a href="{{ route('audit-logs.index') }}" class="feature-card">
                            <div class="feature-icon">📋</div>
                            <h3>Audit Log</h3>
                            <p>
                                Pantau riwayat aktivitas dan perubahan data sistem.
                            </p>
                            <span class="feature-arrow">Buka fitur →</span>
                        </a>

                    @endif

                </div>

            </div>

            <!-- DIAGRAM TRANSAKSI -->
            <div class="chart-panel">

                <div class="section-heading">
                    <h3>Diagram Persediaan</h3>
                    <p>
                        Perbandingan jumlah barang masuk dan barang keluar
                        berdasarkan transaksi yang telah dikonfirmasi tahun ini.
                    </p>
                </div>

                <div class="chart-container">
                    <canvas id="stockChart"></canvas>
                </div>

            </div>

        </section>

        <!-- INFORMASI STOCKIFY -->
        <section class="information">

            <h3>Tentang Stockify</h3>

            <p>
                Stockify merupakan aplikasi manajemen inventaris yang membantu
                pengelolaan data produk, kategori, atribut, supplier, barang masuk,
                barang keluar, dan pemeriksaan stok. Sistem ini dirancang agar
                pencatatan persediaan menjadi lebih terstruktur, efisien,
                dan mudah dipantau.
            </p>

        </section>

    </main>

    <!-- GRAFIK -->
    <script>
        const chartElement = document.getElementById('stockChart');

        const months = @json($months ?? []);
        const incomingData = @json($incomingData ?? []);
        const outgoingData = @json($outgoingData ?? []);

        if (chartElement && typeof Chart !== 'undefined') {
            new Chart(chartElement, {
                type: 'bar',

                data: {
                    labels: months,
                    datasets: [
                        {
                            label: 'Barang Masuk',
                            data: incomingData,
                            backgroundColor: '#19758C',
                            borderRadius: 7,
                            barPercentage: 0.65
                        },
                        {
                            label: 'Barang Keluar',
                            data: outgoingData,
                            backgroundColor: '#A8C9D4',
                            borderRadius: 7,
                            barPercentage: 0.65
                        }
                    ]
                },

                options: {
                    responsive: true,
                    maintainAspectRatio: false,

                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                padding: 18,
                                font: {
                                    family: 'Inter',
                                    size: 11
                                }
                            }
                        }
                    },

                    scales: {
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                font: {
                                    family: 'Inter',
                                    size: 10
                                }
                            }
                        },

                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0,
                                font: {
                                    family: 'Inter',
                                    size: 10
                                }
                            }
                        }
                    }
                }
            });
        }
    </script>

    <!-- NAVIGASI MOBILE -->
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

        document.querySelectorAll('.sidebar .menu a').forEach(link => {
            link.addEventListener('click', closeMenu);
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 750) {
                closeMenu();
            }
        });
    </script>

</body>
</html>
