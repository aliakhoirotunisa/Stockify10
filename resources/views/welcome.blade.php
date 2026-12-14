
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Stockify | Sistem Informasi Manajemen Persediaan</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --navy: #102A43;
            --navy-dark: #091D32;
            --sea: #19758C;
            --sea-light: #238DA5;
            --cyan: #79D8EA;
            --background: #F4F8FC;
            --text: #334155;
            --muted: #64748B;
            --white: #FFFFFF;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: var(--background);
            color: var(--text);
            line-height: 1.6;
        }

        a {
            text-decoration: none;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: auto;
        }

        /* NAVBAR */

        .navbar {
            position: sticky;
            top: 0;
            z-index: 100;
            background: var(--navy);
            color: white;
            padding: 16px 0;
            box-shadow: 0 5px 25px rgba(9, 29, 50, 0.16);
        }

        .nav-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: white;
        }

        .brand-logo {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--sea), #28A0B8);
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 25px;
            font-weight: bold;
        }

        .brand-name {
            font-size: 24px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .brand-description {
            font-size: 11px;
            color: #C5DFEA;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 32px;
        }

        .nav-links a {
            color: white;
            font-size: 14px;
            transition: 0.3s;
        }

        .nav-links a:hover {
            color: var(--cyan);
        }

        .nav-links .nav-login {
            background: var(--sea);
            padding: 11px 26px;
            border-radius: 9px;
            font-weight: bold;
        }

        .nav-links .nav-login:hover {
            background: var(--sea-light);
            color: white;
            transform: translateY(-2px);
        }

        /* HERO */

        .hero {
            position: relative;
            overflow: hidden;
            background: linear-gradient(120deg, var(--navy-dark), #164E63, var(--sea));
            color: white;
            padding: 100px 0;
        }

        .hero::before {
            content: "";
            position: absolute;
            width: 420px;
            height: 420px;
            border-radius: 50%;
            background: rgba(121, 216, 234, 0.10);
            top: -200px;
            right: -100px;
            filter: blur(3px);
        }

        .hero-content {
            position: relative;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 65px;
            align-items: center;
        }

        .hero-label {
            display: inline-block;
            padding: 9px 18px;
            border: 1px solid rgba(255,255,255,0.35);
            background: rgba(255,255,255,0.09);
            border-radius: 30px;
            font-size: 13px;
            margin-bottom: 25px;
        }

        .hero h1 {
            font-size: 49px;
            line-height: 1.2;
            margin-bottom: 22px;
            color: white;
        }

        .hero h1 span {
            display: block;
            color: var(--cyan);
        }

        .hero-description {
            color: #D6EAF2;
            font-size: 16px;
            line-height: 1.9;
            margin-bottom: 30px;
            max-width: 540px;
        }

        .hero-buttons {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .button-primary,
        .button-secondary {
            display: inline-block;
            padding: 14px 26px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: bold;
            transition: 0.3s;
        }

        .button-primary {
            background: white;
            color: var(--navy);
        }

        .button-primary:hover {
            background: #DCEEF4;
            transform: translateY(-3px);
        }

        .button-secondary {
            border: 1px solid rgba(255,255,255,0.6);
            color: white;
        }

        .button-secondary:hover {
            background: rgba(255,255,255,0.12);
            transform: translateY(-3px);
        }

        /* DASHBOARD PREVIEW */

        .dashboard-preview {
            background: rgba(255,255,255,0.11);
            border: 1px solid rgba(255,255,255,0.23);
            border-radius: 25px;
            padding: 26px;
            box-shadow: 0 25px 60px rgba(0,0,0,0.17);
            backdrop-filter: blur(12px);
        }

        .preview-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 23px;
        }

        .preview-header p {
            color: #C7E4EE;
            font-size: 13px;
        }

        .preview-header h3 {
            font-size: 22px;
            color: white;
        }

        .preview-icon {
            width: 48px;
            height: 48px;
            background: rgba(255,255,255,0.15);
            border-radius: 13px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 24px;
        }

        .preview-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
        }

        .preview-card {
            background: white;
            color: var(--navy);
            padding: 21px;
            border-radius: 15px;
            transition: 0.3s;
        }

        .preview-card:hover {
            transform: translateY(-4px);
        }

        .preview-card p {
            color: var(--muted);
            font-size: 12px;
        }

        .preview-card h4 {
            font-size: 21px;
            margin: 8px 0 3px;
        }

        .preview-card small {
            color: #94A3B8;
            font-size: 11px;
        }

        .preview-note {
            background: rgba(255,255,255,0.13);
            padding: 15px;
            margin-top: 16px;
            border-radius: 11px;
            color: #E5F5FA;
            font-size: 13px;
        }

        /* FITUR */

        .features {
            position: relative;
            overflow: hidden;
            padding: 100px 0;
            background: linear-gradient(180deg, #F3F8FC, #FFFFFF);
        }

        .features::before {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(35, 141, 165, 0.07);
            top: 20px;
            left: -160px;
            filter: blur(30px);
        }

        .features::after {
            content: "";
            position: absolute;
            width: 350px;
            height: 350px;
            border-radius: 50%;
            background: rgba(16, 42, 67, 0.05);
            bottom: 0;
            right: -180px;
            filter: blur(35px);
        }

        .features .container {
            position: relative;
            z-index: 1;
        }

        .section-heading {
            text-align: center;
            max-width: 750px;
            margin: 0 auto 60px;
        }

        .section-label {
            display: inline-block;
            color: var(--sea);
            background: #E4F3F7;
            padding: 8px 19px;
            border-radius: 30px;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 12px;
            font-weight: bold;
        }

        .section-heading h2 {
            color: var(--navy);
            font-size: 39px;
            line-height: 1.3;
            margin: 20px 0 15px;
        }

        .section-heading h2 span {
            color: var(--sea);
        }

        .section-heading p {
            color: var(--muted);
            max-width: 650px;
            margin: auto;
            font-size: 15px;
        }

        .heading-line {
            width: 75px;
            height: 5px;
            border-radius: 10px;
            background: linear-gradient(90deg, var(--navy), var(--sea));
            margin: 25px auto 0;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .feature-card {
            position: relative;
            overflow: hidden;
            background: white;
            padding: 31px;
            border-radius: 22px;
            border: 1px solid #E1EAF0;
            box-shadow: 0 7px 25px rgba(16,42,67,0.045);
            transition: 0.35s ease;
        }

        .feature-card::before {
            content: "";
            position: absolute;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--navy), var(--sea), #79D8EA);
            top: 0;
            left: 0;
            transform: scaleX(0);
            transform-origin: left;
            transition: 0.35s ease;
        }

        .feature-card:hover {
            transform: translateY(-9px);
            box-shadow: 0 20px 40px rgba(16,42,67,0.12);
            border-color: #B9DCE7;
        }

        .feature-card:hover::before {
            transform: scaleX(1);
        }

        .feature-icon {
            width: 66px;
            height: 66px;
            border-radius: 19px;
            background: linear-gradient(135deg, var(--navy), var(--sea));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 29px;
            margin-bottom: 23px;
            box-shadow: 0 9px 20px rgba(25,117,140,0.20);
            transition: 0.3s;
        }

        .feature-card:hover .feature-icon {
            transform: scale(1.08) rotate(-4deg);
        }

        .feature-number {
            color: var(--sea);
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 2px;
            margin-bottom: 7px;
        }

        .feature-card h3 {
            color: var(--navy);
            font-size: 20px;
            margin-bottom: 11px;
        }

        .feature-card p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.9;
        }

        .feature-line {
            width: 38px;
            height: 4px;
            border-radius: 10px;
            background: var(--sea);
            margin-top: 22px;
            transition: 0.3s;
        }

        .feature-card:hover .feature-line {
            width: 75px;
        }

        /* CTA FITUR */

        .feature-cta {
            margin-top: 65px;
            padding: 42px 25px;
            border-radius: 25px;
            text-align: center;
            color: white;
            background: linear-gradient(115deg, var(--navy-dark), #164E63, var(--sea));
            box-shadow: 0 18px 40px rgba(16,42,67,0.16);
        }

        .feature-cta h3 {
            font-size: 29px;
            margin-bottom: 10px;
        }

        .feature-cta p {
            color: #D6EAF2;
            font-size: 14px;
        }

        .feature-cta a {
            display: inline-block;
            margin-top: 23px;
            padding: 13px 27px;
            border-radius: 10px;
            background: white;
            color: var(--navy);
            font-weight: bold;
            font-size: 14px;
            transition: 0.3s;
        }

        .feature-cta a:hover {
            background: #DCEEF4;
            transform: translateY(-3px);
        }

        /* TENTANG */

        .about {
            position: relative;
            overflow: hidden;
            background: #E7F1F5;
            padding: 90px 0;
            text-align: center;
        }

        .about-content {
            max-width: 850px;
            margin: auto;
        }

        .about h2 {
            color: var(--navy);
            font-size: 36px;
            margin: 20px 0;
        }

        .about-description {
            color: #52677B;
            font-size: 16px;
            line-height: 2;
        }

        .about-button {
            display: inline-block;
            margin-top: 30px;
            background: var(--navy);
            color: white;
            padding: 14px 29px;
            border-radius: 10px;
            font-weight: bold;
            transition: 0.3s;
        }

        .about-button:hover {
            background: var(--sea);
            transform: translateY(-3px);
        }

        /* FOOTER */

        .footer {
            background: var(--navy-dark);
            color: white;
            padding: 43px 0 20px;
            text-align: center;
        }

        .footer-logo {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: var(--sea);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 13px;
            font-size: 24px;
            font-weight: bold;
        }

        .footer h2 {
            font-size: 25px;
        }

        .footer p {
            color: #BBD4E1;
            font-size: 13px;
            margin-top: 7px;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.15);
            margin-top: 27px;
            padding-top: 19px;
        }

        /* RESPONSIVE */

        @media (max-width: 900px) {
            .hero-content {
                grid-template-columns: 1fr;
                gap: 45px;
            }

            .feature-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .hero h1 {
                font-size: 42px;
            }
        }

        @media (max-width: 600px) {
            .container {
                width: 92%;
            }

            .nav-links {
                gap: 12px;
            }

            .nav-links a:not(.nav-login) {
                display: none;
            }

            .hero {
                padding: 65px 0;
            }

            .hero h1 {
                font-size: 35px;
            }

            .hero-description {
                font-size: 14px;
            }

            .dashboard-preview {
                padding: 18px;
            }

            .preview-grid {
                gap: 9px;
            }

            .preview-card {
                padding: 14px;
            }

            .preview-card h4 {
                font-size: 17px;
            }

            .feature-grid {
                grid-template-columns: 1fr;
            }

            .features {
                padding: 70px 0;
            }

            .section-heading h2,
            .about h2 {
                font-size: 28px;
            }

            .feature-card {
                padding: 25px;
            }

            .feature-cta h3 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <header class="navbar">
        <div class="container nav-content">

            <a href="/" class="brand">
                <div class="brand-logo">S</div>

                <div>
                    <div class="brand-name">Stockify</div>
                    <div class="brand-description">
                        Inventory Management System
                    </div>
                </div>
            </a>

            <nav class="nav-links">
                <a href="/">Beranda</a>
                <a href="#fitur">Fitur</a>
                <a href="#tentang">Tentang</a>
                <a href="/login" class="nav-login">Login</a>
            </nav>

        </div>
    </header>

    <!-- HERO -->
    <section class="hero">
        <div class="container hero-content">

            <div>
                <div class="hero-label">
                    Sistem Informasi Manajemen Persediaan Barang
                </div>

                <h1>
                    Kelola Persediaan Barang
                    <span>Lebih Mudah</span>
                </h1>

                <p class="hero-description">
                    Stockify membantu mengelola data produk, barang masuk,
                    barang keluar, dan laporan persediaan dalam satu sistem
                    yang terintegrasi sehingga pengelolaan stok menjadi
                    lebih teratur dan efisien.
                </p>

                <div class="hero-buttons">
                    <a href="/login" class="button-primary">
                        Mulai Sekarang →
                    </a>

                    <a href="#fitur" class="button-secondary">
                        Pelajari Fitur
                    </a>
                </div>
            </div>

            <!-- PREVIEW DASHBOARD -->
            <div class="dashboard-preview">

                <div class="preview-header">
                    <div>
                        <p>Dashboard Preview</p>
                        <h3>Stockify Overview</h3>
                    </div>

                    <div class="preview-icon">📦</div>
                </div>

                <div class="preview-grid">

                    <div class="preview-card">
                        <p>Total Produk</p>
                        <h4>Produk</h4>
                        <small>Data informasi produk</small>
                    </div>

                    <div class="preview-card">
                        <p>Stok Barang</p>
                        <h4>Persediaan</h4>
                        <small>Informasi jumlah stok</small>
                    </div>

                    <div class="preview-card">
                        <p>Barang Masuk</p>
                        <h4>Masuk</h4>
                        <small>Pencatatan barang masuk</small>
                    </div>

                    <div class="preview-card">
                        <p>Barang Keluar</p>
                        <h4>Keluar</h4>
                        <small>Pencatatan barang keluar</small>
                    </div>

                </div>

                <div class="preview-note">
                    Satu sistem untuk membantu pengelolaan persediaan
                    menjadi lebih teratur.
                </div>

            </div>

        </div>
    </section>

    <!-- FITUR -->
    <section class="features" id="fitur">

        <div class="container">

            <div class="section-heading">

                <span class="section-label">Fitur Utama</span>

                <h2>
                    Semua Kebutuhan Persediaan
                    <span>Dalam Satu Sistem</span>
                </h2>

                <p>
                    Kelola aktivitas persediaan barang dengan lebih mudah,
                    terstruktur, dan efisien melalui satu platform Stockify.
                </p>

                <div class="heading-line"></div>

            </div>

            <div class="feature-grid">

                <!-- DATA PRODUK -->
                <div class="feature-card">
                    <div class="feature-icon">📦</div>
                    <div class="feature-number">01 / PRODUK</div>
                    <h3>Data Produk</h3>
                    <p>
                        Kelola informasi produk, kategori, harga,
                        dan jumlah stok barang secara terstruktur.
                    </p>
                    <div class="feature-line"></div>
                </div>

                <!-- BARANG MASUK -->
                <div class="feature-card">
                    <div class="feature-icon">📥</div>
                    <div class="feature-number">02 / TRANSAKSI</div>
                    <h3>Barang Masuk</h3>
                    <p>
                        Catat setiap transaksi barang masuk agar
                        penambahan persediaan dapat dipantau.
                    </p>
                    <div class="feature-line"></div>
                </div>

                <!-- BARANG KELUAR -->
                <div class="feature-card">
                    <div class="feature-icon">📤</div>
                    <div class="feature-number">03 / TRANSAKSI</div>
                    <h3>Barang Keluar</h3>
                    <p>
                        Catat pengeluaran barang dan pantau perubahan
                        jumlah stok dengan lebih mudah.
                    </p>
                    <div class="feature-line"></div>
                </div>

                <!-- SUPPLIER -->
                <div class="feature-card">
                    <div class="feature-icon">🏭</div>
                    <div class="feature-number">04 / PEMASOK</div>
                    <h3>Data Supplier</h3>
                    <p>
                        Simpan informasi pemasok untuk mendukung
                        pencatatan dan pengelolaan barang.
                    </p>
                    <div class="feature-line"></div>
                </div>

                <!-- LAPORAN -->
                <div class="feature-card">
                    <div class="feature-icon">📊</div>
                    <div class="feature-number">05 / INFORMASI</div>
                    <h3>Laporan Persediaan</h3>
                    <p>
                        Tampilkan informasi persediaan untuk membantu
                        pemantauan dan evaluasi stok.
                    </p>
                    <div class="feature-line"></div>
                </div>

                <!-- PENGGUNA -->
                <div class="feature-card">
                    <div class="feature-icon">👥</div>
                    <div class="feature-number">06 / AKSES</div>
                    <h3>Manajemen Pengguna</h3>
                    <p>
                        Atur pengguna sistem berdasarkan peran
                        dan hak akses masing-masing.
                    </p>
                    <div class="feature-line"></div>
                </div>

            </div>

            <!-- AJAKAN MENGGUNAKAN STOCKIFY -->
            <div class="feature-cta">

                <h3>Kelola Persediaan Lebih Teratur</h3>

                <p>
                    Mulai gunakan Stockify untuk membantu pengelolaan
                    persediaan barang.
                </p>

                <a href="/login">
                    Mulai Sekarang →
                </a>

            </div>

        </div>
    </section>

    <!-- TENTANG -->
    <section class="about" id="tentang">

        <div class="container about-content">

            <span class="section-label">Tentang Stockify</span>

            <h2>
                Pengelolaan Stok Lebih Terorganisir
            </h2>

            <p class="about-description">
                Stockify merupakan Sistem Informasi Manajemen Persediaan
                Barang yang dirancang untuk membantu proses pencatatan,
                pemantauan, dan pengelolaan stok barang secara terstruktur.
                Dengan Stockify, informasi persediaan dapat dikelola
                melalui satu platform.
            </p>

            <a href="/login" class="about-button">
                Masuk ke Stockify →
            </a>

        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer">

        <div class="container">

            <div class="footer-logo">S</div>

            <h2>Stockify</h2>

            <p>
                Sistem Informasi Manajemen Persediaan Barang
            </p>

            <div class="footer-bottom">
                <p>
                    © {{ date('Y') }} Stockify. All Rights Reserved.
                </p>
            </div>

        </div>

    </footer>

</body>
</html>
