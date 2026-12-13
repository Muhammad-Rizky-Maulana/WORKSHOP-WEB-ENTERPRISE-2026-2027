<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'BrewPoint')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">

    <style>
        :root {
            --espresso: #231712;
            --espresso-soft: #2e1e17;
            --coffee: #533526;
            --coffee-dark: #382319;
            --coffee-light: #8b6249;
            --caramel: #b67b4f;
            --caramel-soft: #ead4be;
            --cream: #f7f2eb;
            --ivory: #fffcf8;
            --white: #ffffff;
            --text: #2a1d17;
            --muted: #7b6b60;
            --border: #e8ddd1;
            --border-strong: #d8c6b5;
            --green: #1f6e4a;
            --green-bg: #e7f6ee;
            --green-border: #bee7d1;
            --red: #a83228;
            --red-bg: #fdf0ee;
            --red-border: #f3c8c3;
            --amber: #9a6008;
            --amber-bg: #fef5df;
            --shadow-sm: 0 2px 8px rgba(35, 23, 18, 0.04);
            --shadow: 0 10px 30px rgba(45, 28, 19, 0.06);
            --shadow-lg: 0 18px 42px rgba(35, 23, 18, 0.10);
            --radius-md: 12px;
            --radius-lg: 16px;
            --sidebar-width: 264px;
        }

        * {
            box-sizing: border-box;
        }

        html {
            min-height: 100%;
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background:
                radial-gradient(circle at top right, rgba(182, 123, 79, 0.06), transparent 36%),
                var(--cream);
            color: var(--text);
            font-family: 'DM Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            font-size: 14px;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button, input, select, textarea {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        img {
            max-width: 100%;
        }

        /* LAYOUT UTAMA */

        .app-layout {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 95;
            background: rgba(24, 15, 11, 0.52);
            backdrop-filter: blur(3px);
            opacity: 0;
            transition: opacity 0.25s ease;
        }

        .sidebar-backdrop.is-open {
            display: block;
            opacity: 1;
        }

        .sidebar {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 100;
            display: flex;
            flex-direction: column;
            width: var(--sidebar-width);
            padding: 22px 16px 20px;
            overflow-y: auto;
            background: linear-gradient(180deg, #231712 0%, #2f1f18 100%);
            border-right: 1px solid rgba(255, 255, 255, 0.08);
            color: #ffffff;
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .sidebar::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.16);
            border-radius: 999px;
        }

        .sidebar-header-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 2px 6px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.10);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .brand-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            border-radius: 12px;
            background: linear-gradient(135deg, #e7c7a5 0%, #c79263 100%);
            color: var(--espresso);
            font-size: 20px;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.22);
        }

        .brand-name {
            margin: 0;
            color: #fffaf4;
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 22px;
            font-weight: 700;
            letter-spacing: -0.2px;
            line-height: 1.15;
        }

        .brand-subtitle {
            margin-top: 2px;
            color: #c8b2a0;
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 0.2px;
        }

        .sidebar-close {
            display: none;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 9px;
            background: rgba(255, 255, 255, 0.06);
            color: #f4e8dc;
            font-size: 18px;
            line-height: 1;
        }

        .sidebar-label {
            margin: 22px 10px 10px;
            color: #b59a86;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.6px;
            text-transform: uppercase;
        }

        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .sidebar-link {
            position: relative;
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 44px;
            padding: 10px 13px;
            border-radius: 11px;
            color: #dfd1c6;
            font-size: 13.5px;
            font-weight: 500;
            transition: background 0.2s ease, color 0.2s ease, transform 0.2s ease;
        }

        .sidebar-link:hover {
            background: rgba(255, 255, 255, 0.08);
            color: #ffffff;
            transform: translateX(2px);
        }

        .sidebar-link.active {
            background: linear-gradient(135deg, #b67b4f 0%, #865738 100%);
            color: #ffffff;
            font-weight: 700;
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.24);
        }

        .sidebar-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 24px;
            height: 24px;
            flex-shrink: 0;
            border-radius: 7px;
            background: rgba(255, 255, 255, 0.07);
            font-size: 14px;
        }

        .sidebar-link.active .sidebar-icon {
            background: rgba(255, 255, 255, 0.20);
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 22px;
        }

        .sidebar-user {
            padding: 14px;
            border: 1px solid rgba(255, 255, 255, 0.11);
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.05);
        }

        .sidebar-user-head {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar-user-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            flex-shrink: 0;
            border-radius: 50%;
            background: rgba(231, 199, 165, 0.18);
            border: 1px solid rgba(231, 199, 165, 0.35);
            color: #f3dcc4;
            font-size: 14px;
            font-weight: 700;
        }

        .sidebar-user-meta {
            min-width: 0;
        }

        .sidebar-user-name {
            color: #fffaf4;
            font-size: 13px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .sidebar-user-role {
            display: inline-block;
            margin-top: 3px;
            padding: 2px 8px;
            border-radius: 999px;
            background: rgba(182, 123, 79, 0.22);
            color: #f0d5ba;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.4px;
            text-transform: capitalize;
        }

        .logout-button {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            width: 100%;
            margin-top: 12px;
            padding: 9px 12px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 9px;
            background: rgba(255, 255, 255, 0.04);
            color: #f5ebe1;
            font-size: 12.5px;
            font-weight: 600;
            text-align: center;
            transition: background 0.2s ease, border-color 0.2s ease;
        }

        .logout-button:hover {
            background: rgba(255, 255, 255, 0.12);
            border-color: rgba(255, 255, 255, 0.32);
        }

        /* KONTEN UTAMA */

        .app-main {
            flex: 1;
            width: 100%;
            min-width: 0;
            min-height: 100vh;
            margin-left: 0;
            display: flex;
            flex-direction: column;
        }

        .app-layout:has(.sidebar) .app-main {
            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
        }

        .topbar {
            position: sticky;
            top: 0;
            z-index: 50;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            min-height: 76px;
            padding: 15px 32px;
            border-bottom: 1px solid var(--border);
            background: rgba(255, 252, 248, 0.90);
            backdrop-filter: blur(12px);
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
        }

        .mobile-menu-btn {
            display: none;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: var(--white);
            color: var(--coffee-dark);
            box-shadow: var(--shadow-sm);
        }

        .mobile-menu-btn:hover {
            background: #f5ede4;
        }

        .topbar-heading {
            min-width: 0;
        }

        .topbar-title {
            margin: 0;
            color: var(--espresso);
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 23px;
            font-weight: 700;
            line-height: 1.25;
            overflow-wrap: anywhere;
        }

        .topbar-subtitle {
            margin: 3px 0 0;
            color: var(--muted);
            font-size: 12.5px;
            line-height: 1.45;
        }

        .topbar-user {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
            flex-shrink: 0;
        }

        .topbar-user-pill {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 5px 12px 5px 6px;
            border: 1px solid var(--border);
            border-radius: 999px;
            background: var(--white);
            box-shadow: var(--shadow-sm);
        }

        .topbar-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: linear-gradient(135deg, #ead4be 0%, #d4ad88 100%);
            color: var(--espresso);
            font-size: 14px;
            font-weight: 700;
        }

        .topbar-user-name {
            color: var(--text);
            font-size: 12.5px;
            font-weight: 700;
            line-height: 1.2;
        }

        .topbar-user-role {
            margin-top: 2px;
            color: var(--caramel);
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
        }

        .main-content {
            width: 100%;
            max-width: 1520px;
            min-width: 0;
            margin: 0 auto;
            padding: 28px 32px 48px;
            flex: 1;
        }

        /* TOMBOL */

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 41px;
            padding: 10px 18px;
            border: 1px solid transparent;
            border-radius: 10px;
            background: linear-gradient(135deg, #5d3b2b 0%, #43281c 100%);
            color: #ffffff;
            font-size: 13px;
            font-weight: 700;
            text-align: center;
            box-shadow: 0 4px 12px rgba(67, 40, 28, 0.16);
            transition: transform 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
        }

        .btn:hover {
            background: linear-gradient(135deg, #4b2f21 0%, #2f1b12 100%);
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(67, 40, 28, 0.22);
        }

        .btn-secondary {
            border-color: var(--border-strong);
            background: var(--white);
            color: var(--text);
            box-shadow: var(--shadow-sm);
        }

        .btn-secondary:hover {
            background: #f6efe7;
            color: var(--coffee-dark);
            box-shadow: var(--shadow-sm);
        }

        .btn-danger {
            background: var(--red);
            color: #ffffff;
        }

        .btn-danger:hover {
            background: #8e2820;
        }

        .btn-success {
            background: var(--green);
            color: #ffffff;
        }

        .btn-success:hover {
            background: #17573a;
        }

        /* PANEL DAN FORM */

        .panel {
            min-width: 0;
            padding: 24px;
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            background: var(--white);
            box-shadow: var(--shadow);
        }

        .panel-title {
            margin: 0 0 8px;
            color: var(--espresso);
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 20px;
        }

        .panel-description {
            margin: 0 0 20px;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.65;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .form-control {
            display: block;
            width: 100%;
            min-width: 0;
            min-height: 44px;
            padding: 11px 14px;
            border: 1px solid #dccfc2;
            border-radius: 10px;
            outline: none;
            background: #fffdfb;
            color: var(--text);
            font-size: 13.5px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .form-control:focus {
            border-color: var(--caramel);
            background: var(--white);
            box-shadow: 0 0 0 3px rgba(182, 123, 79, 0.14);
        }

        textarea.form-control {
            min-height: 110px;
            resize: vertical;
        }

        /* TABEL */

        .table-wrap {
            width: 100%;
            overflow-x: auto;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: var(--white);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 14px 16px;
            border-bottom: 1px solid var(--border);
            text-align: left;
            vertical-align: middle;
        }

        th {
            background: #faf5ef;
            color: var(--coffee-dark);
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            white-space: nowrap;
        }

        td {
            font-size: 13px;
            line-height: 1.55;
        }

        tbody tr:hover {
            background: #fcf9f5;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        /* NOTIFIKASI */

        .alert {
            margin-bottom: 22px;
            padding: 14px 18px;
            border: 1px solid transparent;
            border-radius: 12px;
            font-size: 13.5px;
            line-height: 1.6;
            box-shadow: var(--shadow-sm);
        }

        .alert-success {
            border-color: var(--green-border);
            background: var(--green-bg);
            color: #19563a;
        }

        .alert-danger {
            border-color: var(--red-border);
            background: var(--red-bg);
            color: #8f2820;
        }

        .alert ul {
            margin: 8px 0 0;
            padding-left: 20px;
        }

        /* FORM PRODUK */

        .bp-product-page {
            width: 100%;
            max-width: 1000px;
            min-width: 0;
            margin: 0 auto;
        }

        .bp-product-page *,
        .bp-product-page *::before,
        .bp-product-page *::after {
            box-sizing: border-box;
        }

        .bp-product-page form {
            display: block;
            width: 100%;
        }

        .bp-product-page .bp-product-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px 24px;
            width: 100%;
        }

        .bp-product-page .bp-product-field {
            display: flex;
            flex-direction: column;
            align-items: stretch;
            gap: 8px;
            min-width: 0;
            margin: 0;
        }

        .bp-product-page .bp-product-field label {
            display: block;
            margin: 0;
            color: var(--coffee-dark);
            font-size: 12.5px;
            font-weight: 700;
            line-height: 1.5;
        }

        .bp-product-page .bp-product-field input:not([type="checkbox"]):not([type="file"]),
        .bp-product-page .bp-product-field select,
        .bp-product-page .bp-product-field textarea {
            display: block;
            width: 100%;
            max-width: 100%;
            min-width: 0;
            margin: 0;
            font-family: 'DM Sans', sans-serif;
        }

        .bp-product-page .bp-product-field input[type="file"] {
            display: block;
            width: 100%;
            max-width: 100%;
            padding: 10px;
            border: 1px dashed #cbb8a8;
            border-radius: 10px;
            background: #fcfaf7;
        }

        .bp-product-page .bp-product-field small {
            color: var(--muted);
            font-size: 11.5px;
            line-height: 1.6;
        }

        .bp-product-page .bp-product-check {
            display: flex;
            flex-direction: row;
            align-items: center;
            gap: 10px;
        }

        .bp-product-page .bp-product-check input[type="checkbox"] {
            width: 17px;
            height: 17px;
            margin: 0;
        }

        .bp-product-page .bp-product-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 25px;
        }

        .bp-product-page .bp-product-preview {
            display: block;
            width: 160px;
            max-width: 100%;
            height: 140px;
            margin-top: 12px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: #f8f4ee;
            object-fit: cover;
        }

        /* RESPONSIF */

        @media (max-width: 1080px) {
            :root {
                --sidebar-width: 236px;
            }

            .topbar {
                padding-right: 24px;
                padding-left: 24px;
            }

            .main-content {
                padding: 24px 24px 40px;
            }
        }

        @media (max-width: 900px) {
            .sidebar {
                transform: translateX(-100%);
                width: 276px;
                box-shadow: 16px 0 40px rgba(0, 0, 0, 0.25);
            }

            .sidebar.is-open {
                transform: translateX(0);
            }

            .sidebar-close {
                display: inline-flex;
            }

            .mobile-menu-btn {
                display: inline-flex;
            }

            .app-layout:has(.sidebar) .app-main {
                width: 100%;
                margin-left: 0;
            }

            .topbar {
                padding: 14px 18px;
                min-height: 68px;
            }

            .topbar-title {
                font-size: 20px;
            }

            .main-content {
                padding: 20px 16px 34px;
            }
        }

        @media (max-width: 650px) {
            .topbar-user-info {
                display: none;
            }

            .topbar-user-pill {
                padding: 4px;
            }

            .panel {
                padding: 18px;
            }

            .grid,
            .bp-product-page .bp-product-grid {
                grid-template-columns: minmax(0, 1fr);
                gap: 16px;
            }

            .bp-product-page .bp-product-actions {
                align-items: stretch;
                flex-direction: column;
            }

            .bp-product-page .bp-product-actions .btn {
                width: 100%;
            }
        }
    </style>

    @stack('styles')
</head>

<body>
    @php
        $user = auth()->user();
        $role = $user->role ?? 'pelanggan';
        $isStaff = in_array($role, ['admin', 'pemilik', 'kasir']);
        $isLoggedIn = auth()->check();
    @endphp

    <div class="app-layout">

        {{-- Sidebar ditampilkan untuk semua pengguna yang sudah login --}}
        @if($isLoggedIn)
            <div class="sidebar-backdrop" id="bpSidebarBackdrop" aria-hidden="true"></div>

            <aside class="sidebar" id="bpSidebar" aria-label="Navigasi Utama">
                <div class="sidebar-header-row">
                    <a href="{{ route('home') }}" class="brand">
                        <div class="brand-icon" aria-hidden="true">☕</div>
                        <div>
                            <h1 class="brand-name">BrewPoint</h1>
                            <div class="brand-subtitle">
                                {{ $isStaff ? 'Coffee Management' : 'Coffee Ordering' }}
                            </div>
                        </div>
                    </a>

                    <button
                        type="button"
                        class="sidebar-close"
                        id="bpSidebarClose"
                        aria-label="Tutup menu navigasi"
                    >
                        ×
                    </button>
                </div>

                <div class="sidebar-label">Menu Utama</div>

                <nav class="sidebar-nav">

                    {{-- MENU ADMIN, PEMILIK, DAN KASIR --}}
                    @if($isStaff)
                        <a href="{{ route('admin.dashboard') }}"
                           class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <span class="sidebar-icon" aria-hidden="true">▦</span>
                            <span>Dashboard</span>
                        </a>

                        @if($role === 'admin')
                            @if(Route::has('admin.products.index'))
                                <a href="{{ route('admin.products.index') }}"
                                   class="sidebar-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                                    <span class="sidebar-icon" aria-hidden="true">☕</span>
                                    <span>Data Produk</span>
                                </a>
                            @endif

                            @if(Route::has('admin.customers.index'))
                                <a href="{{ route('admin.customers.index') }}"
                                   class="sidebar-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
                                    <span class="sidebar-icon" aria-hidden="true">♙</span>
                                    <span>Data Customers</span>
                                </a>
                            @endif
                        @endif

                        @if(in_array($role, ['admin', 'kasir']) && Route::has('admin.orders.index'))
                            <a href="{{ route('admin.orders.index') }}"
                               class="sidebar-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                                <span class="sidebar-icon" aria-hidden="true">▣</span>
                                <span>Pesanan</span>
                            </a>
                        @endif

                        @if(in_array($role, ['admin', 'pemilik']) && Route::has('admin.reports.index'))
                            <a href="{{ route('admin.reports.index') }}"
                               class="sidebar-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                                <span class="sidebar-icon" aria-hidden="true">▤</span>
                                <span>Laporan Penjualan</span>
                            </a>
                        @endif

                        <a href="{{ route('home') }}"
                           class="sidebar-link {{ request()->routeIs('home') ? 'active' : '' }}">
                            <span class="sidebar-icon" aria-hidden="true">⌂</span>
                            <span>Halaman Utama</span>
                        </a>
                    @endif

                    {{-- MENU PELANGGAN --}}
                    @if($role === 'pelanggan')
                        <a href="{{ route('home') }}"
                           class="sidebar-link {{ request()->routeIs('home') ? 'active' : '' }}">
                            <span class="sidebar-icon" aria-hidden="true">▦</span>
                            <span>Dashboard</span>
                        </a>

                        <a href="{{ route('menu') }}"
                           class="sidebar-link {{ request()->routeIs('menu') ? 'active' : '' }}">
                            <span class="sidebar-icon" aria-hidden="true">☕</span>
                            <span>Lihat Menu</span>
                        </a>

                        @if(Route::has('orders.mine'))
                            <a href="{{ route('orders.mine') }}"
                               class="sidebar-link {{ request()->routeIs('orders.mine') ? 'active' : '' }}">
                                <span class="sidebar-icon" aria-hidden="true">▣</span>
                                <span>Pesanan Saya</span>
                            </a>
                        @endif

                        @if(Route::has('profile.edit'))
                            <a href="{{ route('profile.edit') }}"
                               class="sidebar-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                                <span class="sidebar-icon" aria-hidden="true">♙</span>
                                <span>Profil Saya</span>
                            </a>
                        @endif
                    @endif

                </nav>

                <div class="sidebar-bottom">
                    <div class="sidebar-user">
                        <div class="sidebar-user-head">
                            <div class="sidebar-user-avatar" aria-hidden="true">
                                {{ strtoupper(substr($user->name ?? 'B', 0, 1)) }}
                            </div>

                            <div class="sidebar-user-meta">
                                <div class="sidebar-user-name">
                                    {{ $user->name ?? 'Pengguna BrewPoint' }}
                                </div>

                                <div class="sidebar-user-role">
                                    {{ $role }}
                                </div>
                            </div>
                        </div>

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="logout-button">
                                <span>Keluar</span>
                            </button>
                        </form>
                    </div>
                </div>
            </aside>
        @endif

        <main class="app-main">
            <header class="topbar">
                <div class="topbar-left">
                    @if($isLoggedIn)
                        <button
                            type="button"
                            class="mobile-menu-btn"
                            id="bpSidebarOpen"
                            aria-label="Buka menu navigasi"
                            aria-controls="bpSidebar"
                            aria-expanded="false"
                        >
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                <line x1="3" y1="6" x2="21" y2="6"></line>
                                <line x1="3" y1="12" x2="21" y2="12"></line>
                                <line x1="3" y1="18" x2="21" y2="18"></line>
                            </svg>
                        </button>
                    @endif

                    <div class="topbar-heading">
                        <h2 class="topbar-title">
                            @yield('page-title', 'BrewPoint')
                        </h2>

                        <p class="topbar-subtitle">
                            @yield('page-subtitle', 'Selamat datang di BrewPoint')
                        </p>
                    </div>
                </div>

                <div class="topbar-user">
                    @auth
                        <div class="topbar-user-pill">
                            <div class="topbar-avatar" aria-hidden="true">
                                {{ strtoupper(substr($user->name ?? 'B', 0, 1)) }}
                            </div>

                            <div class="topbar-user-info">
                                <div class="topbar-user-name">
                                    {{ $user->name ?? 'Pengguna' }}
                                </div>

                                <div class="topbar-user-role">
                                    {{ $role }}
                                </div>
                            </div>
                        </div>
                    @else
                        @if(Route::has('login'))
                            <a href="{{ route('login') }}" class="btn">
                                Masuk
                            </a>
                        @endif

                        @if(Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-secondary">
                                Daftar
                            </a>
                        @endif
                    @endauth
                </div>
            </header>

            <section class="main-content">
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        <strong>Periksa kembali data yang dimasukkan.</strong>
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </section>
        </main>
    </div>

    @if($isLoggedIn)
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const sidebar = document.getElementById('bpSidebar');
                const backdrop = document.getElementById('bpSidebarBackdrop');
                const openBtn = document.getElementById('bpSidebarOpen');
                const closeBtn = document.getElementById('bpSidebarClose');

                if (!sidebar || !backdrop || !openBtn) {
                    return;
                }

                function setOpen(isOpen) {
                    sidebar.classList.toggle('is-open', isOpen);
                    backdrop.classList.toggle('is-open', isOpen);
                    openBtn.setAttribute('aria-expanded', String(isOpen));
                    document.body.style.overflow = isOpen ? 'hidden' : '';
                }

                openBtn.addEventListener('click', function () {
                    setOpen(true);
                });

                if (closeBtn) {
                    closeBtn.addEventListener('click', function () {
                        setOpen(false);
                    });
                }

                backdrop.addEventListener('click', function () {
                    setOpen(false);
                });

                document.addEventListener('keydown', function (event) {
                    if (event.key === 'Escape' && sidebar.classList.contains('is-open')) {
                        setOpen(false);
                    }
                });
            });
        </script>
    @endif

    @stack('scripts')
</body>
</html>
