
@extends('layouts.app')

@section('title', 'Menu BrewPoint')
@section('page-title', 'Menu BrewPoint')
@section('page-subtitle', 'Pilih menu favorit dan buat pesanan kamu')

@section('content')

@php
    $selectedCategory = request('kategori', 'Semua Menu');
    $searchTerm = request('q', '');

    $categoryNames = [
        'Semua Menu',
        'Kopi',
        'Non-Kopi',
        'Makanan',
        'Snack',
    ];

    $isCustomer = auth()->check()
        && auth()->user()->role === 'pelanggan';

    $mejas = \App\Models\Meja::where('status', 'Tersedia')
        ->orderBy('nomor_meja')
        ->get();
@endphp

<style>
    .menu-page {
        width: 100%;
        max-width: 1400px;
        margin: 0 auto;
        color: #29251f;
    }

    .menu-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .menu-search {
        display: flex;
        flex: 1;
        min-width: 220px;
        max-width: 480px;
        gap: 8px;
    }

    .menu-search input {
        width: 100%;
        min-width: 0;
        padding: 11px 14px;
        border: 1px solid #e5dfd5;
        border-radius: 10px;
        outline: none;
        background: #fff;
        font-size: 14px;
    }

    .menu-search input:focus {
        border-color: #9a7653;
        box-shadow: 0 0 0 3px rgba(154, 118, 83, .10);
    }

    .menu-btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 6px;
        padding: 10px 15px;
        border: none;
        border-radius: 9px;
        background: #6f4e37;
        color: #fff;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .menu-btn:hover {
        background: #523824;
        color: #fff;
    }

    .menu-btn-light {
        background: #f3eee8;
        color: #6f4e37;
    }

    .menu-btn-light:hover {
        background: #e9dfd4;
        color: #523824;
    }

    .menu-categories {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 9px;
        margin-bottom: 22px;
    }

    .category-chip {
        display: inline-flex;
        align-items: center;
        padding: 9px 16px;
        border: 1px solid #e5dfd5;
        border-radius: 25px;
        background: #fff;
        color: #62594f;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: .2s;
    }

    .category-chip:hover,
    .category-chip.active {
        border-color: #6f4e37;
        background: #6f4e37;
        color: #fff;
    }

    .menu-result-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 14px;
        color: #777067;
        font-size: 13px;
    }

    .menu-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
    }

    .menu-card {
        display: flex;
        flex-direction: column;
        min-width: 0;
        overflow: hidden;
        border: 1px solid #eee7df;
        border-radius: 13px;
        background: #fff;
        transition: transform .2s, box-shadow .2s;
    }

    .menu-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 7px 20px rgba(50, 35, 20, .08);
    }

    .menu-image {
        position: relative;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 155px;
        overflow: hidden;
        background: #f4eee7;
    }

    .menu-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .menu-image-placeholder {
        color: #a48a70;
        font-size: 42px;
    }

    .menu-status {
        position: absolute;
        top: 10px;
        right: 10px;
        padding: 5px 9px;
        border-radius: 20px;
        background: #e2f5e8;
        color: #287345;
        font-size: 10px;
        font-weight: 700;
    }

    .menu-status.unavailable {
        background: #fde8e7;
        color: #b42318;
    }

    .menu-card-body {
        display: flex;
        flex: 1;
        flex-direction: column;
        padding: 13px;
    }

    .menu-category {
        margin-bottom: 6px;
        color: #9a7653;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .4px;
    }

    .menu-name {
        margin: 0 0 6px;
        color: #29251f;
        font-size: 15px;
        font-weight: 700;
        line-height: 1.4;
        overflow-wrap: anywhere;
    }

    .menu-description {
        display: -webkit-box;
        min-height: 34px;
        margin-bottom: 12px;
        overflow: hidden;
        color: #827a70;
        font-size: 12px;
        line-height: 1.5;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
    }

    .menu-card-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        margin-top: auto;
    }

    .menu-price {
        color: #6f4e37;
        font-size: 15px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .menu-stock {
        margin-top: 7px;
        color: #827a70;
        font-size: 11px;
    }

    .menu-quantity {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-top: 12px;
        padding-top: 10px;
        border-top: 1px solid #f0ebe5;
    }

    .menu-quantity label {
        color: #62594f;
        font-size: 12px;
        font-weight: 600;
    }

    .menu-quantity input {
        width: 76px;
        padding: 7px 8px;
        border: 1px solid #ddd4ca;
        border-radius: 7px;
        text-align: center;
        font-size: 13px;
    }

    .menu-quantity input:focus {
        border-color: #9a7653;
        outline: none;
    }

    .menu-order-panel {
        margin-top: 25px;
        padding: 22px;
        border: 1px solid #e9dfd4;
        border-radius: 13px;
        background: #fff;
    }

    .menu-order-heading {
        margin-bottom: 5px;
        color: #29251f;
        font-size: 19px;
        font-weight: 800;
    }

    .menu-order-subtitle {
        margin-bottom: 20px;
        color: #827a70;
        font-size: 13px;
    }

    .menu-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .menu-form-group {
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .menu-form-group.full-width {
        grid-column: 1 / -1;
    }

    .menu-form-group label {
        color: #51483f;
        font-size: 13px;
        font-weight: 700;
    }

    .menu-form-group input,
    .menu-form-group select,
    .menu-form-group textarea {
        width: 100%;
        padding: 11px 12px;
        border: 1px solid #e1d9cf;
        border-radius: 9px;
        background: #fff;
        color: #29251f;
        font-size: 13px;
    }

    .menu-form-group textarea {
        min-height: 85px;
        resize: vertical;
    }

    .menu-form-group input:focus,
    .menu-form-group select:focus,
    .menu-form-group textarea:focus {
        border-color: #9a7653;
        outline: none;
    }

    .menu-order-submit {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 20px;
    }

    .menu-order-note {
        color: #827a70;
        font-size: 12px;
    }

    .menu-submit-btn {
        padding: 12px 22px;
        font-size: 14px;
    }

    .menu-alert {
        margin-bottom: 16px;
        padding: 12px 15px;
        border-radius: 9px;
        font-size: 13px;
    }

    .menu-alert-success {
        border: 1px solid #b7e4c7;
        background: #e9f8ee;
        color: #216e39;
    }

    .menu-alert-error {
        border: 1px solid #f2c5c2;
        background: #fff0ef;
        color: #a12622;
    }

    .menu-empty {
        grid-column: 1 / -1;
        padding: 45px 20px;
        border: 1px dashed #d9cbbd;
        border-radius: 13px;
        background: #fff;
        text-align: center;
    }

    .menu-empty h3 {
        margin-bottom: 8px;
        color: #51483f;
        font-size: 17px;
    }

    .menu-empty p {
        margin-bottom: 15px;
        color: #827a70;
        font-size: 13px;
    }

    .menu-login-panel {
        margin-top: 22px;
        padding: 18px;
        border-radius: 12px;
        background: #f7f1eb;
        text-align: center;
    }

    .menu-login-panel p {
        margin-bottom: 12px;
        color: #62594f;
        font-size: 13px;
    }

    @media (max-width: 1100px) {
        .menu-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 760px) {
        .menu-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 11px;
        }

        .menu-image {
            height: 130px;
        }

        .menu-card-body {
            padding: 10px;
        }

        .menu-name {
            font-size: 13px;
        }

        .menu-price {
            font-size: 13px;
        }

        .menu-order-panel {
            padding: 16px;
        }

        .menu-form-grid {
            grid-template-columns: 1fr;
        }

        .menu-form-group.full-width {
            grid-column: auto;
        }
    }

    @media (max-width: 420px) {
        .menu-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
        }

        .menu-image {
            height: 110px;
        }

        .menu-quantity {
            align-items: flex-start;
            flex-direction: column;
        }

        .menu-quantity input {
            width: 100%;
        }

        .menu-search {
            min-width: 100%;
        }
    }
