@extends('layouts.app')

@section('title', auth()->user()->role === 'pelanggan' ? 'Pesanan Saya' : 'Pesanan Masuk')

@section('content')

@php
    $role = auth()->user()->role;
    $isCustomer = $role === 'pelanggan';
    $isStaff = in_array($role, ['admin', 'kasir']);
@endphp

<style>
    .orders-header {
        background: linear-gradient(120deg, #38251b, #6f4e37);
        color: white;
        padding: 30px;
        border-radius: 20px;
        margin-bottom: 28px;
    }

    .orders-header h1 {
        font-family: 'Playfair Display', serif;
        font-size: 32px;
        margin: 0 0 8px;
    }

    .orders-header p {
        color: #eaded3;
        margin: 0;
        font-size: 14px;
    }

    .orders-list {
        display: grid;
        gap: 20px;
    }

    .order-card {
        background: white;
        border: 1px solid #eee4da;
        border-radius: 18px;
        padding: 24px;
        box-shadow: 0 6px 22px rgba(56,37,27,.04);
    }

    .order-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 15px;
        padding-bottom: 18px;
        border-bottom: 1px solid #f0e8e0;
        margin-bottom: 18px;
    }

    .order-number {
        font-size: 12px;
        color: #887c73;
        margin-bottom: 5px;
    }

    .order-date {
        font-size: 13px;
        color: #887c73;
    }

    .order-statuses {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 7px;
    }

    .order-badge {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700;
    }

    .badge-pending {
        color: #94620b;
        background: #fff2d6;
    }

    .badge-paid {
        color: #287a50;
        background: #e6f5eb;
    }

    .badge-process {
        color: #7650a2;
        background: #f0e8fa;
    }

    .badge-finished {
        color: #287a50;
        background: #e6f5eb;
    }

    .badge-cancelled {
        color: #a73535;
        background: #fff0ee;
    }

    .order-info {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 22px;
    }

    .info-label {
        display: block;
        font-size: 11px;
        color: #887c73;
        margin-bottom: 5px;
    }

    .info-value {
        font-size: 13px;
        font-weight: 700;
        color: #38251b;
        overflow-wrap: anywhere;
    }

    .order-items-title {
        font-family: 'Playfair Display', serif;
        font-size: 18px;
        margin: 0 0 12px;
        color: #38251b;
    }

    .order-item {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        padding: 12px 0;
        border-bottom: 1px solid #f5eee7;
        font-size: 13px;
    }

    .order-item:last-child {
        border-bottom: 0;
    }

    .item-name {
        font-weight: 600;
        color: #38251b;
    }

    .item-detail {
        color: #887c73;
        font-size: 12px;
        margin-top: 4px;
    }

    .item-price {
        white-space: nowrap;
        font-weight: 700;
        color: #6f4e37;
    }

    .order-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        background: #fbf7f1;
        border-radius: 12px;
        padding: 15px 17px;
        margin-top: 15px;
    }

    .order-total span {
        color: #6f6259;
        font-size: 13px;
    }

    .order-total strong {
        color: #6f4e37;
        font-size: 20px;
    }

    .order-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        margin-top: 20px;
        padding-top: 18px;
        border-top: 1px solid #f0e8e0;
    }

    .payment-note {
        background: #fff8e9;
        border: 1px solid #f2dfb5;
        color: #805d1c;
        padding: 14px 16px;
        border-radius: 12px;
        font-size: 13px;
        margin-top: 18px;
    }

    .empty-orders {
        background: white;
        border: 1px dashed #dfcbbb;
        border-radius: 18px;
        text-align: center;
        padding: 55px 20px;
    }

    .empty-orders .icon {
        font-size: 50px;
        margin-bottom: 12px;
    }

    .empty-orders h2 {
        font-family: 'Playfair Display', serif;
        color: #38251b;
        margin: 0 0 8px;
    }

    .empty-orders p {
        color: #887c73;
        font-size: 14px;
        margin-bottom: 20px;
    }

    @media (max-width: 650px) {
        .orders-header {
            padding: 24px 20px;
        }

        .orders-header h1 {
            font-size: 27px;
        }

        .order-card {
            padding: 18px;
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
    }
</style>

{{-- HEADER --}}
<section class="orders-header">
    <h1>
        {{ $isCustomer ? 'Pesanan Saya' : 'Pesanan Masuk' }}
    </h1>

    <p>
        @if($isCustomer)
            Pantau pesanan dan status pembayaran Anda di sini.
        @else
            Periksa pesanan pelanggan dan perbarui statusnya.
        @endif
    </p>
</section>

{{-- DAFTAR PESANAN --}}
@if(isset($orders) && $orders->count() > 0)

    <div class="orders-list">

        @foreach($orders as $order)

            @php
                $paymentStatus = $order->payment_status ?? 'Pending';
                $orderStatus = $order->status ?? 'Diproses';

                $total = $order->total_amount
                    ?? $order->amount
                    ?? $order->total
                    ?? 0;

                $paymentClass = strtolower($paymentStatus) === 'paid'
                    ? 'badge-paid'
                    : 'badge-pending';

                $statusLower = strtolower($orderStatus);

                if (in_array($statusLower, ['selesai', 'completed'])) {
                    $statusClass = 'badge-finished';
                } elseif (in_array($statusLower, ['dibatalkan', 'cancelled', 'canceled'])) {
                    $statusClass = 'badge-cancelled';
                } else {
                    $statusClass = 'badge-process';
                }

                $isCancelled = in_array($statusLower, [
                    'dibatalkan', 'cancelled', 'canceled'
                ]);

                $isFinished = in_array($statusLower, [
                    'selesai', 'completed'
                ]);

                $isPaid = strtolower($paymentStatus) === 'paid';
            @endphp

            <article class="order-card">

                {{-- INFORMASI UTAMA --}}
                <div class="order-top">
                    <div>
                        <div class="order-number">
                            NOMOR PESANAN
                        </div>

                        <strong style="font-size:20px;color:#38251b;">
                            #{{ $order->id }}
                        </strong>

                        <div class="order-date">
                            {{ $order->created_at
                                ? $order->created_at->format('d M Y, H:i')
                                : '-' }}
                        </div>

                        @if($isStaff)
                            <div style="margin-top:8px;font-size:13px;color:#6f6259;">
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

                {{-- RINGKASAN --}}
                <div class="order-info">
                    <div>
                        <span class="info-label">Metode Pembayaran</span>
                        <span class="info-value">
                            {{ $order->payment_method ?? '-' }}
                        </span>
                    </div>

                    <div>
                        <span class="info-label">Jumlah Item</span>
                        <span class="info-value">
                            {{ $order->details->sum('quantity') }} item
                        </span>
                    </div>

                    <div>
                        <span class="info-label">Status Pesanan</span>
                        <span class="info-value">
                            {{ $orderStatus }}
                        </span>
                    </div>
                </div>

                {{-- DAFTAR ITEM --}}
                <h2 class="order-items-title">Detail Pesanan</h2>

                @forelse($order->details as $detail)

                    @php
                        $productName = $detail->product->name
                            ?? 'Produk';

                        $quantity = $detail->quantity ?? 1;

                        $unitPrice = $detail->price
                            ?? $detail->price_at_order
                            ?? 0;

                        $subtotal = $detail->subtotal
                            ?? ($unitPrice * $quantity);
                    @endphp

                    <div class="order-item">
                        <div>
                            <div class="item-name">
                                {{ $productName }}
                            </div>

                            <div class="item-detail">
                                {{ $quantity }} ×
                                Rp{{ number_format($unitPrice, 0, ',', '.') }}
                            </div>
                        </div>

                        <div class="item-price">
                            Rp{{ number_format($subtotal, 0, ',', '.') }}
                        </div>
                    </div>

                @empty

                    <p class="muted" style="font-size:13px;">
                        Detail item tidak tersedia.
                    </p>

                @endforelse

                {{-- TOTAL --}}
                <div class="order-total">
                    <span>Total Pembayaran</span>

                    <strong>
                        Rp{{ number_format($total, 0, ',', '.') }}
                    </strong>
                </div>

                {{-- INFORMASI UNTUK PELANGGAN --}}
                @if($isCustomer && !$isPaid && !$isCancelled)

                    <div class="payment-note">
                        <strong>Menunggu konfirmasi kasir</strong><br>
                        Pesanan Anda sudah tercatat. Silakan ikuti instruksi
                        pembayaran yang diberikan oleh BrewPoint. Status akan
                        diperbarui setelah pembayaran dikonfirmasi oleh kasir.
                    </div>

                @elseif($isCustomer && $isPaid && !$isFinished && !$isCancelled)

                    <div class="payment-note"
                         style="background:#edf8f0;border-color:#ccebd8;color:#287a50;">
                        <strong>Pembayaran telah dikonfirmasi.</strong><br>
                        Pesanan Anda sedang diproses oleh BrewPoint.
                    </div>

                @elseif($isCustomer && $isFinished)

                    <div class="payment-note"
                         style="background:#edf8f0;border-color:#ccebd8;color:#287a50;">
                        Pesanan telah selesai. Terima kasih telah memesan
                        di BrewPoint!
                    </div>

                @elseif($isCustomer && $isCancelled)

                    <div class="payment-note"
                         style="background:#fff0ee;border-color:#f3d0cb;color:#a73535;">
                        Pesanan ini telah dibatalkan.
                    </div>

                @endif

                {{-- TOMBOL KHUSUS ADMIN DAN KASIR --}}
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
                                    ✓ Konfirmasi Pembayaran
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
                                    ✓ Selesaikan Pesanan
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

            </article>

        @endforeach

    </div>

    {{-- PAGINATION --}}
    @if(method_exists($orders, 'links'))
        <div style="margin-top:25px;">
            {{ $orders->links() }}
        </div>
    @endif

@else

    <div class="empty-orders">
        <div class="icon">☕</div>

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

@endsection