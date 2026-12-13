
@extends('layouts.app')

@section('title', 'Tambah Pelanggan')
@section('page-title', 'Tambah Pelanggan')
@section('page-subtitle', 'Daftarkan data pelanggan baru')

@section('content')

<style>
    .customer-form-wrap { max-width: 850px; margin: auto; }
    .customer-form-hero {
        padding: 25px;
        margin-bottom: 20px;
        border-radius: 15px;
        background: linear-gradient(120deg,#302018,#684832);
        color: white;
    }
    .customer-form-hero h2 {
        margin: 0 0 6px;
        font-family: 'Playfair Display',serif;
        font-size: 25px;
    }
    .customer-form-hero p {
        margin: 0;
        color: #e4d7cb;
        font-size: 12px;
    }
    .customer-form-card {
        padding: 25px;
        border: 1px solid #ece4dc;
        border-radius: 15px;
        background: white;
        box-shadow: 0 8px 28px rgba(49,31,20,.04);
    }
    .customer-form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 17px;
    }
    .customer-field { margin-bottom: 17px; }
    .customer-field label {
        display: block;
        margin-bottom: 7px;
        color: #4b3023;
        font-size: 11px;
        font-weight: 800;
    }
    .customer-field input,
    .customer-field textarea {
        width: 100%;
        min-height: 43px;
        padding: 10px 12px;
        border: 1px solid #e7ddd3;
        border-radius: 8px;
        font: inherit;
        font-size: 12px;
    }
    .customer-field textarea { min-height: 90px; }
    .customer-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 22px;
        padding-top: 20px;
        border-top: 1px solid #eee5dc;
    }
    @media(max-width:600px) {
        .customer-form-grid { grid-template-columns: 1fr; gap: 0; }
        .customer-form-card { padding: 17px; }
        .customer-actions { flex-direction: column-reverse; }
        .customer-actions .btn { width: 100%; }
    }
</style>

<div class="customer-form-wrap">

    <div class="customer-form-hero">
        <h2>Tambah Pelanggan</h2>
        <p>Lengkapi informasi pelanggan untuk membuat akun baru.</p>
    </div>

    <section class="customer-form-card">

        <form action="{{ route('admin.customers.store') }}" method="POST">
            @csrf

            <div class="customer-form-grid">

                <div class="customer-field">
                    <label for="name">Nama Lengkap</label>
                    <input
                        type="text"
                        name="name"
                        id="name"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama pelanggan"
                        maxlength="100"
                        autocomplete="name"
                        required
                    >
                </div>

                <div class="customer-field">
                    <label for="phone">Nomor Telepon</label>
                    <input
                        type="text"
                        name="phone"
                        id="phone"
                        value="{{ old('phone') }}"
                        placeholder="Contoh: 08xxxxxxxxxx"
                        maxlength="20"
                        autocomplete="tel"
                    >
                </div>

                <div class="customer-field">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        name="email"
                        id="email"
                        value="{{ old('email') }}"
                        placeholder="Contoh: pelanggan@email.com"
                        maxlength="100"
                        autocomplete="email"
                        required
                    >
                </div>

                <div class="customer-field">
                    <label for="password">Password (minimal 8 karakter)</label>
                    <input
                        type="password"
                        name="password"
                        id="password"
                        placeholder="Minimal 8 karakter"
                        minlength="8"
                        autocomplete="new-password"
                        required
                    >
                </div>

                <div class="customer-field">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input
                        type="password"
                        name="password_confirmation"
                        id="password_confirmation"
                        placeholder="Ulangi password"
                        minlength="8"
                        autocomplete="new-password"
                        required
                    >
                </div>

            </div>

            <div class="customer-field">
                <label for="address">Alamat</label>
                <textarea
                    name="address"
                    id="address"
                    rows="3"
                    autocomplete="street-address"
                >{{ old('address') }}</textarea>
            </div>

            <div class="customer-actions">
                <a href="{{ route('admin.customers.index') }}" class="btn btn-secondary">
                    Kembali
                </a>

                <button type="submit" class="btn btn-primary">
                    Simpan Pelanggan
                </button>
            </div>

        </form>
    </section>
</div>

@endsection