</style>

<div class="menu-page">

    @if (session('success'))
        <div class="menu-alert menu-alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="menu-alert menu-alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="menu-alert menu-alert-error">
            <strong>Pesanan belum dapat diproses:</strong>
            <ul style="margin: 8px 0 0 18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="menu-toolbar">

        <form action="{{ route('menu') }}" method="GET" class="menu-search">

            @if ($selectedCategory !== 'Semua Menu')
                <input
                    type="hidden"
                    name="kategori"
                    value="{{ $selectedCategory }}"
                >
            @endif

            <input
                type="text"
                name="q"
                value="{{ $searchTerm }}"
                placeholder="Cari nama menu atau deskripsi..."
                aria-label="Cari menu"
            >

            <button type="submit" class="menu-btn">
                Cari
            </button>

        </form>

        @if ($isCustomer)
            <a href="{{ route('orders.mine') }}" class="menu-btn menu-btn-light">
                Pesanan Saya
            </a>
        @elseif (auth()->check() && in_array(auth()->user()->role, ['admin', 'pemilik', 'kasir'], true))
            <span style="font-size: 12px; color: #827a70;">
                Mode {{ ucfirst(auth()->user()->role) }}
            </span>
        @endif

    </div>

    <div class="menu-categories">

        @foreach ($categoryNames as $categoryName)

            @php
                $categoryUrl = route('menu', array_filter([
                    'kategori' => $categoryName === 'Semua Menu'
                        ? null
                        : $categoryName,
                    'q' => $searchTerm ?: null,
                ]));
            @endphp

            <a
                href="{{ $categoryUrl }}"
                class="category-chip {{ $selectedCategory === $categoryName ? 'active' : '' }}"
            >
                {{ $categoryName }}
            </a>

        @endforeach

    </div>

    <div class="menu-result-info">

        <span>
            Menampilkan {{ $products->count() }} menu

            @if ($selectedCategory !== 'Semua Menu')
                dalam kategori {{ $selectedCategory }}
            @endif
        </span>

        @if ($searchTerm !== '')
            <a
                href="{{ route('menu', $selectedCategory === 'Semua Menu' ? [] : ['kategori' => $selectedCategory]) }}"
                style="color: #6f4e37; text-decoration: none;"
            >
                Hapus pencarian
            </a>
        @endif

    </div>

    @if ($isCustomer)

        <form
            action="{{ route('orders.store.multiple') }}"
            method="POST"
            id="multi-order-form"
        >
            @csrf

            <div class="menu-grid">

                @forelse ($products as $product)

                    @php
                        $displayPrice = $product->price
                            ?? $product->price_hot
                            ?? $product->price_cold
                            ?? 0;

                        $categoryLabel = $product->menu_section
                            ?: optional($product->category)->name
                            ?: 'Lainnya';

                        $isAvailable = $product->status === 'aktif'
                            && $product->stock > 0;

                        $productImage = $product->image
                            ? (
                                \Illuminate\Support\Str::startsWith(
                                    $product->image,
                                    ['http://', 'https://']
                                )
                                    ? $product->image
                                    : asset('storage/' . ltrim($product->image, '/'))
                            )
                            : asset('images/products/' . $product->id . '.jpg');
                    @endphp

                    <article class="menu-card">

                        <div class="menu-image">

                            <img
                                src="{{ $productImage }}"
                                alt="{{ $product->name }}"
                                loading="lazy"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                            >

                            <div
                                class="menu-image-placeholder"
                                style="display: none; width: 100%; height: 100%; justify-content: center; align-items: center;"
                            >
                                ☕
                            </div>

                            <span class="menu-status {{ $isAvailable ? '' : 'unavailable' }}">
                                {{ $isAvailable ? 'Tersedia' : 'Habis' }}
                            </span>

                        </div>

                        <div class="menu-card-body">

                            <div class="menu-category">
                                {{ $categoryLabel }}
                            </div>

                            <h3 class="menu-name">
                                {{ $product->name }}
                            </h3>

                            <div class="menu-description">
                                {{ $product->description ?: 'Menu pilihan BrewPoint.' }}
                            </div>

                            <div class="menu-card-footer">
                                <span class="menu-price">
                                    Rp {{ number_format((float) $displayPrice, 0, ',', '.') }}
                                </span>
                            </div>

                            <div class="menu-stock">
                                Stok: {{ $product->stock }}
                            </div>

                            <div class="menu-quantity">
                                <label for="item-{{ $product->id }}">
                                    Jumlah
                                </label>

                                <input
                                    type="number"
                                    id="item-{{ $product->id }}"
                                    name="items[{{ $product->id }}]"
                                    value="{{ old('items.' . $product->id, 0) }}"
                                    min="0"
                                    max="{{ max(0, (int) $product->stock) }}"
                                    step="1"
                                    {{ $isAvailable ? '' : 'disabled' }}
                                    aria-label="Jumlah {{ $product->name }}"
                                    class="quantity-input"
                                >
                            </div>

                        </div>

                    </article>

                @empty

                    <div class="menu-empty">
                        <h3>Menu tidak ditemukan</h3>
                        <p>Coba gunakan kata kunci lain atau pilih kategori berbeda.</p>
                        <a href="{{ route('menu') }}" class="menu-btn">
                            Lihat Semua Menu
                        </a>
                    </div>

                @endforelse

            </div>

            <div class="menu-order-panel">

                <div class="menu-order-heading">
                    Detail Pesanan
                </div>

                <div class="menu-order-subtitle">
                    Pilih meja dan metode pembayaran untuk melanjutkan pesanan.
                </div>

                <div class="menu-form-grid">

                    <div class="menu-form-group">
                        <label for="meja_id">Pilih Meja</label>

                        <select name="meja_id" id="meja_id" required>
                            <option value="">-- Pilih Meja --</option>

                            @foreach ($mejas as $meja)
                                <option
                                    value="{{ $meja->id }}"
                                    {{ old('meja_id') == $meja->id ? 'selected' : '' }}
                                >
                                    {{ $meja->nomor_meja }}
                                    (Kapasitas {{ $meja->kapasitas }})
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="menu-form-group">
                        <label for="payment_method">Metode Pembayaran</label>

                        <select name="payment_method" id="payment_method" required>
                            <option value="">-- Pilih Pembayaran --</option>
                            <option value="Cash" {{ old('payment_method') === 'Cash' ? 'selected' : '' }}>
                                Cash
                            </option>
                            <option value="QRIS" {{ old('payment_method') === 'QRIS' ? 'selected' : '' }}>
                                QRIS
                            </option>
                            <option value="Transfer" {{ old('payment_method') === 'Transfer' ? 'selected' : '' }}>
                                Transfer
                            </option>
                        </select>
                    </div>

                    <div class="menu-form-group">
                        <label for="phone">Nomor Telepon</label>
                        <input
                            type="text"
                            name="phone"
                            id="phone"
                            value="{{ old('phone', auth()->user()->phone ?? '') }}"
                            placeholder="Masukkan nomor telepon"
                        >
                    </div>

                    <div class="menu-form-group">
                        <label for="address">Alamat</label>
                        <input
                            type="text"
                            name="address"
                            id="address"
                            value="{{ old('address', auth()->user()->address ?? '') }}"
                            placeholder="Masukkan alamat"
                        >
                    </div>

                </div>

                <div class="menu-order-submit">
                    <div class="menu-order-note">
                        Pastikan jumlah menu dan detail pesanan sudah benar.
                    </div>

                    <button type="submit" class="menu-btn menu-submit-btn">
                        Buat Pesanan
                    </button>
                </div>

            </div>

        </form>

    @else

        <div class="menu-grid">

            @forelse ($products as $product)

                @php
                    $displayPrice = $product->price
                        ?? $product->price_hot
                        ?? $product->price_cold
                        ?? 0;

                    $categoryLabel = $product->menu_section
                        ?: optional($product->category)->name
                        ?: 'Lainnya';

                    $isAvailable = $product->status === 'aktif'
                        && $product->stock > 0;

                    $productImage = $product->image
                        ? (
                            \Illuminate\Support\Str::startsWith(
                                $product->image,
                                ['http://', 'https://']
                            )
                                ? $product->image
                                : asset('storage/' . ltrim($product->image, '/'))
                        )
                        : asset('images/products/' . $product->id . '.jpg');
                @endphp

                <article class="menu-card">

                    <div class="menu-image">

                        <img
                            src="{{ $productImage }}"
                            alt="{{ $product->name }}"
                            loading="lazy"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                        >

                        <div
                            class="menu-image-placeholder"
                            style="display: none; width: 100%; height: 100%; justify-content: center; align-items: center;"
                        >
                            ☕
                        </div>

                        <span class="menu-status {{ $isAvailable ? '' : 'unavailable' }}">
                            {{ $isAvailable ? 'Tersedia' : 'Habis' }}
                        </span>

                    </div>

                    <div class="menu-card-body">

                        <div class="menu-category">
                            {{ $categoryLabel }}
                        </div>

                        <h3 class="menu-name">
                            {{ $product->name }}
                        </h3>

                        <div class="menu-description">
                            {{ $product->description ?: 'Menu pilihan BrewPoint.' }}
                        </div>

                        <div class="menu-card-footer">
                            <span class="menu-price">
                                Rp {{ number_format((float) $displayPrice, 0, ',', '.') }}
                            </span>
                        </div>

                    </div>

                </article>

            @empty

                <div class="menu-empty">
                    <h3>Menu tidak ditemukan</h3>
                    <p>Coba gunakan kata kunci lain atau pilih kategori berbeda.</p>
                    <a href="{{ route('menu') }}" class="menu-btn">
                        Lihat Semua Menu
                    </a>
                </div>

            @endforelse

        </div>

        @guest
            <div class="menu-login-panel">
                <p>Silakan login sebagai pelanggan untuk memilih menu dan membuat pesanan.</p>
                <a href="{{ route('login') }}" class="menu-btn">
                    Login untuk Memesan
                </a>
            </div>
        @endguest

    @endif

