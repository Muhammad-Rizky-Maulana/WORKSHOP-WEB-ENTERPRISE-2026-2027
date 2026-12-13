
@extends('layouts.app')

@section('title', 'Keranjang Belanja')
@section('page-title', 'Keranjang Belanja')
@section('page-subtitle', 'Periksa pesanan sebelum checkout')

@section('content')

<style>
    .cart-heading {
        margin-bottom: 22px;
        padding: 27px;
        border-radius: 17px;
        background: linear-gradient(120deg,#302018,#684832);
        color: white;
    }
    .cart-heading span {
        color: #d9c2ad;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 2px;
    }
    .cart-heading h2 {
        margin: 7px 0;
        font-family: 'Playfair Display',serif;
        font-size: 28px;
    }
    .cart-heading p {
        margin: 0;
        color: #e4d7cb;
        font-size: 12px;
    }
    .cart-layout {
        display: grid;
        grid-template-columns: minmax(0,1.5fr) minmax(260px,.7fr);
        gap: 20px;
        align-items: start;
    }
    .cart-card {
        padding: 22px;
        border: 1px solid #ece4dc;
        border-radius: 14px;
        background: white;
        box-shadow: 0 8px 28px rgba(49,31,20,.04);
    }
    .cart-card h3 {
        margin: 0 0 18px;
        color: #4b3023;
        font-family: 'Playfair Display',serif;
        font-size: 20px;
    }
    .cart-product {
        display: flex;
        align-items: center;
        gap: 13px;
    }
    .cart-product-image {
        width: 58px;
        height: 58px;
        flex: 0 0 58px;
        border-radius: 10px;
        background: #f2e9df;
        object-fit: cover;
    }
    .cart-product strong {
        display: block;
        color: #4b3023;
        font-size: 12px;
    }
    .cart-product small {
        display: block;
        margin-top: 5px;
        color: #8b7d72;
        font-size: 10px;
    }
    .cart-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 7px;
    }
    .cart-actions input {
        width: 65px;
        min-height: 35px;
        padding: 7px;
        border: 1px solid #e7ddd3;
        border-radius: 7px;
    }
    .cart-actions button {
        min-height: 35px;
        padding: 7px 10px;
        border: 0;
        border-radius: 7px;
        font-family: inherit;
        font-size: 10px;
        font-weight: 800;
        cursor: pointer;
    }
    .cart-update { background: #f2e9df; color: #4b3023; }
    .cart-remove { background: #fff0ee; color: #b64038; }
    .cart-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        padding: 17px 0;
        border-top: 1px solid #eee5dc;
        color: #4b3023;
        font-weight: 800;
    }
    .cart-total strong { font-size: 21px; }
    .cart-checkout-field { margin-bottom: 15px; }
    .cart-checkout-field label {
        display: block;
        margin-bottom: 7px;
        color: #4b3023;
        font-size: 11px;
        font-weight: 800;
    }
    .cart-checkout-field input,
    .cart-checkout-field select,
    .cart-checkout-field textarea {
        width: 100%;
        min-height: 41px;
        padding: 10px;
        border: 1px solid #e7ddd3;
        border-radius: 8px;
        font-family: inherit;
        font-size: 12px;
    }
    .cart-empty {
        padding: 55px 20px;
        border: 1px dashed #dfcbbb;
        border-radius: 15px;
        background: white;
        text-align: center;
    }
    .cart-empty-icon {
        margin-bottom: 15px;
        font-size: 37px;
    }
    .cart-empty h2 {
        margin: 0 0 7px;
        color: #4b3023;
        font-family: 'Playfair Display',serif;
    }
    .cart-empty p {
        margin: 0 0 18px;
        color: #8b7d72;
        font-size: 12px;
    }
    @media(max-width:750px) {
        .cart-layout { grid-template-columns: 1fr; }
    }
    @media(max-width:520px) {
        .cart-card { padding: 15px; }
        .cart-product { align-items: flex-start; }
        .cart-actions { margin-top: 10px; }
    }
</style>

<div class="cart-heading">
    <span>BREWPOINT SHOPPING</span>
    <h2>Keranjang Anda</h2>
    <p>Pastikan semua pilihan sudah sesuai sebelum melanjutkan.</p>
</div>

@if(empty($items) || count($items) === 0)

    <div class="cart-empty">
        <div class="cart-empty-icon">☕</div>
        <h2>Keranjang Masih Kosong</h2>
        <p>Belum ada produk yang ditambahkan ke keranjang.</p>
        <a href="{{ route('menu') }}" class="btn btn-primary">Jelajahi Menu</a>
    </div>

@else

    <div class="cart-layout">

        <section class="cart-card">
            <h3>Produk Pilihan</h3>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($items as $item)
                            <tr>
                                <td>
                                    <div class="cart-product">
                                        @if($item['product']->image)
                                            <img
                                                class="cart-product-image"
                                                src="{{ asset('storage/' . $item['product']->image) }}"
                                                alt="{{ $item['product']->name }}"
                                            >
                                        @else
                                            <div class="cart-product-image" style="display:grid;place-items:center;font-size:22px;">☕</div>
                                        @endif

                                        <div>
                                            <strong>{{ $item['product']->name }}</strong>
                                        </div>
                                    </div>
                                </td>

                                <td>Rp{{ number_format($item['price'],0,',','.') }}</td>

                                <td>
                                    <form
                                        action="{{ route('cart.update', $item['product']) }}"
                                        method="POST"
                                        class="cart-actions"
                                    >
                                        @csrf
                                        @method('PATCH')
                                        <input
                                            type="number"
                                            name="quantity"
                                            value="{{ $item['quantity'] }}"
                                            min="1"
                                            max="{{ $item['product']->stock }}"
                                            required
                                        >
                                        <button type="submit" class="cart-update">Ubah</button>
                                    </form>
                                </td>

                                <td>
                                    <strong>Rp{{ number_format($item['subtotal'],0,',','.') }}</strong>
                                </td>

                                <td>
                                    <form
                                        action="{{ route('cart.remove', $item['product']) }}"
                                        method="POST"
                                        onsubmit="return confirm('Hapus produk ini dari keranjang?')"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="cart-actions cart-remove" style="border:0;padding:9px 11px;border-radius:7px;cursor:pointer;">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="cart-total">
                <span>Total Belanja</span>
                <strong>Rp{{ number_format($total,0,',','.') }}</strong>
            </div>
        </section>

        <aside class="cart-card">
            <h3>Checkout</h3>

            @if(auth()->check() && auth()->user()->role === 'pelanggan')

                <form action="{{ route('checkout') }}" method="POST">
                    @csrf

                    <div class="cart-checkout-field">
                        <label for="payment_method">Metode Pembayaran</label>
                        <select name="payment_method" id="payment_method" required>
                            <option value="">Pilih metode</option>
                            <option value="Cash">Cash</option>
                            <option value="QRIS">QRIS</option>
                            <option value="Transfer">Transfer</option>
                        </select>
                    </div>

                    <div class="cart-checkout-field">
                        <label for="phone">Nomor Telepon</label>
                        <input type="text" name="phone" id="phone" placeholder="Nomor telepon" required>
                    </div>

                    <div class="cart-checkout-field">
                        <label for="address">Alamat</label>
                        <textarea name="address" id="address" rows="3" placeholder="Alamat"></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width:100%;">
                        Lanjutkan Checkout
                    </button>
                </form>

            @elseif(auth()->check())

                <p style="color:#8b7d72;font-size:12px;line-height:1.7;">
                    Checkout hanya tersedia untuk akun pelanggan.
                </p>

            @else

                <p style="color:#8b7d72;font-size:12px;line-height:1.7;">
                    Masuk menggunakan akun pelanggan untuk melanjutkan checkout.
                </p>

                <a href="{{ route('login') }}" class="btn btn-primary" style="width:100%;">
                    Masuk sebagai Pelanggan
                </a>

            @endif
        </aside>

    </div>

@endif

@endsection
