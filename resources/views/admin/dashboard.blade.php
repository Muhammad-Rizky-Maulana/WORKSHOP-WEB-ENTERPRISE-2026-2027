@extends('layouts.app')

@section('title', 'Dashboard BrewPoint')

@section('page-title')
    @if(auth()->user()->role === 'kasir')
        Dashboard Kasir
    @elseif(auth()->user()->role === 'pemilik')
        Dashboard Pemilik
    @else
        Dashboard Admin
    @endif
@endsection

@section('page-subtitle', 'Selamat datang di BrewPoint')

@section('content')

@php
    $user = auth()->user();
    $role = $user->role;

    $totalProducts = $totalProducts ?? 0;
    $totalCategories = $totalCategories ?? 0;
    $totalOrders = $totalOrders ?? 0;
    $totalRevenue = $totalRevenue ?? 0;
    $pendingOrdersCount = $pendingOrdersCount ?? 0;
    $paidOrdersCount = $paidOrdersCount ?? 0;
    $completedOrdersCount = $completedOrdersCount ?? 0;
    $orders = $orders ?? collect();
@endphp

@push('styles')
<style>
    .bp-dashboard {
        width: 100%;
        min-width: 0;
        color: #2a1d17;
    }

    .bp-dashboard *,
    .bp-dashboard *::before,
    .bp-dashboard *::after {
        box-sizing: border-box;
    }

    /* HERO BANNER */
    .bp-welcome {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        padding: 30px 32px;
        margin-bottom: 26px;
        border-radius: 20px;
        background:
            radial-gradient(circle at 88% 20%, rgba(214, 158, 108, 0.24), transparent 36%),
            linear-gradient(125deg, #231712 0%, #4b3022 65%, #684431 100%);
        color: #ffffff;
        box-shadow: 0 16px 38px rgba(35, 23, 18, 0.16);
    }

    .bp-welcome::after {
        content: "";
        position: absolute;
        width: 240px;
        height: 240px;
        right: -50px;
        bottom: -95px;
        border: 1px solid rgba(255, 255, 255, 0.10);
        border-radius: 50%;
        box-shadow:
            0 0 0 28px rgba(255, 255, 255, 0.03),
            0 0 0 56px rgba(255, 255, 255, 0.02);
        pointer-events: none;
    }

    .bp-welcome-copy {
        position: relative;
        z-index: 1;
        min-width: 0;
    }

    .bp-role-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 5px 12px;
        margin-bottom: 12px;
        border: 1px solid rgba(234, 212, 190, 0.28);
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.09);
        color: #f3dcc4;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.8px;
        text-transform: uppercase;
    }

    .bp-role-pill::before {
        content: "";
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #deb184;
    }

    .bp-welcome h1 {
        margin: 0 0 8px;
        color: #fffaf4;
        font-family: 'Playfair Display', Georgia, serif;
        font-size: clamp(24px, 3vw, 31px);
        font-weight: 700;
        line-height: 1.2;
    }

    .bp-welcome p {
        max-width: 620px;
        margin: 0;
        color: #e9d9cb;
        font-size: 13.5px;
        line-height: 1.75;
    }

    .bp-welcome-actions {
        position: relative;
        z-index: 1;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        flex-shrink: 0;
    }

    .bp-hero-cta {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 44px;
        padding: 11px 18px;
        border-radius: 11px;
        background: linear-gradient(135deg, #e7c7a5 0%, #c89162 100%);
        color: #231712;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.22);
        transition: transform 0.2s ease, filter 0.2s ease;
    }

    .bp-hero-cta:hover {
        filter: brightness(1.05);
        transform: translateY(-2px);
        color: #231712;
    }

    /* STAT CARDS */
    .bp-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 28px;
    }

    .bp-stat {
        position: relative;
        overflow: hidden;
        min-width: 0;
        padding: 20px;
        border: 1px solid #e8ddd1;
        border-radius: 16px;
        background: #ffffff;
        box-shadow: 0 6px 20px rgba(45, 28, 19, 0.045);
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }

    .bp-stat::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #b67b4f, #e2be98);
        opacity: 0.75;
    }

    .bp-stat:hover {
        transform: translateY(-3px);
        border-color: #d6bfa9;
        box-shadow: 0 12px 26px rgba(45, 28, 19, 0.09);
    }

    .bp-stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 12px;
    }

    .bp-stat-label {
        color: #7b6b60;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .bp-stat-icon {
        display: grid;
        place-items: center;
        width: 36px;
        height: 36px;
        flex-shrink: 0;
        border-radius: 10px;
        background: #f6ede3;
        color: #6b4730;
        font-size: 16px;
    }

    .bp-stat-value {
        color: #231712;
        font-size: 27px;
        font-weight: 800;
        line-height: 1.2;
        font-variant-numeric: tabular-nums;
        overflow-wrap: anywhere;
    }

    .bp-stat-value.money {
        font-size: 21px;
    }

    .bp-stat-hint {
        margin-top: 8px;
        color: #8c7b70;
        font-size: 11.5px;
    }

    /* KASIR QUEUE SUMMARY STRIP */
    .bp-queue-strip {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        margin-bottom: 22px;
        padding: 12px 16px;
        border: 1px solid #e8ddd1;
        border-radius: 14px;
        background: #fffcf8;
    }

    .bp-queue-chip {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
    }

    .bp-queue-chip.pending {
        background: #fef5df;
        color: #9a6008;
    }

    .bp-queue-chip.processing {
        background: #f1ecfa;
        color: #5d458e;
    }

    .bp-queue-chip.done {
        background: #e7f6ee;
        color: #1f6e4a;
    }

    /* SECTION HEADING */
    .bp-section-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
        margin: 28px 0 16px;
    }

    .bp-section-heading h2 {
        margin: 0;
        color: #231712;
        font-family: 'Playfair Display', Georgia, serif;
        font-size: 22px;
        font-weight: 700;
    }

    .bp-section-heading p {
        margin: 4px 0 0;
        color: #7b6b60;
        font-size: 13px;
    }

    /* BUTTONS */
    .bp-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-height: 38px;
        padding: 9px 14px;
        border: 1px solid transparent;
        border-radius: 10px;
        font-size: 12.5px;
        font-weight: 700;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .bp-button-primary {
        background: linear-gradient(135deg, #5d3b2b 0%, #3a2319 100%);
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(58, 35, 25, 0.16);
    }

    .bp-button-primary:hover {
        filter: brightness(1.06);
        transform: translateY(-1px);
        color: #ffffff;
    }

    .bp-button-success {
        border-color: #bfe4ce;
        background: #e7f6ee;
        color: #1f6e4a;
    }

    .bp-button-success:hover {
        background: #d3eedf;
    }

    .bp-button-danger {
        border-color: #f3c8c3;
        background: #fdf0ee;
        color: #a83228;
    }

    .bp-button-danger:hover {
        background: #f9dedb;
    }

    .bp-button-outline {
        border-color: #dfd0c2;
        background: #ffffff;
        color: #533526;
    }

    .bp-button-outline:hover {
        border-color: #b67b4f;
        background: #faf3ec;
        color: #382319;
    }

    /* ORDER CARDS (KASIR) */
    .bp-order-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
    }

    .bp-order-card {
        display: flex;
        flex-direction: column;
        min-width: 0;
        padding: 20px;
        border: 1px solid #e8ddd1;
        border-radius: 16px;
        background: #ffffff;
        box-shadow: 0 6px 20px rgba(45, 28, 19, 0.045);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .bp-order-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 28px rgba(45, 28, 19, 0.08);
    }

    .bp-order-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 14px;
    }

    .bp-order-number {
        color: #231712;
        font-size: 16px;
        font-weight: 800;
        font-variant-numeric: tabular-nums;
        overflow-wrap: anywhere;
    }

    .bp-order-date {
        margin-top: 3px;
        color: #8c7b70;
        font-size: 11.5px;
        line-height: 1.45;
    }

    .bp-status-stack {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 6px;
    }

    .bp-status {
        display: inline-flex;
        align-items: center;
        padding: 5px 10px;
        border-radius: 999px;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: 0.2px;
        white-space: nowrap;
    }

    .bp-pending {
        background: #fef5df;
        color: #9a6008;
    }

    .bp-paid {
        background: #e7f6ee;
        color: #1f6e4a;
    }

    .bp-cancelled {
        background: #fdf0ee;
        color: #a83228;
    }

    .bp-other {
        background: #f1ecfa;
        color: #5d458e;
    }

    .bp-customer {
        margin-bottom: 8px;
        color: #2a1d17;
        font-size: 14px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .bp-detail-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 12px;
    }

    .bp-meta-tag {
        display: inline-flex;
        align-items: center;
        padding: 4px 9px;
        border: 1px solid #ece2d7;
        border-radius: 8px;
        background: #faf6f1;
        color: #6b5b50;
        font-size: 11.5px;
        font-weight: 600;
    }

    .bp-detail {
        color: #7b6b60;
        font-size: 12.5px;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .bp-menu-list {
        margin: 4px 0 14px;
        padding: 12px;
        border: 1px solid #f0e7de;
        border-radius: 12px;
        background: #fcfaf7;
        font-size: 12.5px;
    }

    .bp-menu-row {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        padding: 4px 0;
    }

    .bp-menu-row span:first-child {
        min-width: 0;
        color: #3a2a22;
        overflow-wrap: anywhere;
    }

    .bp-menu-row span:last-child {
        flex-shrink: 0;
        color: #533526;
        font-weight: 600;
        font-variant-numeric: tabular-nums;
        text-align: right;
    }

    .bp-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        margin: auto 0 12px;
        padding-top: 8px;
        border-top: 1px dashed #e6d9cb;
        font-size: 12.5px;
        color: #7b6b60;
    }

    .bp-total strong {
        color: #231712;
        font-size: 16px;
        font-weight: 800;
        font-variant-numeric: tabular-nums;
        overflow-wrap: anywhere;
    }

    .bp-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 4px;
    }

    .bp-actions form {
        flex: 1;
        margin: 0;
    }

    .bp-actions .bp-button {
        width: 100%;
    }

    .bp-empty {
        grid-column: 1 / -1;
        padding: 44px 20px;
        border: 1px dashed #d8c8b9;
        border-radius: 16px;
        background: #ffffff;
        color: #7b6b60;
        text-align: center;
    }

    .bp-empty-icon {
        margin-bottom: 10px;
        font-size: 38px;
    }

    .bp-empty strong {
        color: #231712;
        font-size: 15.5px;
    }

    .bp-empty p {
        margin: 6px 0 0;
        font-size: 13px;
        line-height: 1.65;
    }

    /* MANAGEMENT GRID (ADMIN & PEMILIK) */
    .bp-management-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
    }

    .bp-management-card {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        min-width: 0;
        padding: 22px;
        border: 1px solid #e8ddd1;
        border-radius: 16px;
        background: #ffffff;
        box-shadow: 0 6px 20px rgba(45, 28, 19, 0.04);
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }

    .bp-management-card:hover {
        transform: translateY(-3px);
        border-color: #c9a788;
        box-shadow: 0 14px 28px rgba(45, 28, 19, 0.09);
    }

    .bp-management-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        height: 48px;
        margin-bottom: 16px;
        border-radius: 13px;
        background: linear-gradient(135deg, #f5e9dc 0%, #ead6c1 100%);
        color: #533526;
        font-size: 22px;
    }

    .bp-management-card h3 {
        margin: 0 0 8px;
        color: #231712;
        font-size: 16px;
        font-weight: 700;
    }

    .bp-management-card p {
        flex: 1;
        margin: 0 0 18px;
        color: #7b6b60;
        font-size: 12.5px;
        line-height: 1.7;
    }

    .bp-management-card .bp-button {
        width: 100%;
    }

    /* SPLIT OVERVIEW FOR PEMILIK & ADMIN */
    .bp-insight-panel {
        margin-top: 24px;
        padding: 22px;
        border: 1px solid #e8ddd1;
        border-radius: 16px;
        background: #ffffff;
        box-shadow: 0 6px 20px rgba(45, 28, 19, 0.04);
    }

    .bp-insight-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 16px;
    }

    .bp-insight-header h3 {
        margin: 0;
        color: #231712;
        font-family: 'Playfair Display', Georgia, serif;
        font-size: 19px;
    }

    .bp-insight-header span {
        color: #7b6b60;
        font-size: 12px;
    }

    .bp-mini-table-wrap {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #eee5dc;
        border-radius: 12px;
    }

    .bp-mini-table {
        width: 100%;
        min-width: 580px;
        border-collapse: collapse;
    }

    .bp-mini-table th {
        padding: 12px 14px;
        background: #faf5ef;
        color: #533526;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        text-align: left;
    }

    .bp-mini-table td {
        padding: 12px 14px;
        border-top: 1px solid #f0e7de;
        font-size: 12.5px;
        color: #3a2a22;
    }

    .bp-mini-table tbody tr:hover {
        background: #fcf9f5;
    }

    .bp-dashboard-note {
        margin-top: 22px;
        padding: 16px 20px;
        border: 1px solid #e6d7c7;
        border-left: 4px solid #b67b4f;
        border-radius: 12px;
        background: #fffaf3;
        color: #654c3b;
        font-size: 13px;
        line-height: 1.75;
    }

    @media (max-width: 1180px) {
        .bp-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .bp-order-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .bp-management-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 720px) {
        .bp-welcome {
            flex-direction: column;
            align-items: flex-start;
            padding: 24px 20px;
        }

        .bp-welcome-actions,
        .bp-hero-cta {
            width: 100%;
        }

        .bp-stats,
        .bp-order-grid,
        .bp-management-grid {
            grid-template-columns: minmax(0, 1fr);
        }

        .bp-section-heading {
            align-items: flex-start;
        }

        .bp-section-heading .bp-button {
            width: 100%;
        }
    }
