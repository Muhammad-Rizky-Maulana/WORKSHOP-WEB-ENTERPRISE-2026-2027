@extends('layouts.app')

@section('title', 'Pesan ' . $product->name)

@section('page-title', 'Pesan Menu')

@section('page-subtitle', 'Lengkapi pesanan kamu di BrewPoint')

@section('content')

<div style="
    max-width: 950px;
    margin: 0 auto;
">

    @if(session('error'))
        <div style="
            margin-bottom: 18px;
            padding: 14px 16px;
            border-radius: 10px;
            background: #fff1f1;
            color: #a33a3a;
        ">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div style="
            margin-bottom: 18px;
            padding: 14px 16px;
            border-radius: 10px;
            background: #fff1f1;
            color: #a33a3a;
        ">
            <strong>Periksa kembali:</strong>

            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div style="
        display: grid;
        grid-template-columns: 320px 1fr;
        gap: 28px;
        padding: 25px;
        background: white;
        border: 1px solid #eee4da;
        border-radius: 20px;
        box-shadow: 0 8px 28px rgba(56,37,27,.07);
    ">

        {{-- GAMBAR PRODUK --}}
        <div style="
            height: 320px;
            border-radius: 16px;
            overflow: hidden;
            background: #f3eae1;
            display: flex;
            align-items: center;
            justify-content: center;
        ">

            @if($product->image)

                <img
                    src="{{ asset('storage/' . ltrim($product->image, '/')) }}"
                    alt="{{ $product->name }}"
                    style="
                        width: 100%;
                        height: 100%;
                        object-fit: cover;
                    "
                >

            @else

                <div style="
                    text-align: center;
                    color: #8d705b;
                    font-size: 55px;
                ">
                    ☕

                    <div style="
                        font-size: 12px;
                        margin-top: 10px;
                    ">
                        Foto belum tersedia
                    </div>
                </div>

            @endif

        </div>


        {{-- INFORMASI PRODUK --}}
        <div>

            <div style="
                margin-bottom: 8px;
                color: #9a7b63;
                font-size: 11px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: .8px;
            ">
                {{ $product->menu_section ?: 'Menu BrewPoint' }}
            </div>

            <h2 style="
                margin: 0 0 8px;
                color: #38251b;
                font-family: 'Playfair Display', serif;
                font-size: 30px;
            ">
                {{ $product->name }}
            </h2>

            <p style="
                color: #887c73;
                font-size: 13px;
                line-height: 1.6;
            ">
                {{ $product->description ?: 'Pilihan menu spesial dari BrewPoint.' }}
            </p>

            <div style="
                margin: 20px 0;
                color: #6f4e37;
                font-size: 23px;
                font-weight: 700;
            ">
                Rp{{ number_format((float) $displayPrice, 0, ',', '.') }}
            </div>


            {{-- FORM PESAN --}}
            <form
                action="{{ route('orders.store', $product->id) }}"
                method="POST"
            >

                @csrf


                {{-- JUMLAH --}}
                <div style="margin-bottom: 17px;">

                    <label
                        for="quantity"
                        style="
                            display: block;
                            margin-bottom: 7px;
                            color: #493023;
                            font-size: 13px;
                            font-weight: 700;
                        "
                    >
                        Jumlah Pesanan
                    </label>

                    <input
                        type="number"
                        id="quantity"
                        name="quantity"
                        min="1"
                        max="{{ $product->stock }}"
                        value="{{ old('quantity', 1) }}"
                        required
                        style="
                            width: 100%;
                            padding: 12px 14px;
                            border: 1px solid #e5d9ce;
                            border-radius: 10px;
                        "
                    >

                    <small style="color: #9a8b80;">
                        Stok tersedia: {{ $product->stock }}
                    </small>

                </div>


                {{-- MEJA --}}
                <div style="margin-bottom: 17px;">

                    <label
                        for="meja_id"
                        style="
                            display: block;
                            margin-bottom: 7px;
                            color: #493023;
                            font-size: 13px;
                            font-weight: 700;
                        "
                    >
                        Pilih Meja
                    </label>

                    <select
                        name="meja_id"
                        id="meja_id"
                        required
                        style="
                            width: 100%;
                            padding: 12px 14px;
                            border: 1px solid #e5d9ce;
                            border-radius: 10px;
                        "
                    >

                        <option value="">
                            -- Pilih Meja --
                        </option>

                        @foreach($mejas as $meja)

                            <option
                                value="{{ $meja->id }}"
                                {{ old('meja_id') == $meja->id ? 'selected' : '' }}
                            >
                                {{ $meja->nomor_meja }}
                                — {{ $meja->kapasitas }} orang
                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- PEMBAYARAN --}}
                <div style="margin-bottom: 17px;">

                    <label
                        for="payment_method"
                        style="
                            display: block;
                            margin-bottom: 7px;
                            color: #493023;
                            font-size: 13px;
                            font-weight: 700;
                        "
                    >
                        Metode Pembayaran
                    </label>

                    <select
                        name="payment_method"
                        id="payment_method"
                        required
                        style="
                            width: 100%;
                            padding: 12px 14px;
                            border: 1px solid #e5d9ce;
                            border-radius: 10px;
                        "
                    >

                        <option value="">
                            -- Pilih Pembayaran --
                        </option>

                        <option
                            value="Cash"
                            {{ old('payment_method') === 'Cash' ? 'selected' : '' }}
                        >
                            Cash
                        </option>

                        <option
                            value="QRIS"
                            {{ old('payment_method') === 'QRIS' ? 'selected' : '' }}
                        >
                            QRIS
                        </option>

                        <option
                            value="Transfer"
                            {{ old('payment_method') === 'Transfer' ? 'selected' : '' }}
                        >
                            Transfer
                        </option>

                    </select>

                </div>


                {{-- NOMOR HP --}}
                <div style="margin-bottom: 20px;">

                    <label
                        for="phone"
                        style="
                            display: block;
                            margin-bottom: 7px;
                            color: #493023;
                            font-size: 13px;
                            font-weight: 700;
                        "
                    >
                        Nomor HP
                    </label>

                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        value="{{ old('phone') }}"
                        placeholder="Contoh: 081234567890"
                        style="
                            width: 100%;
                            padding: 12px 14px;
                            border: 1px solid #e5d9ce;
                            border-radius: 10px;
                        "
                    >

                </div>


                {{-- INFORMASI --}}
                <div style="
                    padding: 12px 14px;
                    margin-bottom: 20px;
                    border-radius: 10px;
                    background: #faf4ed;
                    color: #6f6258;
                    font-size: 12px;
                    line-height: 1.5;
                ">
                    Setelah pesanan dikonfirmasi, pesanan akan langsung masuk
                    ke sistem kasir. Pembayaran menunggu konfirmasi dari kasir.
                </div>


                {{-- TOMBOL --}}
                <div style="
                    display: flex;
                    gap: 10px;
                ">

                    <a
                        href="{{ route('menu') }}"
                        style="
                            display: inline-flex;
                            align-items: center;
                            justify-content: center;
                            padding: 13px 18px;
                            border: 1px solid #e5d9ce;
                            border-radius: 10px;
                            color: #6f4e37;
                            background: white;
                            font-size: 13px;
                            font-weight: 700;
                        "
                    >
                        Kembali
                    </a>

                    <button
                        type="submit"
                        style="
                            flex: 1;
                            padding: 13px 18px;
                            border: 0;
                            border-radius: 10px;
                            background: #6f4e37;
                            color: white;
                            font-size: 13px;
                            font-weight: 700;
                        "
                    >
                        Konfirmasi Pesanan
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection