
@extends('layouts.app')

@section('title', 'Kelola Produk')
@section('page-title', 'Kelola Produk')
@section('page-subtitle', 'Kelola menu dan persediaan BrewPoint')

@section('content')
<style>
    .bp-index, .bp-index * { box-sizing:border-box; }
    .bp-index { width:100%; min-width:0; color:#392c25; }
    .bp-index-header { display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px; margin-bottom:22px; }
    .bp-index-header h2 { margin:0 0 6px; font-family:'Playfair Display',serif; font-size:27px; }
    .bp-index-header p { margin:0; color:#82766e; font-size:13px; }
    .bp-index-btn { display:inline-flex; justify-content:center; align-items:center; min-height:39px; padding:10px 14px; border:0; border-radius:8px; font-family:'DM Sans',sans-serif; font-size:12px; font-weight:700; text-decoration:none; white-space:nowrap; cursor:pointer; }
    .bp-index-add, .bp-index-edit { background:#5b3928; color:#fff; }
    .bp-index-add:hover, .bp-index-edit:hover { background:#382319; color:#fff; }
    .bp-index-delete { background:#b84236; color:#fff; }
    .bp-index-delete:hover { background:#96352b; color:#fff; }
    .bp-index-card { width:100%; min-width:0; padding:20px; border:1px solid #e8ded4; border-radius:14px; background:#fff; box-shadow:0 8px 25px rgba(65,42,28,.05); }
    .bp-index-scroll { width:100%; overflow-x:auto; border:1px solid #eee5dc; border-radius:9px; }
    .bp-index-table { width:100%; min-width:850px; border-collapse:collapse; }
    .bp-index-table th { padding:15px 13px; background:#f8f3ed; color:#4a3022; font-size:12px; font-weight:700; text-align:left; white-space:nowrap; }
    .bp-index-table td { padding:14px 13px; border-top:1px solid #eee5dc; color:#51443c; font-size:12px; vertical-align:middle; }
    .bp-index-table tbody tr:hover { background:#fdfbf8; }
    .bp-index-photo { display:block; width:62px; height:62px; border:1px solid #eee5dc; border-radius:9px; background:#f8f3ed; object-fit:cover; }
    .bp-index-no-photo { display:flex; align-items:center; justify-content:center; width:62px; height:62px; padding:5px; border-radius:9px; background:#f1e8df; color:#795548; font-size:10px; text-align:center; line-height:1.4; }
    .bp-index-name { min-width:140px; color:#382319; font-size:13px; font-weight:700; }
    .bp-index-category { display:inline-block; padding:5px 9px; border-radius:20px; background:#f4eee7; color:#795548; font-size:11px; }
    .bp-index-price { color:#382319; font-weight:700; white-space:nowrap; }
    .bp-index-status { display:inline-block; padding:5px 9px; border-radius:20px; background:#eaf5ec; color:#2f7651; font-size:11px; font-weight:700; text-transform:capitalize; white-space:nowrap; }
    .bp-index-status.off { background:#f8e9e7; color:#b84236; }
    .bp-index-actions { display:flex; align-items:center; justify-content:flex-start; flex-wrap:nowrap; gap:8px; min-width:185px; }
    .bp-index-actions form { display:inline-flex; margin:0; padding:0; }
    .bp-index-empty { padding:32px!important; color:#82766e!important; text-align:center; }
    .bp-index-pagination { display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:14px; margin-top:20px; padding-top:18px; border-top:1px solid #eee5dc; }
    .bp-index-page-info { color:#82766e; font-size:12px; }
    .bp-index-page-links { display:flex; align-items:center; flex-wrap:wrap; gap:6px; }
    .bp-index-page-links a, .bp-index-page-links span { display:inline-flex; align-items:center; justify-content:center; min-width:36px; min-height:36px; padding:7px 11px; border:1px solid #e8ded4; border-radius:7px; background:#fff; color:#5b3928; font-size:12px; text-decoration:none; }
    .bp-index-page-links a:hover { background:#f8f3ed; }
    .bp-index-page-links .current { border-color:#5b3928; background:#5b3928; color:#fff; }
    .bp-index-page-links .disabled { color:#b9ada3; background:#faf8f5; }

    @media(max-width:650px) {
        .bp-index-card { padding:12px; }
        .bp-index-header { align-items:stretch; flex-direction:column; }
        .bp-index-add { width:100%; }
        .bp-index-pagination { align-items:flex-start; flex-direction:column; }
    }
</style>

<div class="bp-index">

    <div class="bp-index-header">
        <div>
            <h2>Kelola Produk</h2>
            <p>Kelola menu, foto produk, harga, dan persediaan BrewPoint.</p>
        </div>

        <a href="{{ route('admin.products.create') }}" class="bp-index-btn bp-index-add">
            + Tambah Produk
        </a>
    </div>

    <div class="bp-index-card">

        <div class="bp-index-scroll">

            <table class="bp-index-table">

                <thead>
                    <tr>
                        <th>Gambar</th>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($products as $product)

                        @php
                            $fallbackImage = asset('images/products/' . $product->id . '.jpg');

                            if ($product->image) {
                                $primaryImage = \Illuminate\Support\Str::startsWith(
                                    $product->image,
                                    ['http://', 'https://']
                                )
                                    ? $product->image
                                    : asset('storage/' . ltrim($product->image, '/'));
                            } else {
                                $primaryImage = $fallbackImage;
                            }
                        @endphp

                        <tr>

                            <td>
                                <img
                                    class="bp-index-photo"
                                    src="{{ $primaryImage }}"
                                    data-fallback="{{ $fallbackImage }}"
                                    alt="{{ $product->name }}"
                                    loading="lazy"
                                    onerror="
                                        if (this.dataset.fallback && this.src !== this.dataset.fallback) {
                                            this.src = this.dataset.fallback;
                                        } else {
                                            this.style.display = 'none';
                                            this.nextElementSibling.style.display = 'flex';
                                        }
                                    "
                                >

                                <div
                                    class="bp-index-no-photo"
                                    style="display:none;"
                                >
                                    Belum ada gambar
                                </div>
                            </td>

                            <td>
                                <div class="bp-index-name">
                                    {{ $product->name }}
                                </div>
                            </td>

                            <td>
                                <span class="bp-index-category">
                                    {{ $product->category->name ?? '-' }}
                                </span>
                            </td>

                            <td class="bp-index-price">
                                Rp {{ number_format($product->price ?? $product->price_hot ?? $product->price_cold ?? 0, 0, ',', '.') }}
                            </td>

                            <td>
                                {{ $product->stock }}
                            </td>

                            <td>
                                <span class="bp-index-status {{ strtolower($product->status ?? 'aktif') === 'nonaktif' ? 'off' : '' }}">
                                    {{ $product->status ?? 'aktif' }}
                                </span>
                            </td>

                            <td>
                                <div class="bp-index-actions">

                                    <a
                                        class="bp-index-btn bp-index-edit"
                                        href="{{ route('admin.products.edit', $product) }}"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.products.destroy', $product) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menonaktifkan atau menghapus produk ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="bp-index-btn bp-index-delete"
                                        >
                                            Nonaktifkan
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="bp-index-empty">
                                Belum ada produk. Klik Tambah Produk untuk menambahkan menu.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @if ($products->hasPages())

            <div class="bp-index-pagination">

                <div class="bp-index-page-info">
                    Menampilkan {{ $products->firstItem() }}–{{ $products->lastItem() }}
                    dari {{ $products->total() }} produk
                </div>

                <div class="bp-index-page-links">

                    @if ($products->onFirstPage())
                        <span class="disabled">‹ Sebelumnya</span>
                    @else
                        <a href="{{ $products->previousPageUrl() }}">
                            ‹ Sebelumnya
                        </a>
                    @endif

                    @for ($page = 1; $page <= $products->lastPage(); $page++)

                        @if ($page == $products->currentPage())
                            <span class="current">{{ $page }}</span>
                        @else
                            <a href="{{ $products->url($page) }}">
                                {{ $page }}
                            </a>
                        @endif

                    @endfor

                    @if ($products->hasMorePages())
                        <a href="{{ $products->nextPageUrl() }}">
                            Berikutnya ›
                        </a>
                    @else
                        <span class="disabled">Berikutnya ›</span>
                    @endif

                </div>

            </div>

        @endif

    </div>

</div>
@endsection
