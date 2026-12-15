
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Stockify</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
            background: linear-gradient(135deg, #0B1F33, #164E63, #19758C);
        }

        .login-container {
            width: 100%;
            max-width: 950px;
            min-height: 550px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: white;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.25);
        }

        .login-info {
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: white;
            background: linear-gradient(145deg, #102A43, #164E63, #19758C);
        }

        .logo {
            width: 58px;
            height: 58px;
            border-radius: 15px;
            background: #19758C;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            font-weight: bold;
            margin-bottom: 25px;
        }

        .login-info h1 {
            font-size: 36px;
            margin-bottom: 15px;
        }

        .login-info p {
            color: #D6EAF2;
            line-height: 1.8;
            font-size: 14px;
        }

        .login-form {
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-form h2 {
            color: #102A43;
            font-size: 29px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #64748B;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            color: #102A43;
            font-weight: bold;
            font-size: 13px;
            margin-bottom: 9px;
        }

        .form-group input {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid #D5E1E8;
            border-radius: 9px;
            outline: none;
            font-size: 14px;
            transition: 0.3s;
        }

        .form-group input:focus {
            border-color: #19758C;
            box-shadow: 0 0 0 3px rgba(25, 117, 140, 0.12);
        }

        .login-button {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 9px;
            background: #102A43;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 5px;
        }

        .login-button:hover {
            background: #19758C;
        }

        .google-divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 22px 0;
            color: #94A3B8;
            font-size: 11px;
            font-weight: bold;
        }

        .google-divider::before,
        .google-divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: #E2E8F0;
        }

        .google-button {
            width: 100%;
            min-height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            border: 1px solid #D5E1E8;
            border-radius: 9px;
            background: white;
            color: #334155;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            transition: 0.3s;
        }

        .google-button:hover {
            background: #F8FAFC;
            border-color: #19758C;
        }

        .error-message {
            background: #FEE2E2;
            color: #B91C1C;
            border-radius: 8px;
            padding: 12px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .back-link {
            text-align: center;
            margin-top: 25px;
            font-size: 13px;
        }

        .back-link a {
            color: #19758C;
            text-decoration: none;
            font-weight: bold;
        }

        @media (max-width: 700px) {
            .login-container {
                grid-template-columns: 1fr;
            }

            .login-info {
                padding: 35px;
            }

            .login-info h1 {
                font-size: 29px;
            }

            .login-form {
                padding: 35px;
            }
        }
    </style>
</head>

<body>

    <div class="login-container">

        <div class="login-info">
            <div class="logo">S</div>

            <h1>Stockify</h1>

            <p>
                Sistem Informasi Manajemen Persediaan Barang.
                Kelola data produk, barang masuk, barang keluar,
                dan laporan persediaan dengan lebih mudah dan teratur.
            </p>
        </div>

        <div class="login-form">

            <h2>Selamat Datang!</h2>

            <p class="subtitle">
                Silakan masuk menggunakan akun Stockify Anda.
            </p>

            @if ($errors->any())
                <div class="error-message">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <!-- Login menggunakan email dan password -->
            <form action="/login" method="POST">
                @csrf

                <div class="form-group">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email"
                        required
                    >
                </div>

                <<div class="form-group">
    <label for="password">Password</label>
    <input
        type="password"
        id="password"
        name="password"
        placeholder="Masukkan password"
        required
    >

    <div style="text-align: right; margin-top: 9px;">
        <a
            href="{{ route('password.request') }}"
            style="color: #19758C; text-decoration: none; font-size: 12px; font-weight: bold;"
        >
            Lupa Password?
        </a>
    </div>
</div>

                <button type="submit" class="login-button">
                    Masuk ke Stockify
                </button>
            </form>

            <!-- Pemisah metode login -->
            <div class="google-divider">
                <span>ATAU</span>
            </div>

            <!-- Login menggunakan Google -->
            <a href="{{ route('google.redirect') }}" class="google-button">

                <svg
                    viewBox="0 0 48 48"
                    width="20"
                    height="20"
                    aria-hidden="true"
                >
                    <path
                        fill="#EA4335"
                        d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"
                    />
                    <path
                        fill="#4285F4"
                        d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.76 7.18l7.73 6C44.42 37.96 46.98 31.8 46.98 24.55z"
                    />
                    <path
                        fill="#FBBC05"
                        d="M10.53 28.59A14.4 14.4 0 0 1 9.75 24c0-1.59.27-3.13.76-4.59l-7.98-6.19A23.9 23.9 0 0 0 0 24c0 3.87.93 7.52 2.56 10.78l7.97-6.19z"
                    />
                    <path
                        fill="#34A853"
                        d="M24 48c6.48 0 11.93-2.13 15.91-5.8l-7.73-6c-2.14 1.44-4.89 2.3-8.18 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.97 6.19C6.51 42.62 14.62 48 24 48z"
                    />
                </svg>

                <span>Masuk dengan Google</span>

            </a>

            <div class="back-link">
                <a href="/">← Kembali ke Beranda</a>
            </div>

        </div>

    </div>

</body>
</html>
