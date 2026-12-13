<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Akun - BrewPoint</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">

    <style>
        :root {
            --espresso: #231712;
            --coffee: #533526;
            --coffee-dark: #382319;
            --caramel: #b67b4f;
            --cream: #f6f0e8;
            --ivory: #fffcf8;
            --text: #2a1d17;
            --muted: #7c6b60;
            --border: #e6d9cb;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            padding: 28px 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            background:
                radial-gradient(circle at 10% 15%, rgba(182, 123, 79, 0.22), transparent 36%),
                radial-gradient(circle at 90% 85%, rgba(83, 53, 38, 0.16), transparent 38%),
                linear-gradient(145deg, #f8f3ec 0%, #ede2d4 100%);
            color: var(--text);
            font-family: 'DM Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        .container {
            width: 100%;
            max-width: 1020px;
            min-height: 600px;
            display: grid;
            grid-template-columns: 0.92fr 1.08fr;
            overflow: hidden;
            border: 1px solid rgba(182, 123, 79, 0.22);
            border-radius: 26px;
            background: var(--ivory);
            box-shadow:
                0 28px 70px rgba(35, 23, 18, 0.16),
                0 4px 14px rgba(35, 23, 18, 0.05);
        }

        .brand-panel {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 38px 36px;
            color: #ffffff;
            background:
                linear-gradient(180deg, rgba(28, 17, 12, 0.40) 0%, rgba(28, 17, 12, 0.93) 100%),
                url('https://images.unsplash.com/photo-1442512595331-e89e73853f31?auto=format&fit=crop&w=1200&q=85')
                center / cover;
        }

        .brand-top {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-mark {
            display: grid;
            place-items: center;
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: linear-gradient(135deg, #e7c7a5 0%, #c89162 100%);
            color: var(--espresso);
            font-size: 20px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.28);
        }

        .brand-top-text {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: #ead3bc;
        }

        .brand-name {
            margin: 0;
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 44px;
            font-weight: 700;
            line-height: 1.1;
            letter-spacing: -0.4px;
        }

        .brand-line {
            width: 54px;
            height: 4px;
            margin: 15px 0;
            border-radius: 999px;
            background: linear-gradient(90deg, #e2b98e, #b67b4f);
        }

        .brand-panel p {
            max-width: 340px;
            margin: 0 0 24px;
            color: #efe1d3;
            font-size: 13.5px;
            line-height: 1.8;
        }

        .brand-highlights {
            display: grid;
            gap: 10px;
            padding-top: 18px;
            border-top: 1px solid rgba(255, 255, 255, 0.16);
        }

        .brand-highlight {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #ead8c7;
            font-size: 12px;
            font-weight: 500;
        }

        .brand-highlight-dot {
            width: 7px;
            height: 7px;
            flex-shrink: 0;
            border-radius: 50%;
            background: #deb184;
        }

        .right-panel {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 38px 42px;
            background: #ffffff;
        }

        .welcome-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            width: fit-content;
            padding: 6px 13px;
            margin-bottom: 14px;
            border-radius: 999px;
            background: #f4e8db;
            color: var(--coffee);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.7px;
        }

        .welcome-badge::before {
            content: "";
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--caramel);
        }

        .welcome {
            margin: 0 0 8px;
            color: var(--espresso);
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 31px;
            font-weight: 700;
            line-height: 1.2;
        }

        .description {
            margin: 0 0 26px;
            color: var(--muted);
            font-size: 13.5px;
            line-height: 1.65;
        }

        .role-list {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .role-card {
            position: relative;
            min-height: 132px;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            justify-content: space-between;
            padding: 18px;
            border: 1px solid #e7d9cb;
            border-radius: 16px;
            background: #fffdfb;
            color: var(--espresso);
            text-decoration: none;
            box-shadow: 0 4px 14px rgba(35, 23, 18, 0.04);
            transition: transform 0.22s ease, border-color 0.22s ease, background 0.22s ease, box-shadow 0.22s ease, color 0.22s ease;
        }

        .role-card:hover {
            transform: translateY(-4px);
            border-color: var(--coffee);
            background: linear-gradient(135deg, #5d3b2b 0%, #382319 100%);
            color: #ffffff;
            box-shadow: 0 14px 28px rgba(56, 35, 25, 0.20);
        }

        .role-card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
        }

        .role-icon {
            display: grid;
            place-items: center;
            width: 42px;
            height: 42px;
            border-radius: 11px;
            background: #f4e6d7;
            color: var(--coffee);
            font-size: 20px;
            transition: background 0.22s ease, color 0.22s ease;
        }

        .role-card:hover .role-icon {
            background: rgba(255, 255, 255, 0.16);
            color: #f4dcc2;
        }

        .role-arrow {
            color: #9e8777;
            font-size: 16px;
            font-weight: 700;
            transition: transform 0.22s ease, color 0.22s ease;
        }

        .role-card:hover .role-arrow {
            color: #f4dcc2;
            transform: translate(2px, -2px);
        }

        .role-card strong {
            display: block;
            margin-top: 12px;
            font-size: 15px;
            font-weight: 700;
        }

        .role-card small {
            display: block;
            margin-top: 2px;
            color: var(--muted);
            font-size: 11.5px;
        }

        .role-card:hover small {
            color: #ead8c7;
        }

        .register-box {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-top: 24px;
            padding: 16px 18px;
            border: 1px solid #e7d9cb;
            border-radius: 14px;
            background: #faf4ec;
        }

        .register-box-copy strong {
            display: block;
            color: var(--espresso);
            font-size: 13px;
            font-weight: 700;
        }

        .register-box-copy p {
            margin: 2px 0 0;
            color: var(--muted);
            font-size: 11.5px;
        }

        .register-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            flex-shrink: 0;
            padding: 10px 15px;
            border-radius: 10px;
            background: linear-gradient(135deg, #5d3b2b 0%, #3a2319 100%);
            color: #ffffff;
            font-size: 12.5px;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 6px 16px rgba(58, 35, 25, 0.18);
            transition: transform 0.2s ease, filter 0.2s ease;
        }

        .register-btn:hover {
            filter: brightness(1.07);
            transform: translateY(-1px);
            color: #ffffff;
        }

        .footer {
            margin-top: 22px;
            padding-top: 16px;
            border-top: 1px solid #f0e6dc;
            color: #a49386;
            text-align: center;
            font-size: 11px;
            letter-spacing: 0.3px;
        }

        @media (max-width: 860px) {
            body {
                padding: 18px 14px;
            }

            .container {
                max-width: 520px;
                grid-template-columns: 1fr;
            }

            .brand-panel {
                min-height: 220px;
                padding: 26px 24px;
                gap: 20px;
            }

            .brand-name {
                font-size: 34px;
            }

            .brand-highlights {
                display: none;
            }

            .right-panel {
                padding: 28px 24px;
            }
        }

        @media (max-width: 500px) {
            .role-list {
                grid-template-columns: 1fr;
            }

            .role-card {
                min-height: 98px;
            }

            .register-box {
                flex-direction: column;
                align-items: stretch;
                text-align: center;
            }
        }
    </style>
</head>

<body>

<main class="container">

    <section class="brand-panel">
        <div class="brand-top">
            <div class="brand-mark" aria-hidden="true">☕</div>
            <div class="brand-top-text">Coffee &amp; Stories</div>
        </div>

        <div>
            <h1 class="brand-name">BrewPoint</h1>
            <div class="brand-line"></div>

            <p>
                Temukan kopi favoritmu dan nikmati setiap momen.
                Selamat datang di BrewPoint, tempat setiap
                cangkir memiliki cerita.
            </p>

            <div class="brand-highlights">
                <div class="brand-highlight">
                    <span class="brand-highlight-dot" aria-hidden="true"></span>
                    <span>Akses terpisah untuk Pemilik, Admin, Kasir &amp; Pelanggan</span>
                </div>
                <div class="brand-highlight">
                    <span class="brand-highlight-dot" aria-hidden="true"></span>
                    <span>Pemesanan menu &amp; meja terintegrasi langsung</span>
                </div>
                <div class="brand-highlight">
                    <span class="brand-highlight-dot" aria-hidden="true"></span>
                    <span>Pantau transaksi dan laporan secara real-time</span>
                </div>
            </div>
        </div>
    </section>

    <section class="right-panel">

        <div class="welcome-badge">Portal Akses BrewPoint</div>

        <h2 class="welcome">Selamat Datang!</h2>

        <p class="description">
            Silakan pilih jenis akun untuk masuk ke sistem BrewPoint.
        </p>

        <div class="role-list">

            <a href="{{ route('login.role', 'pemilik') }}" class="role-card">
                <div class="role-card-top">
                    <span class="role-icon" aria-hidden="true">♛</span>
                    <span class="role-arrow" aria-hidden="true">↗</span>
                </div>
                <div>
                    <strong>Pemilik</strong>
                    <small>Dashboard &amp; laporan pemilik</small>
                </div>
            </a>

            <a href="{{ route('login.role', 'admin') }}" class="role-card">
                <div class="role-card-top">
                    <span class="role-icon" aria-hidden="true">⚙</span>
                    <span class="role-arrow" aria-hidden="true">↗</span>
                </div>
                <div>
                    <strong>Admin</strong>
                    <small>Kelola produk, pelanggan &amp; sistem</small>
                </div>
            </a>

            <a href="{{ route('login.role', 'kasir') }}" class="role-card">
                <div class="role-card-top">
                    <span class="role-icon" aria-hidden="true">▤</span>
                    <span class="role-arrow" aria-hidden="true">↗</span>
                </div>
                <div>
                    <strong>Kasir</strong>
                    <small>Konfirmasi &amp; selesaikan pesanan</small>
                </div>
            </a>

            <a href="{{ route('login.role', 'pelanggan') }}" class="role-card">
                <div class="role-card-top">
                    <span class="role-icon" aria-hidden="true">♙</span>
                    <span class="role-arrow" aria-hidden="true">↗</span>
                </div>
                <div>
                    <strong>Pelanggan</strong>
                    <small>Pesan kopi &amp; menu favorit</small>
                </div>
            </a>

        </div>

        <div class="register-box">
            <div class="register-box-copy">
                <strong>Belum punya akun pelanggan?</strong>
                <p>Daftar gratis untuk mulai memesan di BrewPoint.</p>
            </div>

            <a href="{{ route('login.role', ['role' => 'pelanggan', 'mode' => 'register']) }}" class="register-btn">
                Daftar Pelanggan →
            </a>
        </div>

        <div class="footer">
            BrewPoint — Sistem Pemesanan Kopi
        </div>

    </section>

</main>

</body>
</html>
