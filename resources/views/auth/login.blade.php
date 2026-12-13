<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $mode === 'register' ? 'Daftar Pelanggan' : 'Login' }} - BrewPoint</title>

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
            position: relative;
            margin: 0;
            min-height: 100vh;
            padding: 28px 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            background:
                radial-gradient(circle at 10% 15%, rgba(182, 123, 79, 0.22), transparent 36%),
                radial-gradient(circle at 90% 85%, rgba(83, 53, 38, 0.16), transparent 38%),
                linear-gradient(145deg, #f8f3ec 0%, #ede2d4 100%);
            color: var(--text);
            font-family: 'DM Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        .auth-container {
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
                linear-gradient(180deg, rgba(28, 17, 12, 0.42) 0%, rgba(28, 17, 12, 0.93) 100%),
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

        .brand-bottom {
            position: relative;
            z-index: 1;
        }

        .brand-name {
            margin: 0;
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 42px;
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

        .form-panel {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 38px 42px;
            background: #ffffff;
        }

        .form-header-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 22px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 6px 11px;
            border: 1px solid var(--border);
            border-radius: 999px;
            background: var(--ivory);
            color: var(--muted);
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .back-link:hover {
            border-color: var(--caramel);
            color: var(--coffee-dark);
            background: #f8efe5;
        }

        .role-label {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 6px 13px;
            border-radius: 999px;
            background: #f4e8db;
            color: var(--coffee);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.7px;
        }

        .role-label::before {
            content: "";
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--caramel);
        }

        .mode-tabs {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px;
            padding: 5px;
            margin-bottom: 22px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: #faf5ee;
        }

        .mode-tab {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 38px;
            padding: 8px 12px;
            border-radius: 9px;
            color: var(--muted);
            font-size: 12.5px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .mode-tab:hover {
            color: var(--coffee-dark);
        }

        .mode-tab.active {
            background: #ffffff;
            color: var(--espresso);
            box-shadow: 0 3px 10px rgba(35, 23, 18, 0.08);
        }

        .form-title {
            margin: 0 0 6px;
            color: var(--espresso);
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 30px;
            font-weight: 700;
            line-height: 1.2;
        }

        .form-description {
            margin: 0 0 22px;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.65;
        }

        .alert {
            padding: 12px 15px;
            margin-bottom: 18px;
            border: 1px solid transparent;
            border-radius: 12px;
            font-size: 12.5px;
            line-height: 1.6;
        }

        .alert-success {
            border-color: #bfe4ce;
            background: #eaf7ef;
            color: #1c5b3c;
        }

        .alert-error {
            border-color: #f3c8c3;
            background: #fdf0ee;
            color: #932a21;
        }

        .field-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .field {
            margin-bottom: 15px;
        }

        .field label {
            display: block;
            margin-bottom: 7px;
            color: #463126;
            font-size: 12.5px;
            font-weight: 700;
        }

        .field input,
        .field textarea {
            width: 100%;
            min-height: 46px;
            padding: 11px 14px;
            border: 1px solid #dfd1c4;
            border-radius: 11px;
            outline: none;
            background: #fffdfb;
            color: var(--text);
            font-family: inherit;
            font-size: 13px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }

        .field textarea {
            min-height: 76px;
            resize: vertical;
        }

        .field input:focus,
        .field textarea:focus {
            border-color: var(--caramel);
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(182, 123, 79, 0.14);
        }

        .field input::placeholder,
        .field textarea::placeholder {
            color: #b1a094;
        }

        .password-wrap {
            position: relative;
        }

        .password-wrap input {
            padding-right: 48px;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 10px;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            transform: translateY(-50%);
            border: none;
            border-radius: 8px;
            background: transparent;
            color: #7b5842;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .toggle-password:hover {
            background: #f4ebe2;
        }

        .toggle-password svg {
            width: 18px;
            height: 18px;
        }

        .submit-button {
            width: 100%;
            min-height: 49px;
            margin-top: 6px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #5d3b2b 0%, #3a2319 100%);
            color: #ffffff;
            font-family: inherit;
            font-size: 13.5px;
            font-weight: 700;
            letter-spacing: 0.2px;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(58, 35, 25, 0.22);
            transition: transform 0.2s ease, box-shadow 0.2s ease, filter 0.2s ease;
        }

        .submit-button:hover {
            filter: brightness(1.06);
            transform: translateY(-1px);
            box-shadow: 0 12px 24px rgba(58, 35, 25, 0.28);
        }

        .switch-text {
            margin: 18px 0 0;
            color: var(--muted);
            text-align: center;
            font-size: 12.5px;
            line-height: 1.7;
        }

        .switch-text a {
            color: var(--coffee);
            font-weight: 700;
            text-decoration: none;
        }

        .switch-text a:hover {
            text-decoration: underline;
        }

        .footer {
            margin-top: 24px;
            padding-top: 16px;
            border-top: 1px solid #f0e6dc;
            color: #a49386;
            text-align: center;
            font-size: 11px;
            letter-spacing: 0.3px;
        }

        [hidden] {
            display: none !important;
        }

        @media (max-width: 860px) {
            body {
                padding: 18px 14px;
            }

            .auth-container {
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

            .form-panel {
                padding: 28px 24px;
            }
        }

        @media (max-width: 520px) {
            .field-row {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .form-panel {
                padding: 24px 18px;
            }

            .form-title {
                font-size: 26px;
            }
        }
    </style>
</head>

<body>

@php
    $roleNames = [
        'pemilik' => 'Pemilik',
        'admin' => 'Admin',
        'kasir' => 'Kasir',
        'pelanggan' => 'Pelanggan',
    ];

    $roleName = $roleNames[$role] ?? 'Pengguna';
    $isCustomer = $role === 'pelanggan';
@endphp

<main class="auth-container">

    <section class="brand-panel">
        <div class="brand-top">
            <div class="brand-mark" aria-hidden="true">☕</div>
            <div class="brand-top-text">Coffee &amp; Stories</div>
        </div>

        <div class="brand-bottom">
            <h1 class="brand-name">BrewPoint</h1>
            <div class="brand-line"></div>

            <p>
                Temukan kopi favoritmu dan nikmati setiap momen.
                Selamat datang kembali di BrewPoint.
            </p>

            <div class="brand-highlights">
                <div class="brand-highlight">
                    <span class="brand-highlight-dot" aria-hidden="true"></span>
                    <span>Racikan kopi pilihan &amp; menu favorit setiap hari</span>
                </div>
                <div class="brand-highlight">
                    <span class="brand-highlight-dot" aria-hidden="true"></span>
                    <span>Pemesanan meja &amp; pembayaran praktis terintegrasi</span>
                </div>
                <div class="brand-highlight">
                    <span class="brand-highlight-dot" aria-hidden="true"></span>
                    <span>Akses cepat sesuai peran {{ $roleName }}</span>
                </div>
            </div>
        </div>
    </section>

    <section class="form-panel">

        <div class="form-header-bar">
            <a href="{{ route('login') }}" class="back-link">
                <span aria-hidden="true">←</span> Kembali ke pilihan akun
            </a>

            <div class="role-label">
                {{ $mode === 'register' ? 'Daftar ' . $roleName : 'Login ' . $roleName }}
            </div>
        </div>

        @if($isCustomer)
            <div class="mode-tabs" role="tablist" aria-label="Mode Akun Pelanggan">
                <a
                    href="{{ route('login.role', 'pelanggan') }}"
                    class="mode-tab {{ $mode !== 'register' ? 'active' : '' }}"
                >
                    Masuk Akun
                </a>
                <a
                    href="{{ route('login.role', ['role' => 'pelanggan', 'mode' => 'register']) }}"
                    class="mode-tab {{ $mode === 'register' ? 'active' : '' }}"
                >
                    Daftar Baru
                </a>
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <strong>Login atau pendaftaran gagal:</strong>

                <ul style="margin:6px 0 0;padding-left:18px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- FORM LOGIN -->
        <form
            id="loginForm"
            action="{{ route('login.post') }}"
            method="POST"
            @if($mode === 'register') hidden @endif
        >
            @csrf

            <input type="hidden" name="role" value="{{ $role }}">

            <h2 class="form-title">Selamat Datang!</h2>

            <p class="form-description">
                Masuk ke akun {{ $roleName }} BrewPoint untuk melanjutkan.
            </p>

            <div class="field">
                <label for="loginEmail">Email</label>

                <input
                    id="loginEmail"
                    type="email"
                    name="email"
                    value="{{ old('email', session('registered_email')) }}"
                    placeholder="Masukkan email"
                    autocomplete="email"
                    required
                >
            </div>

            <div class="field">
                <label for="loginPassword">Password</label>

                <div class="password-wrap">
                    <input
                        id="loginPassword"
                        type="password"
                        name="password"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        aria-label="Tampilkan password"
                        aria-pressed="false"
                        onclick="togglePassword('loginPassword', this)"
                    >
                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="submit-button">
                Masuk sebagai {{ $roleName }}
            </button>

            @if($isCustomer)
                <p class="switch-text">
                    Belum memiliki akun?
                    <a href="{{ route('login.role', ['role' => 'pelanggan', 'mode' => 'register']) }}">
                        Daftar sekarang
                    </a>
                </p>
            @endif
        </form>

        <!-- FORM PENDAFTARAN PELANGGAN -->
        @if($isCustomer)
            <form
                id="registerForm"
                action="{{ route('register') }}"
                method="POST"
                @if($mode !== 'register') hidden @endif
            >
                @csrf

                <h2 class="form-title">Buat Akun Baru</h2>

                <p class="form-description">
                    Daftarkan diri untuk mulai memesan menu BrewPoint.
                </p>

                <div class="field-row">
                    <div class="field">
                        <label for="registerName">Nama Lengkap</label>

                        <input
                            id="registerName"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Masukkan nama lengkap"
                            autocomplete="name"
                            required
                        >
                    </div>

                    <div class="field">
                        <label for="registerPhone">Nomor HP</label>

                        <input
                            id="registerPhone"
                            type="tel"
                            name="phone"
                            value="{{ old('phone') }}"
                            placeholder="Contoh: 08xxxxxxxxxx"
                            autocomplete="tel"
                            required
                        >
                    </div>
                </div>

                <div class="field">
                    <label for="registerEmail">Email</label>

                    <input
                        id="registerEmail"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Contoh: nama@email.com"
                        autocomplete="email"
                        required
                    >
                </div>

                <div class="field">
                    <label for="registerAddress">Alamat</label>

                    <textarea
                        id="registerAddress"
                        name="address"
                        placeholder="Masukkan alamat lengkap kamu"
                        autocomplete="street-address"
                        required
                    >{{ old('address') }}</textarea>
                </div>

                <div class="field-row">
                    <div class="field">
                        <label for="registerPassword">Password</label>

                        <div class="password-wrap">
                            <input
                                id="registerPassword"
                                type="password"
                                name="password"
                                placeholder="Minimal 8 karakter"
                                minlength="8"
                                autocomplete="new-password"
                                required
                            >

                            <button
                                type="button"
                                class="toggle-password"
                                aria-label="Tampilkan password"
                                aria-pressed="false"
                                onclick="togglePassword('registerPassword', this)"
                            >
                                <svg viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="1.8"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="field">
                        <label for="registerConfirmation">
                            Konfirmasi Password
                        </label>

                        <div class="password-wrap">
                            <input
                                id="registerConfirmation"
                                type="password"
                                name="password_confirmation"
                                placeholder="Ulangi password"
                                minlength="8"
                                autocomplete="new-password"
                                required
                            >

                            <button
                                type="button"
                                class="toggle-password"
                                aria-label="Tampilkan password"
                                aria-pressed="false"
                                onclick="togglePassword('registerConfirmation', this)"
                            >
                                <svg viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="1.8"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <button type="submit" class="submit-button">
                    Daftar Sekarang
                </button>

                <p class="switch-text">
                    Sudah punya akun?
                    <a href="{{ route('login.role', 'pelanggan') }}">
                        Login di sini
                    </a>
                </p>
            </form>
        @endif

        <div class="footer">
            BrewPoint — Sistem Pemesanan Kopi
        </div>

    </section>

</main>

<script>
    function togglePassword(inputId, button) {
        const input = document.getElementById(inputId);
        const isHidden = input.type === 'password';

        input.type = isHidden ? 'text' : 'password';

        button.setAttribute(
            'aria-pressed',
            String(isHidden)
        );

        button.setAttribute(
            'aria-label',
            isHidden ? 'Sembunyikan password' : 'Tampilkan password'
        );

        button.innerHTML = isHidden
            ? `<svg viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 3l18 18"/>
                    <path d="M10.6 10.6a2 2 0 002.8 2.8"/>
                    <path d="M9.9 5.2A11 11 0 0112 5c6.5 0 10 7 10 7a15 15 0 01-3.2 4.1"/>
                    <path d="M6.2 6.2C3.5 8 2 12 2 12s3.5 7 10 7c1.3 0 2.5-.3 3.5-.7"/>
                </svg>`
            : `<svg viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                    <circle cx="12" cy="12" r="3"/>
                </svg>`;
    }
</script>

</body>
</html>
