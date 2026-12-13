@extends('layouts.app')

@section('title', 'Laporan Penjualan')

@section('page-title', 'Laporan Penjualan')

@section('page-subtitle', 'Pantau penjualan dan perkembangan BrewPoint')

@push('styles')

<style>

    .report-page {
        width: 100%;
    }

    /* =========================
       HEADER
    ========================= */

    .report-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 25px;
    }

    .report-title h1 {
        margin: 0 0 6px;
        color: #38251b;
        font-family: 'Playfair Display', serif;
        font-size: 30px;
    }

    .report-title p {
        margin: 0;
        color: #887c73;
        font-size: 13px;
    }

    .report-date {
        padding: 10px 14px;
        border-radius: 10px;
        background: #faf4ed;
        color: #6f4e37;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }


    /* =========================
       FILTER PERIODE
    ========================= */

    .period-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 22px;
        padding: 8px;
        background: white;
        border: 1px solid #eee4da;
        border-radius: 14px;
        box-shadow: 0 8px 28px rgba(56, 37, 27, .05);
    }

    .period-label {
        padding: 0 12px;
        color: #77675b;
        font-size: 12px;
        font-weight: 700;
    }

    .period-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }

    .period-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 9px 16px;
        border-radius: 9px;
        color: #6f4e37;
        background: transparent;
        font-size: 12px;
        font-weight: 700;
        transition: .2s ease;
    }

    .period-button:hover {
        background: #f8f0e8;
    }

    .period-button.active {
        background: #6f4e37;
        color: white;
    }


    /* =========================
       CARDS
    ========================= */

    .report-cards {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 25px;
    }

    .report-card {
        position: relative;
        overflow: hidden;
        padding: 22px;
        background: white;
        border: 1px solid #eee4da;
        border-radius: 17px;
        box-shadow: 0 8px 28px rgba(56, 37, 27, .05);
    }

    .report-card::after {
        content: "";
        position: absolute;
        width: 70px;
        height: 70px;
        right: -25px;
        bottom: -25px;
        border-radius: 50%;
        background: #f8eee5;
    }

    .report-card-label {
        margin-bottom: 9px;
        color: #887c73;
        font-size: 12px;
        font-weight: 600;
    }

    .report-card-value {
        color: #38251b;
        font-size: 25px;
        font-weight: 700;
    }

    .report-card-small {
        margin-top: 5px;
        color: #a18f82;
        font-size: 11px;
    }

    .report-card-icon {
        position: absolute;
        top: 17px;
        right: 18px;
        z-index: 1;
        font-size: 23px;
    }


    /* =========================
       GRID UTAMA
    ========================= */

    .report-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.5fr) minmax(300px, .8fr);
        gap: 22px;
        margin-bottom: 22px;
    }

    .report-panel {
        background: white;
        border: 1px solid #eee4da;
        border-radius: 18px;
        box-shadow: 0 8px 28px rgba(56, 37, 27, .05);
        overflow: hidden;
    }

    .report-panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 20px 22px;
        border-bottom: 1px solid #f0e8e0;
    }

    .report-panel-header h2 {
        margin: 0;
        color: #38251b;
        font-family: 'Playfair Display', serif;
        font-size: 19px;
    }

    .report-panel-header span {
        color: #9a8b80;
        font-size: 11px;
    }

    .report-panel-body {
        padding: 20px 22px;
    }


    /* =========================
       GRAFIK SEDERHANA
    ========================= */

    .chart-area {
        display: flex;
        align-items: flex-end;
        gap: 12px;
        height: 250px;
        padding-top: 15px;
    }

    .chart-column {
        flex: 1;
        min-width: 35px;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        align-items: center;
        gap: 7px;
    }

    .chart-value {
        color: #6f4e37;
        font-size: 9px;
        font-weight: 700;
        white-space: nowrap;
    }

    .chart-bar-wrapper {
        width: 100%;
        height: 180px;
        display: flex;
        align-items: flex-end;
        justify-content: center;
    }

    .chart-bar {
        width: min(42px, 75%);
        min-height: 4px;
        border-radius: 8px 8px 3px 3px;
        background: #6f4e37;
        transition: .2s ease;
    }

    .chart-bar:hover {
        background: #38251b;
    }

    .chart-label {
        color: #887c73;
        font-size: 10px;
        font-weight: 600;
    }


    /* =========================
       TABEL PENJUALAN
    ========================= */

    .sales-table {
        width: 100%;
        border-collapse: collapse;
    }

    .sales-table th {
        padding: 12px 14px;
        background: #faf6f1;
        color: #77675b;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .3px;
    }

    .sales-table td {
        padding: 13px 14px;
        border-bottom: 1px solid #f1eae4;
        color: #493a31;
        font-size: 12px;
    }

    .sales-table tr:last-child td {
        border-bottom: 0;
    }

    .sales-table .amount {
        color: #6f4e37;
        font-weight: 700;
    }


    /* =========================
       PRODUK TERLARIS
    ========================= */

    .top-product {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 13px 0;
        border-bottom: 1px solid #f1eae4;
    }

    .top-product:last-child {
        border-bottom: 0;
    }

    .product-rank {
        width: 30px;
        height: 30px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        background: #f4e8dc;
        color: #6f4e37;
        font-size: 12px;
        font-weight: 700;
    }

    .product-info {
        min-width: 0;
        flex: 1;
    }

    .product-info strong {
        display: block;
        margin-bottom: 2px;
        color: #493023;
        font-size: 12px;
    }

    .product-info span {
        color: #9a8b80;
        font-size: 10px;
    }

    .product-total {
        color: #6f4e37;
        font-size: 11px;
        font-weight: 700;
        text-align: right;
    }


    /* =========================
       PEMBAYARAN
    ========================= */

    .payment-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 14px 0;
        border-bottom: 1px solid #f1eae4;
    }

    .payment-row:last-child {
        border-bottom: 0;
    }

    .payment-name {
        color: #493023;
        font-size: 12px;
        font-weight: 700;
    }

    .payment-orders {
        margin-top: 3px;
        color: #9a8b80;
        font-size: 10px;
    }

    .payment-total {
        color: #6f4e37;
        font-size: 12px;
        font-weight: 700;
    }


    /* =========================
       KOSONG
    ========================= */

    .empty-report {
        padding: 40px 20px;
        text-align: center;
        color: #9a8b80;
    }

    .empty-report-icon {
        margin-bottom: 10px;
        font-size: 42px;
    }

    .empty-report strong {
        display: block;
        margin-bottom: 5px;
        color: #493023;
        font-size: 14px;
    }

    .empty-report p {
        margin: 0;
        font-size: 12px;
    }


    /* =========================
       RESPONSIVE
    ========================= */

    @media (max-width: 1100px) {

        .report-cards {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .report-grid {
            grid-template-columns: 1fr;
        }

    }


    @media (max-width: 700px) {

        .report-header {
            flex-direction: column;
        }

        .period-card {
            flex-direction: column;
            align-items: stretch;
            padding: 12px;
        }

        .period-buttons {
            width: 100%;
        }

        .period-button {
            flex: 1;
        }

        .report-cards {
            grid-template-columns: 1fr;
        }

        .chart-area {
            gap: 5px;
        }

        .chart-value {
            font-size: 8px;
        }

        .sales-table {
            min-width: 550px;
        }

        .report-panel-body {
            overflow-x: auto;
        }

    }

</style>

@endpush


@section('content')

<div class="report-page">


    {{-- =========================
         HEADER
    ========================= --}}

    <div class="report-header">

        <div class="report-title">

            <h1>
                Laporan Penjualan
            </h1>

            <p>
                Ringkasan penjualan BrewPoint berdasarkan periode.
            </p>

        </div>

        <div class="report-date">

            {{ $startDate->translatedFormat('d M Y') }}

            @if($startDate->format('Y-m-d') !== $endDate->format('Y-m-d'))

                -
                {{ $endDate->translatedFormat('d M Y') }}

            @endif

        </div>

    </div>


    {{-- =========================
         FILTER
    ========================= --}}

    <div class="period-card">

        <div class="period-label">
            Periode Laporan
        </div>

        <div class="period-buttons">

            <a
                href="{{ route('admin.reports.index', ['period' => 'today']) }}"
                class="period-button {{ $period === 'today' ? 'active' : '' }}"
            >
                Hari Ini
            </a>

            <a
                href="{{ route('admin.reports.index', ['period' => 'week']) }}"
                class="period-button {{ $period === 'week' ? 'active' : '' }}"
            >
                Minggu
            </a>

            <a
                href="{{ route('admin.reports.index', ['period' => 'month']) }}"
                class="period-button {{ $period === 'month' ? 'active' : '' }}"
            >
                Bulan
            </a>

            <a
                href="{{ route('admin.reports.index', ['period' => 'year']) }}"
                class="period-button {{ $period === 'year' ? 'active' : '' }}"
            >
                Tahun
            </a>

        </div>

    </div>


    {{-- =========================
         RINGKASAN
    ========================= --}}

    <div class="report-cards">


        {{-- PENDAPATAN --}}

        <div class="report-card">

            <div class="report-card-icon">
                💰
            </div>

            <div class="report-card-label">
                Pendapatan
            </div>

            <div class="report-card-value">
                Rp{{ number_format($totalRevenue, 0, ',', '.') }}
            </div>

            <div class="report-card-small">
                {{ $periodLabel }}
            </div>

        </div>


        {{-- PESANAN --}}

        <div class="report-card">

            <div class="report-card-icon">
                📋
            </div>

            <div class="report-card-label">
                Total Pesanan
            </div>

            <div class="report-card-value">
                {{ number_format($totalOrders) }}
            </div>

            <div class="report-card-small">
                transaksi dibayar
            </div>

        </div>


        {{-- ITEM --}}

        <div class="report-card">

            <div class="report-card-icon">
                ☕
            </div>

            <div class="report-card-label">
                Menu Terjual
            </div>

            <div class="report-card-value">
                {{ number_format($totalItems) }}
            </div>

            <div class="report-card-small">
                total item
            </div>

        </div>


        {{-- SELESAI --}}

        <div class="report-card">

            <div class="report-card-icon">
                ✓
            </div>

            <div class="report-card-label">
                Pesanan Selesai
            </div>

            <div class="report-card-value">
                {{ number_format($completedOrders) }}
            </div>

            <div class="report-card-small">
                pesanan selesai
            </div>

        </div>

    </div>


    {{-- =========================
         GRAFIK + MENU TERLARIS
    ========================= --}}

    <div class="report-grid">


        {{-- GRAFIK --}}

        <div class="report-panel">

            <div class="report-panel-header">

                <h2>
                    Grafik Penjualan
                </h2>

                <span>
                    {{ $periodLabel }}
                </span>

            </div>

            <div class="report-panel-body">

                @if($dailySales->count())

                    <div class="chart-area">

                        @foreach($dailySales as $sale)

                            @php

                                $percentage = $maxRevenue > 0
                                    ? ($sale->total_revenue / $maxRevenue) * 100
                                    : 0;

                            @endphp

                            <div class="chart-column">

                                <div class="chart-value">

                                    Rp{{ number_format(
                                        $sale->total_revenue,
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                </div>

                                <div class="chart-bar-wrapper">

                                    <div
                                        class="chart-bar"
                                        style="
                                            height: {{ max($percentage, 3) }}%;
                                        "
                                        title="Rp{{ number_format(
                                            $sale->total_revenue,
                                            0,
                                            ',',
                                            '.'
                                        ) }}"
                                    ></div>

                                </div>

                                <div class="chart-label">

                                    {{ Carbon\Carbon::parse($sale->sale_date)->format('d M') }}

                                </div>

                            </div>

                        @endforeach

                    </div>

                @else

                    <div class="empty-report">

                        <div class="empty-report-icon">
                            📊
                        </div>

                        <strong>
                            Belum ada penjualan
                        </strong>

                        <p>
                            Belum ada transaksi yang dibayar pada periode ini.
                        </p>

                    </div>

                @endif

            </div>

        </div>


        {{-- MENU TERLARIS --}}

        <div class="report-panel">

            <div class="report-panel-header">

                <h2>
                    Menu Terlaris
                </h2>

                <span>
                    Top 5
                </span>

            </div>

            <div class="report-panel-body">

                @if($topProducts->count())

                    @foreach($topProducts as $index => $product)

                        <div class="top-product">

                            <div class="product-rank">
                                {{ $index + 1 }}
                            </div>

                            <div class="product-info">

                                <strong>
                                    {{ $product->name }}
                                </strong>

                                <span>
                                    {{ number_format(
                                        $product->total_quantity
                                    ) }}
                                    terjual
                                </span>

                            </div>

                            <div class="product-total">

                                Rp{{ number_format(
                                    $product->total_sales,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </div>

                        </div>

                    @endforeach

                @else

                    <div class="empty-report">

                        <div class="empty-report-icon">
                            ☕
                        </div>

                        <strong>
                            Belum ada menu terjual
                        </strong>

                        <p>
                            Data menu terlaris akan muncul setelah ada transaksi.
                        </p>

                    </div>

                @endif

            </div>

        </div>

    </div>


    {{-- =========================
         DETAIL PENJUALAN
    ========================= --}}

    <div class="report-panel" style="margin-bottom:22px;">

        <div class="report-panel-header">

            <h2>
                Detail Penjualan
            </h2>

            <span>
                {{ $periodLabel }}
            </span>

        </div>

        <div class="report-panel-body">

            @if($dailySales->count())

                <div style="overflow-x:auto;">

                    <table class="sales-table">

                        <thead>

                            <tr>

                                <th>
                                    Tanggal
                                </th>

                                <th>
                                    Jumlah Pesanan
                                </th>

                                <th>
                                    Pendapatan
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            @foreach($dailySales as $sale)

                                <tr>

                                    <td>

                                        {{ Carbon\Carbon::parse(
                                            $sale->sale_date
                                        )->translatedFormat('d F Y') }}

                                    </td>

                                    <td>

                                        {{ number_format(
                                            $sale->total_orders
                                        ) }}

                                        pesanan

                                    </td>

                                    <td class="amount">

                                        Rp{{ number_format(
                                            $sale->total_revenue,
                                            0,
                                            ',',
                                            '.'
                                        ) }}

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="empty-report">

                    <div class="empty-report-icon">
                        📋
                    </div>

                    <strong>
                        Belum ada data penjualan
                    </strong>

                    <p>
                        Data penjualan akan muncul ketika ada transaksi yang sudah dibayar.
                    </p>

                </div>

            @endif

        </div>

    </div>


    {{-- =========================
         METODE PEMBAYARAN
    ========================= --}}

    <div class="report-panel">

        <div class="report-panel-header">

            <h2>
                Ringkasan Pembayaran
            </h2>

            <span>
                {{ $periodLabel }}
            </span>

        </div>

        <div class="report-panel-body">

            @if($paymentSummary->count())

                @foreach($paymentSummary as $payment)

                    <div class="payment-row">

                        <div>

                            <div class="payment-name">
                                {{ $payment->payment_method }}
                            </div>

                            <div class="payment-orders">

                                {{ number_format(
                                    $payment->total_orders
                                ) }}
                                pesanan

                            </div>

                        </div>

                        <div class="payment-total">

                            Rp{{ number_format(
                                $payment->total_revenue,
                                0,
                                ',',
                                '.'
                            ) }}

                        </div>

                    </div>

                @endforeach

            @else

                <div class="empty-report">

                    <div class="empty-report-icon">
                        💳
                    </div>

                    <strong>
                        Belum ada pembayaran
                    </strong>

                    <p>
                        Belum ada pembayaran pada periode ini.
                    </p>

                </div>

            @endif

        </div>

    </div>


</div>

@endsection