</style>
@endpush

<div class="bp-dashboard">

    {{-- SAMBUTAN --}}
    <section class="bp-welcome">
        <div class="bp-welcome-copy">
            <div class="bp-role-pill">
                @if($role === 'kasir')
                    Kasir BrewPoint
                @elseif($role === 'pemilik')
                    Pemilik BrewPoint
                @else
                    Admin BrewPoint
                @endif
            </div>

            <h1>
                @if($role === 'kasir')
                    Dashboard Kasir
                @elseif($role === 'pemilik')
                    Dashboard Pemilik
                @else
                    Dashboard Admin
                @endif
            </h1>

            <p>
                Selamat datang, {{ $user->name }}.
                @if($role === 'kasir')
                    Pantau pesanan masuk dan kelola konfirmasi pembayaran pelanggan.
                @elseif($role === 'pemilik')
                    Pantau ringkasan usaha dan laporan penjualan BrewPoint.
                @else
                    Kelola produk dan operasional BrewPoint dari satu halaman.
                @endif
            </p>
        </div>

        <div class="bp-welcome-actions">
            @if($role === 'kasir' && Route::has('admin.orders.index'))
                <a href="{{ route('admin.orders.index') }}" class="bp-hero-cta">
                    Semua Pesanan →
                </a>
            @elseif($role === 'admin' && Route::has('admin.products.index'))
                <a href="{{ route('admin.products.index') }}" class="bp-hero-cta">
                    Kelola Produk →
                </a>
            @elseif($role === 'pemilik' && Route::has('admin.reports.index'))
                <a href="{{ route('admin.reports.index') }}" class="bp-hero-cta">
                    Laporan Penjualan →
                </a>
            @endif
        </div>
    </section>

    {{-- DASHBOARD KASIR --}}
    @if($role === 'kasir')

        <div class="bp-stats">
            <div class="bp-stat">
                <div class="bp-stat-top">
                    <div class="bp-stat-label">Total Pesanan</div>
                    <div class="bp-stat-icon" aria-hidden="true">🧾</div>
                </div>
                <div class="bp-stat-value">
                    {{ number_format($totalOrders) }}
                </div>
                <div class="bp-stat-hint">Seluruh transaksi tercatat</div>
            </div>

            <div class="bp-stat">
                <div class="bp-stat-top">
                    <div class="bp-stat-label">Menunggu Konfirmasi</div>
                    <div class="bp-stat-icon" aria-hidden="true">⏳</div>
                </div>
                <div class="bp-stat-value">
                    {{ number_format($pendingOrdersCount) }}
                </div>
                <div class="bp-stat-hint">Perlu verifikasi pembayaran</div>
            </div>

            <div class="bp-stat">
                <div class="bp-stat-top">
                    <div class="bp-stat-label">Pesanan Selesai</div>
                    <div class="bp-stat-icon" aria-hidden="true">✓</div>
                </div>
                <div class="bp-stat-value">
                    {{ number_format($completedOrdersCount) }}
                </div>
                <div class="bp-stat-hint">Sudah disajikan ke pelanggan</div>
            </div>

            <div class="bp-stat">
                <div class="bp-stat-top">
                    <div class="bp-stat-label">Pendapatan</div>
                    <div class="bp-stat-icon" aria-hidden="true">☕</div>
                </div>
                <div class="bp-stat-value money">
                    Rp{{ number_format($totalRevenue, 0, ',', '.') }}
                </div>
                <div class="bp-stat-hint">Dari pesanan berstatus Paid</div>
            </div>
        </div>

        <div class="bp-queue-strip">
            <span class="bp-queue-chip pending">Menunggu Bayar: {{ number_format($pendingOrdersCount) }}</span>
            <span class="bp-queue-chip processing">Lunas &amp; Diproses: {{ number_format($paidOrdersCount) }}</span>
            <span class="bp-queue-chip done">Selesai: {{ number_format($completedOrdersCount) }}</span>
        </div>

        <div class="bp-section-heading">
            <div>
                <h2>Pesanan Masuk</h2>
                <p>Periksa pesanan dan lakukan tindakan sesuai statusnya.</p>
            </div>

            <a href="{{ route('admin.orders.index') }}"
               class="bp-button bp-button-primary">
                Lihat Semua Pesanan →
            </a>
        </div>

        <div class="bp-order-grid">

            @forelse($orders as $order)
                <article class="bp-order-card">

                    <div class="bp-order-top">
                        <div>
                            <div class="bp-order-number">
                                Pesanan #{{ $order->id }}
                            </div>

                            <div class="bp-order-date">
                                {{ $order->order_date
                                    ? \Illuminate\Support\Carbon::parse($order->order_date)->format('d/m/Y H:i')
                                    : '-' }}
                            </div>
                        </div>

                        @php
                            $paymentClass = $order->payment_status === 'Paid'
                                ? 'bp-paid'
                                : ($order->payment_status === 'Failed'
                                    ? 'bp-cancelled'
                                    : 'bp-pending');

                            $orderStatusClass = $order->status === 'Selesai'
                                ? 'bp-paid'
                                : ($order->status === 'Dibatalkan'
                                    ? 'bp-cancelled'
                                    : 'bp-other');
                        @endphp

                        <div class="bp-status-stack">
                            <span class="bp-status {{ $paymentClass }}">
                                {{ $order->payment_status ?? 'Pending' }}
                            </span>
                            <span class="bp-status {{ $orderStatusClass }}">
                                {{ $order->status ?? 'Diproses' }}
                            </span>
                        </div>
                    </div>

                    <div class="bp-customer">
                        {{ $order->customer->name
                            ?? $order->user->name
                            ?? 'Pelanggan' }}
                    </div>

                    <div class="bp-detail-badges">
                        <span class="bp-meta-tag">Meja: {{ $order->meja->nomor_meja ?? '-' }}</span>
                        <span class="bp-meta-tag">{{ $order->payment_method ?? '-' }}</span>
                    </div>

                    <div class="bp-menu-list">
                        @forelse($order->details as $detail)
                            <div class="bp-menu-row">
                                <span>
                                    {{ $detail->product->name ?? 'Menu' }}
                                    × {{ $detail->quantity }}
                                </span>

                                <span>
                                    Rp{{ number_format(
                                        (float) ($detail->subtotal
                                        ?? (($detail->price ?? 0) * $detail->quantity)),
                                        0,
                                        ',',
                                        '.'
                                    ) }}
                                </span>
                            </div>
                        @empty
                            <div class="bp-detail">
                                Detail menu tidak tersedia.
                            </div>
                        @endforelse
                    </div>

                    <div class="bp-total">
                        <span>Total pembayaran</span>
                        <strong>
                            Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}
                        </strong>
                    </div>

                    @if($order->status !== 'Selesai'
                        && $order->status !== 'Dibatalkan')

                        <div class="bp-actions">

                            @if($order->payment_status !== 'Paid')
                                <form action="{{ route('admin.orders.confirmPayment', $order->id) }}"
                                      method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                            class="bp-button bp-button-success">
                                        ✓ Konfirmasi
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('admin.orders.finish', $order->id) }}"
                                      method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                            class="bp-button bp-button-primary">
                                        Selesaikan
                                    </button>
                                </form>
                            @endif

                            <form action="{{ route('admin.orders.cancel', $order->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">
                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                        class="bp-button bp-button-danger">
                                    Batalkan
                                </button>
                            </form>

                        </div>
                    @endif

                </article>
            @empty
                <div class="bp-empty">
                    <div class="bp-empty-icon">☕</div>
                    <strong>Belum ada pesanan.</strong>
                    <p>Pesanan pelanggan akan muncul di halaman ini.</p>
                </div>
            @endforelse

        </div>

    {{-- DASHBOARD ADMIN --}}
    @elseif($role === 'admin')

        <div class="bp-stats">
            <div class="bp-stat">
                <div class="bp-stat-top">
                    <div class="bp-stat-label">Total Produk</div>
                    <div class="bp-stat-icon" aria-hidden="true">☕</div>
                </div>
                <div class="bp-stat-value">
                    {{ number_format($totalProducts) }}
                </div>
                <div class="bp-stat-hint">Menu terdaftar di katalog</div>
            </div>

            <div class="bp-stat">
                <div class="bp-stat-top">
                    <div class="bp-stat-label">Kategori</div>
                    <div class="bp-stat-icon" aria-hidden="true">▦</div>
                </div>
                <div class="bp-stat-value">
                    {{ number_format($totalCategories) }}
                </div>
                <div class="bp-stat-hint">Kelompok menu tersedia</div>
            </div>

            <div class="bp-stat">
                <div class="bp-stat-top">
                    <div class="bp-stat-label">Total Pesanan</div>
                    <div class="bp-stat-icon" aria-hidden="true">🧾</div>
                </div>
                <div class="bp-stat-value">
                    {{ number_format($totalOrders) }}
                </div>
                <div class="bp-stat-hint">
                    {{ number_format($pendingOrdersCount) }} menunggu pembayaran
                </div>
            </div>

            <div class="bp-stat">
                <div class="bp-stat-top">
                    <div class="bp-stat-label">Pendapatan</div>
                    <div class="bp-stat-icon" aria-hidden="true">Rp</div>
                </div>
                <div class="bp-stat-value money">
                    Rp{{ number_format($totalRevenue, 0, ',', '.') }}
                </div>
                <div class="bp-stat-hint">Transaksi lunas (Paid)</div>
            </div>
        </div>

        <div class="bp-section-heading">
            <div>
                <h2>Menu Pengelolaan</h2>
                <p>Pilih bagian yang ingin kamu kelola.</p>
            </div>
        </div>

        <div class="bp-management-grid">

            <a href="{{ route('admin.products.index') }}"
               class="bp-management-card">
                <div class="bp-management-icon" aria-hidden="true">☕</div>
                <h3>Data Produk</h3>
                <p>Kelola daftar menu, harga, stok, dan informasi produk BrewPoint.</p>
                <span class="bp-button bp-button-outline">
                    Kelola Produk →
                </span>
            </a>

            @if(Route::has('admin.customers.index'))
                <a href="{{ route('admin.customers.index') }}"
                   class="bp-management-card">
                    <div class="bp-management-icon" aria-hidden="true">♙</div>
                    <h3>Data Customers</h3>
                    <p>Kelola data pelanggan terdaftar, kontak, dan riwayat informasi pelanggan.</p>
                    <span class="bp-button bp-button-outline">
                        Kelola Pelanggan →
                    </span>
                </a>
            @endif

            <a href="{{ route('admin.orders.index') }}"
               class="bp-management-card">
                <div class="bp-management-icon" aria-hidden="true">🧾</div>
                <h3>Pesanan</h3>
                <p>Lihat data pesanan pelanggan dan pantau proses pemesanan.</p>
                <span class="bp-button bp-button-outline">
                    Kelola Pesanan →
                </span>
            </a>

            @if(Route::has('admin.reports.index'))
                <a href="{{ route('admin.reports.index') }}"
                   class="bp-management-card">
                    <div class="bp-management-icon" aria-hidden="true">📊</div>
                    <h3>Laporan Penjualan</h3>
                    <p>Lihat ringkasan penjualan dan pendapatan dari transaksi.</p>
                    <span class="bp-button bp-button-outline">
                        Buka Laporan →
                    </span>
                </a>
            @endif

        </div>

        <section class="bp-insight-panel">
            <div class="bp-insight-header">
                <div>
                    <h3>Aktivitas Pesanan Terbaru</h3>
                    <span>Ringkasan {{ $orders->take(5)->count() }} pesanan terbaru</span>
                </div>
                <a href="{{ route('admin.orders.index') }}" class="bp-button bp-button-outline">
                    Lihat Semua →
                </a>
            </div>

            <div class="bp-mini-table-wrap">
                <table class="bp-mini-table">
                    <thead>
                        <tr>
                            <th>Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Meja</th>
                            <th>Pembayaran</th>
                            <th>Status</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders->take(5) as $order)
                            @php
                                $payBadge = $order->payment_status === 'Paid'
                                    ? 'bp-paid'
                                    : ($order->payment_status === 'Failed' ? 'bp-cancelled' : 'bp-pending');
                            @endphp
                            <tr>
                                <td><strong>#{{ $order->id }}</strong></td>
                                <td>{{ $order->customer->name ?? $order->user->name ?? 'Pelanggan' }}</td>
                                <td>{{ $order->meja->nomor_meja ?? '-' }}</td>
                                <td>
                                    <span class="bp-status {{ $payBadge }}">
                                        {{ $order->payment_status ?? 'Pending' }}
                                    </span>
                                </td>
                                <td>{{ $order->status ?? 'Diproses' }}</td>
                                <td><strong>Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}</strong></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align:center; color:#887c73; padding:22px;">
                                    Belum ada pesanan tercatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <div class="bp-dashboard-note">
            <strong>Informasi:</strong>
            Gunakan menu di sidebar kiri untuk berpindah halaman.
            Data produk dan pesanan yang sudah tersimpan tetap digunakan.
        </div>

    {{-- DASHBOARD PEMILIK --}}
    @elseif($role === 'pemilik')

        <div class="bp-stats">
            <div class="bp-stat">
                <div class="bp-stat-top">
                    <div class="bp-stat-label">Pendapatan</div>
                    <div class="bp-stat-icon" aria-hidden="true">Rp</div>
                </div>
                <div class="bp-stat-value money">
                    Rp{{ number_format($totalRevenue, 0, ',', '.') }}
                </div>
                <div class="bp-stat-hint">Akumulasi pembayaran berstatus Paid</div>
            </div>

            <div class="bp-stat">
                <div class="bp-stat-top">
                    <div class="bp-stat-label">Total Pesanan</div>
                    <div class="bp-stat-icon" aria-hidden="true">🧾</div>
                </div>
                <div class="bp-stat-value">
                    {{ number_format($totalOrders) }}
                </div>
                <div class="bp-stat-hint">{{ number_format($completedOrdersCount) }} pesanan selesai</div>
            </div>

            <div class="bp-stat">
                <div class="bp-stat-top">
                    <div class="bp-stat-label">Total Produk</div>
                    <div class="bp-stat-icon" aria-hidden="true">☕</div>
                </div>
                <div class="bp-stat-value">
                    {{ number_format($totalProducts) }}
                </div>
                <div class="bp-stat-hint">Varian menu aktif &amp; katalog</div>
            </div>

            <div class="bp-stat">
                <div class="bp-stat-top">
                    <div class="bp-stat-label">Kategori</div>
                    <div class="bp-stat-icon" aria-hidden="true">▦</div>
                </div>
                <div class="bp-stat-value">
                    {{ number_format($totalCategories) }}
                </div>
                <div class="bp-stat-hint">Kategori menu BrewPoint</div>
            </div>
        </div>

        <div class="bp-queue-strip">
            <span class="bp-queue-chip pending">Menunggu Konfirmasi: {{ number_format($pendingOrdersCount) }}</span>
            <span class="bp-queue-chip processing">Sedang Diproses (Paid): {{ number_format($paidOrdersCount) }}</span>
            <span class="bp-queue-chip done">Selesai: {{ number_format($completedOrdersCount) }}</span>
        </div>

        <div class="bp-section-heading">
            <div>
                <h2>Menu Pemilik</h2>
                <p>Pantau perkembangan usaha BrewPoint.</p>
            </div>
        </div>

        <div class="bp-management-grid">

            @if(Route::has('admin.reports.index'))
                <a href="{{ route('admin.reports.index') }}"
                   class="bp-management-card">
                    <div class="bp-management-icon" aria-hidden="true">📊</div>
                    <h3>Laporan Penjualan</h3>
                    <p>Lihat transaksi dan pendapatan untuk membantu memantau usaha.</p>
                    <span class="bp-button bp-button-outline">
                        Buka Laporan →
                    </span>
                </a>
            @endif

            <a href="{{ route('home') }}"
               class="bp-management-card">
                <div class="bp-management-icon" aria-hidden="true">⌂</div>
                <h3>Etalase BrewPoint</h3>
                <p>Tinjau tampilan halaman utama dan daftar menu yang dilihat pelanggan.</p>
                <span class="bp-button bp-button-outline">
                    Lihat Halaman Utama →
                </span>
            </a>

        </div>

        <section class="bp-insight-panel">
            <div class="bp-insight-header">
                <div>
                    <h3>Transaksi Terbaru</h3>
                    <span>Pantauan cepat transaksi pelanggan BrewPoint</span>
                </div>
                @if(Route::has('admin.reports.index'))
                    <a href="{{ route('admin.reports.index') }}" class="bp-button bp-button-outline">
                        Detail Laporan →
                    </a>
                @endif
            </div>

            <div class="bp-mini-table-wrap">
                <table class="bp-mini-table">
                    <thead>
                        <tr>
                            <th>ID Pesanan</th>
                            <th>Tanggal</th>
                            <th>Pelanggan</th>
                            <th>Metode</th>
                            <th>Status Bayar</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders->take(5) as $order)
                            @php
                                $payBadge = $order->payment_status === 'Paid'
                                    ? 'bp-paid'
                                    : ($order->payment_status === 'Failed' ? 'bp-cancelled' : 'bp-pending');
                            @endphp
                            <tr>
                                <td><strong>#{{ $order->id }}</strong></td>
                                <td>
                                    {{ $order->order_date
                                        ? \Illuminate\Support\Carbon::parse($order->order_date)->format('d/m/Y H:i')
                                        : '-' }}
                                </td>
                                <td>{{ $order->customer->name ?? $order->user->name ?? 'Pelanggan' }}</td>
                                <td>{{ $order->payment_method ?? '-' }}</td>
                                <td>
                                    <span class="bp-status {{ $payBadge }}">
                                        {{ $order->payment_status ?? 'Pending' }}
                                    </span>
                                </td>
                                <td><strong>Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}</strong></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align:center; color:#887c73; padding:22px;">
                                    Belum ada transaksi tercatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <div class="bp-dashboard-note">
            <strong>Ringkasan usaha:</strong>
            Total pendapatan di atas dihitung dari pesanan dengan status pembayaran
            <strong>Paid</strong>. Untuk laporan lebih lengkap, buka menu Laporan
            Penjualan di sidebar.
        </div>

    @endif

</div>

@endsection
