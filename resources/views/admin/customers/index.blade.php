
@extends('layouts.app')

@section('title', 'Data Pelanggan')
@section('page-title', 'Data Pelanggan')
@section('page-subtitle', 'Kelola informasi pelanggan BrewPoint')

@section('content')

<style>
    .customer-index-hero {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 25px;
        margin-bottom: 20px;
        border-radius: 15px;
        background: linear-gradient(120deg,#302018,#684832);
        color: white;
    }
    .customer-index-hero h2 {
        margin: 0 0 5px;
        font-family: 'Playfair Display',serif;
        font-size: 25px;
    }
    .customer-index-hero p {
        margin: 0;
        color: #e4d7cb;
        font-size: 12px;
    }
    .customer-search {
        display: flex;
        gap: 9px;
        margin-bottom: 18px;
    }
    .customer-search input {
        flex: 1;
        min-width: 0;
        min-height: 42px;
        padding: 10px 13px;
        border: 1px solid #e7ddd3;
        border-radius: 8px;
        font-family: inherit;
        font-size: 12px;
    }
    .customer-table-card {
        overflow: hidden;
        border: 1px solid #ece4dc;
        border-radius: 14px;
        background: white;
        box-shadow: 0 8px 28px rgba(49,31,20,.04);
    }
    .customer-name {
        color: #4b3023;
        font-weight: 800;
    }
    .customer-address {
        max-width: 230px;
        color: #8b7d72;
        font-size: 11px;
        line-height: 1.6;
    }
    .customer-action-group {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }
    .customer-action-group .btn {
        min-height: 32px;
        padding: 7px 10px;
        font-size: 10px;
    }
    .customer-empty {
        padding: 35px 15px;
        color: #8b7d72;
        text-align: center;
    }
    @media(max-width:600px) {
        .customer-index-hero {
            align-items: flex-start;
            flex-direction: column;
        }
        .customer-search { flex-direction: column; }
    }
</style>

<div class="customer-index-hero">
    <div>
        <h2>Daftar Pelanggan</h2>
        <p>Informasi dan data akun pelanggan.</p>
    </div>

    <a href="{{ route('admin.customers.create') }}" class="btn btn-primary" style="background:#fff;color:#4b3023;">
        + Tambah Pelanggan
    </a>
</div>

<form action="{{ route('admin.customers.index') }}" method="GET" class="customer-search">
    <input
        type="text"
        name="search"
        value="{{ $search }}"
        placeholder="Cari nama, email, atau nomor telepon..."
    >

    <button type="submit" class="btn btn-primary">Cari Pelanggan</button>

    @if($search)
        <a href="{{ route('admin.customers.index') }}" class="btn btn-secondary">Reset</a>
    @endif
</form>

<section class="customer-table-card">

    <div class="table-wrap" style="border:0;border-radius:0;">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Pelanggan</th>
                    <th>Telepon</th>
                    <th>Email</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($customers as $customer)
                    <tr>
                        <td>{{ $customers->firstItem() + $loop->index }}</td>

                        <td>
                            <span class="customer-name">{{ $customer->name }}</span>
                        </td>

                        <td>{{ $customer->phone ?? '-' }}</td>

                        <td>{{ $customer->email }}</td>

                        <td>
                            <div class="customer-address">
                                {{ $customer->address ?? '-' }}
                            </div>
                        </td>

                        <td>
                            <div class="customer-action-group">
                                <a
                                    href="{{ route('admin.customers.edit', $customer) }}"
                                    class="btn btn-secondary"
                                >
                                    Edit
                                </a>

                                <form
                                    action="{{ route('admin.customers.destroy', $customer) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus pelanggan ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="customer-empty">
                                Belum ada data pelanggan yang ditemukan.
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(method_exists($customers, 'links'))
        <div style="padding:17px;">
            {{ $customers->links() }}
        </div>
    @endif

</section>

@endsection
