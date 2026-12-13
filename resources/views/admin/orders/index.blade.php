
@extends('layouts.app')

@section('title', auth()->user()->role === 'pelanggan' ? 'Pesanan Saya' : 'Pesanan Masuk')

@section('content')

@php
    $role = auth()->user()->role;
    $isCustomer = $role === 'pelanggan';
    $isAdmin = $role === 'admin';
    $isCashier = $role === 'kasir';
    $isStaff = $isAdmin || $isCashier;
@endphp

<style>
    .orders-page {
        --coffee: #493023;
        --coffee-light: #76543d;
        --muted: #887b70;
        --line: #eee5dc;
        --surface: #fff;
        color: var(--coffee);
    }

    .orders-hero {
        position: relative;
        overflow: hidden;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        padding: 32px;
        margin-bottom: 25px;
        border-radius: 20px;
        color: #fff;
        background: linear-gradient(120deg, #302018, #684832);
    }

    .orders-hero::after {
        content: "";
        position: absolute;
        width: 190px;
        height: 190px;
        right: 35px;
        top: -90px;
        border: 1px solid rgba(255,255,255,.13);
        border-radius: 50%;
        box-shadow: 0 0 0 25px rgba(255,255,255,.035),
                    0 0 0 50px rgba(255,255,255,.025);
    }

    .orders-hero-content {
        position: relative;
        z-index: 1;
    }

    .orders-eyebrow {
        display: block;
        margin-bottom: 8px;
        color: #d9c2ad;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .orders-hero h1 {
        margin: 0 0 8px;
        color: #fff;
        font-family: 'Playfair Display', serif;
        font-size: clamp(25px, 4vw, 34px);
    }

    .orders-hero p {
        margin: 0;
        color: #e4d7cb;
        font-size: 14px;
    }

    .orders-hero-mark {
        position: relative;
        z-index: 1;
        display: grid;
        place-items: center;
        width: 65px;
        height: 65px;
        flex: 0 0 65px;
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 18px;
        background: rgba(255,255,255,.09);
        font-size: 28px;
    }

    .orders-list {
        display: grid;
        gap: 18px;
    }

    .order-card {
        overflow: hidden;
        padding: 23px;
        border: 1px solid var(--line);
        border-radius: 17px;
        background: var(--surface);
        box-shadow: 0 5px 20px rgba(56,37,27,.035);
    }

    .order-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 18px;
        padding-bottom: 18px;
        border-bottom: 1px solid var(--line);
    }

    .order-number {
        margin-bottom: 5px;
        color: var(--muted);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.3px;
    }

    .order-id {
        display: block;
        color: var(--coffee);
        font-size: 22px;
        font-weight: 800;
    }

    .order-date {
        margin-top: 5px;
        color: var(--muted);
        font-size: 12px;
    }

    .order-customer {
        margin-top: 9px;
        color: var(--muted);
        font-size: 13px;
    }

    .order-customer strong {
        color: var(--coffee);
    }

    .order-statuses {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 7px;
    }

    .order-badge {
        display: inline-flex;
        align-items: center;
        padding: 7px 11px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .badge-pending {
        color: #93610e;
        background: #fff3d9;
    }

    .badge-paid,
    .badge-finished {
        color: #247447;
        background: #e8f6ed;
    }

    .badge-process {
        color: #704b9b;
        background: #f1eafa;
    }

    .badge-cancelled {
        color: #a73535;
        background: #fff0ee;
    }

    .order-info {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
        margin: 19px 0 22px;
    }

    .info-box {
        padding: 13px;
        border: 1px solid #f0e9e2;
        border-radius: 11px;
        background: #fcfaf7;
    }

    .info-label {
        display: block;
        margin-bottom: 6px;
        color: var(--muted);
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    .info-value {
        display: block;
        color: var(--coffee);
        font-size: 13px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .order-items-title {
        margin: 0 0 8px;
        color: var(--coffee);
        font-family: 'Playfair Display', serif;
        font-size: 18px;
    }

    .order-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 13px 0;
        border-bottom: 1px solid #f3ede7;
    }

    .order-item:last-child {
        border-bottom: 0;
    }

    .item-name {
        color: var(--coffee);
        font-size: 13px;
        font-weight: 800;
    }

    .item-detail {
        margin-top: 4px;
        color: var(--muted);
        font-size: 11px;
    }

    .item-price {
        color: var(--coffee-light);
        font-size: 13px;
        font-weight: 800;
        white-space: nowrap;
    }

    .order-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-top: 13px;
        padding: 16px;
        border-radius: 12px;
        background: #f8f3ed;
    }

    .order-total span {
        color: #76675c;
        font-size: 12px;
        font-weight: 700;
    }

    .order-total strong {
        color: var(--coffee-light);
        font-size: 20px;
    }

    .payment-note {
        margin-top: 16px;
        padding: 14px 16px;
        border: 1px solid #f0dfba;
        border-radius: 11px;
        background: #fff9ec;
        color: #805d1c;
        font-size: 12px;
        line-height: 1.7;
    }

    .payment-note.success {
        border-color: #ccebd8;
        background: #edf8f0;
        color: #287a50;
    }

    .payment-note.cancelled {
        border-color: #f3d0cb;
        background: #fff0ee;
        color: #a73535;
    }

    .order-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 9px;
        margin-top: 18px;
        padding-top: 17px;
        border-top: 1px solid var(--line);
    }

    .order-actions form {
        margin: 0;
    }

    .order-actions .btn {
        min-height: 38px;
        padding: 9px 13px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 800;
    }

    .btn-cetak-struk {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 38px;
        padding: 9px 15px;
        border-radius: 8px;
        background: #287a50;
        color: #fff;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
    }

    .btn-cetak-struk:hover {
        background: #1e603d;
        color: #fff;
    }

    .empty-orders {
        padding: 55px 20px;
        border: 1px dashed #dfcbbb;
        border-radius: 17px;
        background: #fff;
        text-align: center;
    }

    .empty-orders-icon {
        display: grid;
        place-items: center;
        width: 66px;
        height: 66px;
        margin: 0 auto 16px;
        border-radius: 20px;
        background: #f7f0e8;
        font-size: 30px;
    }

    .empty-orders h2 {
        margin: 0 0 8px;
        color: var(--coffee);
        font-family: 'Playfair Display', serif;
        font-size: 23px;
    }

    .empty-orders p {
        margin: 0 0 20px;
        color: var(--muted);
        font-size: 13px;
    }

    @media (max-width: 650px) {
        .orders-hero {
            padding: 24px 20px;
        }

        .orders-hero-mark {
            width: 48px;
            height: 48px;
            flex-basis: 48px;
            border-radius: 13px;
            font-size: 22px;
        }

        .order-card {
            padding: 17px;
        }

        .order-top {
            flex-direction: column;
        }

        .order-statuses {
            justify-content: flex-start;
        }

        .order-info {
            grid-template-columns: 1fr 1fr;
        }

        .order-total strong {
            font-size: 17px;
        }

        .order-actions {
            align-items: stretch;
        }

        .order-actions form,
        .order-actions form button,
        .order-actions > a {
            flex: 1 1 100%;
            width: 100%;
        }
    }

    @media (max-width: 380px) {
        .order-info {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="orders-page">

    <section class="orders-hero">
        <div class="orders-hero-content">
            <span class="orders-eyebrow">BrewPoint · Order Management</span>

            <h1>{{ $isCustomer ? 'Pesanan Saya' : 'Pesanan Masuk' }}</h1>

            <p>
                @if($isCustomer)
                    Pantau pesanan dan status pembayaran Anda.
                @else
                    Kelola pesanan pelanggan dan perbarui status transaksi.
                @endif
            </p>
        </div>

        <div class="orders-hero-mark">☕</div>
    </section>

    @if(isset($orders) && $orders->count() > 0)

        <div class="orders-list">

            @foreach($orders as $order)

                @php
                    $paymentStatus = trim((string) ($order->payment_status ?? 'Pending'));
                    $orderStatus = trim((string) ($order->status ?? 'Diproses'));

                    $total = $order->total_amount
                        ?? $order->amount
                        ?? $order->total
                        ?? 0;

                    $paymentLower = strtolower($paymentStatus);
                    $statusLower = strtolower($orderStatus);

                    $isPaid = $paymentLower === 'paid';

                    $isCancelled = in_array($statusLower, [
                        'dibatalkan', 'cancelled', 'canceled'
                    ]);

                    $isFinished = in_array($statusLower, [
                        'selesai', 'completed'
                    ]);

                    $paymentClass = $isPaid ? 'badge-paid' : 'badge-pending';

                    if ($isFinished) {
                        $statusClass = 'badge-finished';
                    } elseif ($isCancelled) {
                        $statusClass = 'badge-cancelled';
                    } else {
                        $statusClass = 'badge-process';
                    }
                @endphp

                <article class="order-card">

                    <div class="order-top">
                        <div>
                            <div class="order-number">NOMOR PESANAN</div>

                            <strong class="order-id">#{{ $order->id }}</strong>

                            <div class="order-date">
                                {{ $order->created_at
                                    ? $order->created_at->format('d M Y, H:i')
                                    : '-' }}
                            </div>

                            @if($isStaff)
                                <div class="order-customer">
                                    Pelanggan:
                                    <strong>
                                        {{ $order->customer->name
                                            ?? $order->customer->nama
                                            ?? $order->user->name
                                            ?? 'Pelanggan' }}
                                    </strong>
                                </div>
                            @endif
                        </div>

                        <div class="order-statuses">
                            <span class="order-badge {{ $paymentClass }}">
                                Pembayaran: {{ $paymentStatus }}
                            </span>

                            <span class="order-badge {{ $statusClass }}">
                                {{ $orderStatus }}
                            </span>
                        </div>
                    </div>

                    <div class="order-info">
                        <div class="info-box">
                            <span class="info-label">Metode Pembayaran</span>
                            <span class="info-value">
                                {{ $order->payment_method ?? '-' }}
                            </span>
                        </div>

                        <div class="info-box">
                            <span class="info-label">Jumlah Item</span>
                            <span class="info-value">
                                {{ $order->details->sum('quantity') }} item
                            </span>
                        </div>

                        <div class="info-box">
                            <span class="info-label">Status Pesanan</span>
                            <span class="info-value">{{ $orderStatus }}</span>
                        </div>
                    </div>

                    <h2 class="order-items-title">Detail Pesanan</h2>

                    @forelse($order->details as $detail)

                        @php
                            $productName = $detail->product->name ?? 'Produk';
                            $quantity = $detail->quantity ?? 1;

                            $unitPrice = $detail->price
                                ?? $detail->price_at_order
                                ?? 0;

                            $subtotal = $detail->subtotal
                                ?? ($unitPrice * $quantity);
                        @endphp

                        <div class="order-item">
                            <div>
                                <div class="item-name">{{ $productName }}</div>

                                <div class="item-detail">
                                    {{ $quantity }} &times;
                                    Rp{{ number_format($unitPrice, 0, ',', '.') }}
                                </div>
                            </div>

                            <div class="item-price">
                                Rp{{ number_format($subtotal, 0, ',', '.') }}
                            </div>
                        </div>

                    @empty
                        <p class="item-detail">Detail item tidak tersedia.</p>
                    @endforelse

                    <div class="order-total">
                        <span>Total Pembayaran</span>
                        <strong>
                            Rp{{ number_format($total, 0, ',', '.') }}
                        </strong>
                    </div>

                    @if($isCustomer && !$isPaid && !$isCancelled)
                        <div class="payment-note">
                            <strong>Menunggu konfirmasi kasir</strong><br>
                            Pesanan Anda sudah tercatat. Status akan diperbarui
                            setelah pembayaran dikonfirmasi oleh kasir.
                        </div>

                    @elseif($isCustomer && $isPaid && !$isFinished && !$isCancelled)
                        <div class="payment-note success">
                            <strong>Pembayaran telah dikonfirmasi.</strong><br>
                            Pesanan Anda sedang diproses oleh BrewPoint.
                        </div>

                    @elseif($isCustomer && $isFinished)
                        <div class="payment-note success">
                            Pesanan telah selesai. Terima kasih telah memesan
                            di BrewPoint!
                        </div>

                    @elseif($isCustomer && $isCancelled)
                        <div class="payment-note cancelled">
                            Pesanan ini telah dibatalkan.
                        </div>
                    @endif

                    @if($isStaff && !$isCancelled && !$isFinished)

                        <div class="order-actions">

                            @if(!$isPaid && Route::has('admin.orders.confirmPayment'))
                                <form
                                    action="{{ route('admin.orders.confirmPayment', $order->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Konfirmasi bahwa pembayaran pesanan ini sudah diterima?')"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" class="btn btn-primary">
                                        Konfirmasi Pembayaran
                                    </button>
                                </form>
                            @endif

                            @if($isPaid && Route::has('admin.orders.finish'))
                                <form
                                    action="{{ route('admin.orders.finish', $order->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Tandai pesanan ini sebagai selesai?')"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" class="btn btn-primary">
                                        Selesaikan Pesanan
                                    </button>
                                </form>
                            @endif

                            @if(Route::has('admin.orders.cancel'))
                                <form
                                    action="{{ route('admin.orders.cancel', $order->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" class="btn btn-danger">
                                        Batalkan Pesanan
                                    </button>
                                </form>
                            @endif

                        </div>
                    @endif

                    @if(
                        auth()->check()
                        && auth()->user()->role === 'kasir'
                        && strtolower(trim((string) $order->payment_status)) === 'paid'
                        && strtolower(trim((string) $order->status)) !== 'dibatalkan'
                    )
                        <div class="order-actions">
                            <a
                                href="{{ route('admin.orders.receipt', ['order' => $order->id]) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn-cetak-struk"
                            >
                                Cetak Struk
                            </a>
                        </div>
                    @endif

                </article>

            @endforeach

        </div>

        @if(method_exists($orders, 'links'))
            <div style="margin-top:24px;">
                {{ $orders->links() }}
            </div>
        @endif

    @else

        <div class="empty-orders">
            <div class="empty-orders-icon">☕</div>

            <h2>
                {{ $isCustomer ? 'Belum Ada Pesanan' : 'Belum Ada Pesanan Masuk' }}
            </h2>

            <p>
                @if($isCustomer)
                    Pesanan yang Anda buat akan muncul di halaman ini.
                @else
                    Pesanan pelanggan akan muncul di sini setelah checkout.
                @endif
            </p>

            @if($isCustomer)
                <a href="{{ route('home') }}" class="btn btn-primary">
                    Lihat Menu
                </a>
            @endif
        </div>

    @endif

</div>

@endsection