</div>

@if ($isCustomer)
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('multi-order-form');

            if (!form) {
                return;
            }

            const storageKey = 'brewpoint_order_items_{{ auth()->id() }}';
            const pendingKey = storageKey + '_pending';
            const hasServerErrors = {{ $errors->any() ? 'true' : 'false' }};

            function readSavedItems() {
                try {
                    const parsed = JSON.parse(localStorage.getItem(storageKey) || '{}');

                    return parsed && typeof parsed === 'object'
                        ? parsed
                        : {};
                } catch (error) {
                    return {};
                }
            }

            let savedItems = readSavedItems();

            function writeSavedItems() {
                try {
                    localStorage.setItem(
                        storageKey,
                        JSON.stringify(savedItems)
                    );
                } catch (error) {
                    console.warn(
                        'Pilihan menu tidak dapat disimpan di browser.',
                        error
                    );
                }
            }

            function saveVisibleItems() {
                form.querySelectorAll('.quantity-input').forEach(function (input) {
                    const match = input.name.match(/^items\[(\d+)\]$/);

                    if (!match) {
                        return;
                    }

                    const productId = match[1];
                    const quantity = Math.max(
                        0,
                        Number.parseInt(input.value, 10) || 0
                    );

                    if (quantity > 0 && !input.disabled) {
                        savedItems[productId] = quantity;
                    } else {
                        delete savedItems[productId];
                    }
                });

                writeSavedItems();
            }

            if (hasServerErrors) {
                saveVisibleItems();

                try {
                    sessionStorage.removeItem(pendingKey);
                } catch (error) {}
            } else {
                let orderWasSubmitted = false;

                try {
                    orderWasSubmitted =
                        sessionStorage.getItem(pendingKey) === '1';
                } catch (error) {}

                if (orderWasSubmitted) {
                    savedItems = {};
                    writeSavedItems();

                    try {
                        sessionStorage.removeItem(pendingKey);
                    } catch (error) {}
                }

                form.querySelectorAll('.quantity-input').forEach(function (input) {
                    const match = input.name.match(/^items\[(\d+)\]$/);

                    if (!match || input.disabled) {
                        return;
                    }

                    const productId = match[1];
                    const savedQuantity =
                        Number.parseInt(savedItems[productId], 10) || 0;
                    const max = Number.parseInt(input.max, 10) || 0;

                    input.value = Math.min(savedQuantity, max);
                });
            }

            form.querySelectorAll('.quantity-input').forEach(function (input) {
                input.addEventListener('input', saveVisibleItems);

                input.addEventListener('change', function () {
                    const min = Number.parseInt(input.min, 10) || 0;
                    const max = Number.parseInt(input.max, 10) || 0;
                    let value = Number.parseInt(input.value, 10);

                    if (Number.isNaN(value)) {
                        value = 0;
                    }

                    value = Math.max(min, Math.min(value, max));
                    input.value = value;

                    saveVisibleItems();
                });
            });

            document.querySelectorAll('.category-chip').forEach(function (link) {
                link.addEventListener('click', saveVisibleItems);
            });

            const searchForm = document.querySelector('.menu-search');

            if (searchForm) {
                searchForm.addEventListener('submit', saveVisibleItems);
            }

            form.addEventListener('submit', function (event) {
                saveVisibleItems();

                const meja = document.getElementById('meja_id');
                const payment = document.getElementById('payment_method');

                if (!meja || !meja.value) {
                    event.preventDefault();
                    alert('Silakan pilih meja terlebih dahulu.');

                    if (meja) {
                        meja.focus();
                    }

                    return;
                }

                if (!payment || !payment.value) {
                    event.preventDefault();
                    alert('Silakan pilih metode pembayaran.');

                    if (payment) {
                        payment.focus();
                    }

                    return;
                }

                const visibleInputs = Array.from(
                    form.querySelectorAll('.quantity-input')
                );

                const visibleIds = new Set();
                let hasSelectedItem = false;

                visibleInputs.forEach(function (input) {
                    const match = input.name.match(/^items\[(\d+)\]$/);

                    if (!match) {
                        return;
                    }

                    visibleIds.add(match[1]);

                    const quantity =
                        Number.parseInt(input.value, 10) || 0;
                    const max = Number.parseInt(input.max, 10) || 0;

                    if (
                        quantity > 0 &&
                        quantity <= max &&
                        !input.disabled
                    ) {
                        hasSelectedItem = true;
                    }
                });

                Object.keys(savedItems).forEach(function (productId) {
                    const quantity =
                        Number.parseInt(savedItems[productId], 10) || 0;

                    if (quantity <= 0) {
                        return;
                    }

                    hasSelectedItem = true;

                    if (!visibleIds.has(productId)) {
                        const hidden = document.createElement('input');

                        hidden.type = 'hidden';
                        hidden.name = 'items[' + productId + ']';
                        hidden.value = quantity;
                        hidden.dataset.savedOrderItem = '1';

                        form.appendChild(hidden);
                    }
                });

                if (!hasSelectedItem) {
                    event.preventDefault();
                    alert('Pilih minimal satu menu dan tentukan jumlahnya.');
                    return;
                }

                try {
                    sessionStorage.setItem(pendingKey, '1');
                } catch (error) {}
            });
        });
    </script>
@endif

@endsection
