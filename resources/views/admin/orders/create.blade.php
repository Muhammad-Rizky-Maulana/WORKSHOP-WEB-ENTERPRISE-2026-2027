
@extends('layouts.app')

@section('title', 'Buat Pesanan')

@section('page-title', 'Buat Pesanan')
@section('page-subtitle', 'Lengkapi detail pesanan Anda')

@section('content')

<style>
    .checkout-wrap {
        display: grid;
        grid-template-columns: minmax(0, 1.2fr) minmax(260px, .8fr);
        gap: 22px;
        align-items: start;
    }

    .checkout-card {
        padding: 25px;
        border: 1px solid #ece4dc;
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 8px 28px rgba(49,31,20,.045);
    }

    .checkout-heading {
        margin: 0 0 5px;
        color: #4b3023;
        font-family: 'Playfair Display', serif;
        font-size: 23px;
    }

    .checkout-subtitle {
        margin: 0 0 22px;
        color: #8b7d72;
        font-size: 12px;
    }

    .checkout-product {
        display: flex;
        gap: 15px;
        align-items: center;
        margin-bottom: 23px;
        padding: 15px;
        border-radius: 12px;
        background: #f8f4ef;
    }

    .checkout-product img {
        width: 76px;
        height: 76px;
        border-radius: 10px;
        object-fit: cover;
    }

    .checkout-product h3 {
        margin: 0 0 5px;
        color: #4b3023;
        font-size: 15px;
    }

    .checkout-product p {
        margin: 0;
        color: #79543b;
        font-weight: 800;
    }

    .checkout-field { margin-bottom: 17px; }

    .checkout-field label {
        display: block;
        margin-bottom: 7px;
        color: #4b3023;
        font-size: 11px;
        font-weight: 800;
    }

    .checkout-field input,
    .checkout-field select,
    .checkout-field textarea {
        width: 100%;
        min-height: 43px;
        padding: 11px 12px;
        border: 1px solid #e7ddd3;
        border-radius: 8px;
        background: #fff;
        font: inherit;
        font-size: 12px;
    }

    .checkout-summary {
        padding: 20px;
        border-radius: 13px;
        background: #f8f4ef;
    }

    .checkout-summary h3 {
        margin: 0 0 16px;
        color: #4b3023;
        font-family: 'Playfair Display', serif;
        font-size: 19px;
    }

    .summary-line {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 12px;
        color: #79695d;
        font-size: 12px;
    }

    .summary-total {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        margin-top: 15px;
        padding-top: 15px;
        border-top: 1px solid #e4d8cc;
        color: #4b3023;
        font-size: 14px;
        font-weight: 800;
    }

    @media(max-width: 750px) {
        .checkout-wrap { grid-template-columns: 1fr; }
    }
</style>

@php
    $displayPrice = $displayPrice ?? ($product->price ?? $product->price_hot ?? $product->price_cold ?? 0);
@endphp

<div class="checkout-wrap">

    <section class="checkout-card">
        <h2 class="checkout-heading">Detail Pemesanan</h2>
        <p class="checkout-subtitle">Isi informasi berikut untuk melanjutkan pesanan.</p>

        <div class="checkout-product">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
            @else
                <div style="display:grid;place-items:center;width:76px;height:76px;border-radius:10px;background:#eadfd2;font-size:28px;">☕</div>
            @endif

            <div>
                <h3>{{ $product->name }}</h3>
                <p>Rp{{ number_format($displayPrice, 0, ',', '.') }}</p>
            </div>
        </div>

        <form action="{{ route('orders.store', $product) }}" method="POST">
            @csrf

            <div class="checkout-field">
                <label for="quantity">Jumlah Pesanan</label>
                <input
                    type="number"
                    id="quantity"
                    name="quantity"
                    min="1"
                    max="{{ $product->stock }}"
                    value="{{ old('quantity', 1) }}"
                    required
                >
            </div>

            <div class="checkout-field">
                <label for="meja_id">Nomor Meja</label>
                <select name="meja_id" id="meja_id" required>
                    <option value="">Pilih meja tersedia</option>
                    @foreach($mejas as $meja)
                        <option value="{{ $meja->id }}" {{ old('meja_id') == $meja->id ? 'selected' : '' }}>
                            Meja {{ $meja->nomor_meja }} · Kapasitas {{ $meja->kapasitas }} orang
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="checkout-field">
                <label for="payment_method">Metode Pembayaran</label>
                <select name="payment_method" id="payment_method" required>
                    <option value="">Pilih metode pembayaran</option>
                    <option value="Cash" {{ old('payment_method') == 'Cash' ? 'selected' : '' }}>Cash</option>
                    <option value="QRIS" {{ old('payment_method') == 'QRIS' ? 'selected' : '' }}>QRIS</option>
                    <option value="Transfer" {{ old('payment_method') == 'Transfer' ? 'selected' : '' }}>Transfer</option>
                </select>
            </div>

            <div class="checkout-field">
                <label for="phone">Nomor Telepon</label>
                <input type="text" name="phone" id="phone" value="{{ old('phone') }}" placeholder="Masukkan nomor telepon" required>
            </div>

            <div class="checkout-field">
                <label for="address">Alamat</label>
                <textarea name="address" id="address" rows="3" placeholder="Masukkan alamat">{{ old('address') }}</textarea>
            </div>

            <button
                type="submit"
                class="btn btn-primary"
                style="width:100%;"
                @if($mejas->isEmpty() || $product->stock < 1) disabled @endif
            >
                Buat Pesanan
            </button>

            @if($mejas->isEmpty())
                <p style="margin:12px 0 0;color:#b64038;font-size:11px;">
                    Belum ada meja tersedia saat ini.
                </p>
            @endif

            @if($product->stock < 1)
                <p style="margin:12px 0 0;color:#b64038;font-size:11px;">
                    Stok produk sedang habis.
                </p>
            @endif
        </form>
    </section>

    <aside class="checkout-card">
        <div class="checkout-summary">
            <h3>Ringkasan Pesanan</h3>

            <div class="summary-line">
                <span>Produk</span>
                <strong>{{ $product->name }}</strong>
            </div>

            <div class="summary-line">
                <span>Harga satuan</span>
                <strong>Rp{{ number_format($displayPrice, 0, ',', '.') }}</strong>
            </div>

            <div class="summary-line">
                <span>Stok tersedia</span>
                <strong>{{ $product->stock }}</strong>
            </div>

            <div class="summary-total">
                <span>Harga</span>
                <span>Rp{{ number_format($displayPrice, 0, ',', '.') }}</span>
            </div>
        </div>

        <p style="margin:17px 0 0;color:#8b7d72;font-size:11px;line-height:1.8;">
            Pesanan akan diproses setelah berhasil dibuat. Pastikan pilihan produk,
            jumlah, meja, dan metode pembayaran sudah benar.
        </p>
    </aside>

</div>

@endsection
