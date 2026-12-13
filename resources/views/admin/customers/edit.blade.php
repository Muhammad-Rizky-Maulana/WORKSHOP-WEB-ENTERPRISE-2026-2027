
@extends('layouts.app')

@section('title', 'Edit Pelanggan')
@section('page-title', 'Edit Pelanggan')
@section('page-subtitle', 'Perbarui informasi pelanggan')

@section('content')
<div class="panel" style="max-width: 800px;">
    <h3 class="panel-title">Form Edit Pelanggan</h3>
    <p class="panel-description">Perbarui informasi pelanggan di bawah ini.</p>

    <form action="{{ route('admin.customers.update', $customer) }}" method="POST">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 18px;">
            <label for="name">Nama Pelanggan *</label>
            <input
                type="text"
                id="name"
                name="name"
                class="form-control"
                value="{{ old('name', $customer->name) }}"
                maxlength="100"
                required
            >
        </div>

        <div style="margin-bottom: 18px;">
            <label for="phone">Nomor Telepon</label>
            <input
                type="text"
                id="phone"
                name="phone"
                class="form-control"
                value="{{ old('phone', $customer->phone) }}"
                maxlength="20"
            >
        </div>

        <div style="margin-bottom: 18px;">
            <label for="email">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                class="form-control"
                value="{{ old('email', $customer->email) }}"
                maxlength="100"
            >
        </div>

        <div style="margin-bottom: 22px;">
            <label for="address">Alamat</label>
            <textarea
                id="address"
                name="address"
                class="form-control"
                rows="4"
                maxlength="500"
            >{{ old('address', $customer->address) }}</textarea>
        </div>

        <div class="row" style="gap: 10px; flex-wrap: wrap;">
            <button type="submit" class="btn">Simpan Perubahan</button>

            <a href="{{ route('admin.customers.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection
