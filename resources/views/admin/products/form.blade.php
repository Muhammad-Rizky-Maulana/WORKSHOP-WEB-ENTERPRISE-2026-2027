
@extends('layouts.app')

@section('title', $product->exists ? 'Edit Produk' : 'Tambah Produk')
@section('page-title', $product->exists ? 'Edit Produk' : 'Tambah Produk')
@section('page-subtitle', 'Kelola informasi dan ketersediaan produk BrewPoint')

@section('content')

<style>
    .product-form-wrap { max-width: 950px; margin: auto; }
    .product-form-hero {
        padding: 25px;
        margin-bottom: 20px;
        border-radius: 15px;
        background: linear-gradient(120deg,#302018,#684832);
        color: white;
    }
    .product-form-hero h2 {
        margin: 0 0 6px;
        font-family: 'Playfair Display',serif;
        font-size: 25px;
    }
    .product-form-hero p {
        margin: 0;
        color: #e4d7cb;
        font-size: 12px;
    }
    .product-form-card {
        padding: 25px;
        border: 1px solid #ece4dc;
        border-radius: 15px;
        background: white;
        box-shadow: 0 8px 28px rgba(49,31,20,.04);
    }
    .product-form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 17px;
    }
    .product-field { margin-bottom: 17px; }
    .product-field label {
        display: block;
        margin-bottom: 7px;
        color: #4b3023;
        font-size: 11px;
        font-weight: 800;
    }
    .product-field input,
    .product-field select,
    .product-field textarea {
        width: 100%;
        min-height: 43px;
        padding: 10px 12px;
        border: 1px solid #e7ddd3;
        border-radius: 8px;
        background: white;
        font: inherit;
        font-size: 12px;
    }
    .product-field textarea { min-height: 105px; }
    .product-field small {
        display: block;
        margin-top: 6px;
        color: #8b7d72;
        font-size: 10px;
    }
    .product-check {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 13px;
        border: 1px solid #ece4dc;
        border-radius: 9px;
        background: #faf7f3;
    }
    .product-check label { margin: 0; }
    .product-form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 22px;
        padding-top: 20px;
        border-top: 1px solid #eee5dc;
    }
    @media(max-width:600px) {
        .product-form-grid { grid-template-columns: 1fr; gap: 0; }
        .product-form-card { padding: 17px; }
        .product-form-actions { flex-direction: column-reverse; }
        .product-form-actions .btn { width: 100%; }
    }
</style>

@php
    $isEdit = $product->exists;
@endphp

<div class="product-form-wrap">

    <div class="product-form-hero">
        <h2>{{ $isEdit ? 'Perbarui Produk' : 'Tambah Produk Baru' }}</h2>
        <p>Masukkan informasi produk secara lengkap dan akurat.</p>
    </div>

    <section class="product-form-card">

        <form
            action="{{ $isEdit ? route('admin.products.update', $product) : route('admin.products.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf

            @if($isEdit)
                @method('PUT')
            @endif

            <div class="product-form-grid">

                <div class="product-field">
                    <label for="name">Nama Produk</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $product->name) }}"
                        required
                        maxlength="255"
                    >
                </div>

                <div class="product-field">
                    <label for="category_id">Kategori</label>
                    <select name="category_id" id="category_id" required>
                        <option value="">Pilih kategori</option>
                        @foreach($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}
                            >
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="product-field">
                    <label for="menu_section">Bagian Menu</label>
                    <input
                        type="text"
                        id="menu_section"
                        name="menu_section"
                        value="{{ old('menu_section', $product->menu_section) }}"
                    >
                </div>

                <div class="product-field">
                    <label for="stock">Stok</label>
                    <input
                        type="number"
                        id="stock"
                        name="stock"
                        min="0"
                        value="{{ old('stock', $product->stock ?? 0) }}"
                        required
                    >
                </div>

                <div class="product-field">
                    <label for="price">Harga Utama</label>
                    <input
                        type="number"
                        id="price"
                        name="price"
                        min="0"
                        value="{{ old('price', $product->price) }}"
                    >
                </div>

                <div class="product-field">
                    <label for="price_hot">Harga Panas</label>
                    <input
                        type="number"
                        id="price_hot"
                        name="price_hot"
                        min="0"
                        value="{{ old('price_hot', $product->price_hot) }}"
                    >
                </div>

                <div class="product-field">
                    <label for="price_cold">Harga Dingin</label>
                    <input
                        type="number"
                        id="price_cold"
                        name="price_cold"
                        min="0"
                        value="{{ old('price_cold', $product->price_cold) }}"
                    >
                </div>

                <div class="product-field">
                    <label for="status">Status Produk</label>
                    <select name="status" id="status" required>
                        <option value="aktif" {{ old('status', $product->status) === 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ old('status', $product->status) === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>

            </div>

            <div class="product-field">
                <label for="description">Deskripsi Produk</label>
                <textarea
                    name="description"
                    id="description"
                    rows="4"
                >{{ old('description', $product->description) }}</textarea>
            </div>

            <div class="product-field">
                <label for="image_file">Foto Produk</label>
                <input type="file" name="image_file" id="image_file" accept="image/*">
                <small>Gunakan gambar produk yang jelas dan sesuai.</small>

                @if($isEdit && $product->image)
                    <div style="margin-top:12px;">
                        <img
                            src="{{ asset('storage/' . $product->image) }}"
                            alt="{{ $product->name }}"
                            style="width:110px;height:110px;object-fit:cover;border-radius:10px;"
                        >
                    </div>
                @endif
            </div>

            <div class="product-check">
                <input
                    type="checkbox"
                    name="is_best_seller"
                    id="is_best_seller"
                    value="1"
                    {{ old('is_best_seller', $product->is_best_seller) ? 'checked' : '' }}
                >
                <label for="is_best_seller">Tandai sebagai produk best seller</label>
            </div>

            <div class="product-form-actions">
                <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                    Kembali
                </a>

                <button type="submit" class="btn btn-primary">
                    {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Produk' }}
                </button>
            </div>

        </form>
    </section>
</div>

@endsection
