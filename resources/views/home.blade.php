
@extends('layouts.app')

@section('title', 'BrewPoint — Coffee & Stories')
@section('page-title', 'BrewPoint')
@section('page-subtitle', 'Temukan kopi favoritmu, nikmati setiap cerita.')

@push('styles')
<style>
.home-page{width:100%;color:#2a1d17}
.home-page *{box-sizing:border-box}
.home-hero{display:grid;grid-template-columns:1.05fr .95fr;min-height:350px;overflow:hidden;border:1px solid #e6d8c9;border-radius:22px;background:linear-gradient(130deg,#f7ede1,#ead6c1);box-shadow:0 12px 30px #38231912}
.hero-copy{display:flex;flex-direction:column;justify-content:center;align-items:flex-start;padding:clamp(25px,4vw,48px)}
.hero-eyebrow,.section-eyebrow{color:#a16f47;font-size:10px;font-weight:800;letter-spacing:2px;text-transform:uppercase}
.hero-eyebrow{padding:8px 13px;margin-bottom:17px;border:1px solid #d8b99c;border-radius:30px;background:#fffaf4}
.hero-greeting{margin:0 0 8px;color:#76543d;font-size:13px}
.hero-title{margin:0 0 15px;color:#291a13;font-family:'Playfair Display',Georgia,serif;font-size:clamp(32px,4vw,48px);line-height:1.15}
.hero-title em{color:#a16f47}
.hero-description{max-width:430px;margin:0 0 24px;color:#756256;font-size:14px;line-height:1.8}
.hero-actions{display:flex;flex-wrap:wrap;gap:10px}
.hero-button,.hero-secondary,.featured-order{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:12px 19px;border-radius:10px;font-size:12px;font-weight:700;text-decoration:none;transition:.2s ease}
.hero-button,.featured-order{background:#533526;color:white}
.hero-button:hover,.featured-order:hover{background:#291a13;color:white;transform:translateY(-2px)}
.hero-secondary{border:1px solid #d6c2ae;background:#fffaf4;color:#533526}
.hero-secondary:hover{background:white;color:#291a13}
.hero-photo{position:relative;min-height:350px;overflow:hidden;background:#382319}
.hero-photo img{width:100%;height:100%;min-height:350px;object-fit:cover}
.hero-photo::after{position:absolute;inset:0;content:"";background:linear-gradient(transparent 40%,#231712a8);pointer-events:none}
.hero-photo-caption{position:absolute;z-index:2;right:20px;bottom:20px;left:20px;padding:15px;border:1px solid #ffffff40;border-radius:12px;background:#231712b8;color:white;backdrop-filter:blur(8px)}
.hero-photo-caption strong{display:block;font-family:'Playfair Display',Georgia,serif;font-size:16px}
.hero-photo-caption span{display:block;margin-top:4px;color:#ead9c6;font-size:12px}
.home-benefits{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;margin:22px 0 38px}
.benefit{display:flex;align-items:center;gap:13px;padding:16px;border:1px solid #e8ddd1;border-radius:14px;background:white}
.benefit-icon,.category-emoji{display:grid;flex-shrink:0;width:44px;height:44px;place-items:center;border-radius:12px;background:#f1e3d4;font-size:21px}
.benefit strong{display:block;color:#291a13;font-size:13px}
.benefit span{display:block;margin-top:4px;color:#827267;font-size:11px}
.home-section{margin-bottom:40px}
.section-heading{display:flex;align-items:flex-end;justify-content:space-between;gap:15px;margin-bottom:19px}
.section-title{margin:5px 0 0;color:#291a13;font-family:'Playfair Display',Georgia,serif;font-size:clamp(24px,3vw,32px)}
.section-description{margin:6px 0 0;color:#827267;font-size:13px}
.text-link{flex-shrink:0;padding:10px 15px;border:1px solid #e6d8c9;border-radius:30px;background:white;color:#533526;font-size:12px;font-weight:700;text-decoration:none}
.text-link:hover{border-color:#b67b4f;color:#291a13}
.category-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:15px}
.category-card{position:relative;display:flex;min-height:140px;flex-direction:column;justify-content:space-between;padding:18px;border:1px solid #e8ddd1;border-radius:15px;background:white;text-decoration:none;transition:.2s ease}
.category-card:hover{border-color:#c89f78;background:#fcf6ee;transform:translateY(-3px)}
.category-name{color:#291a13;font-family:'Playfair Display',Georgia,serif;font-size:18px;font-weight:700}
.category-sub{margin-top:4px;color:#827267;font-size:11px}
.category-arrow{position:absolute;right:15px;bottom:15px;display:grid;width:29px;height:29px;place-items:center;border-radius:50%;background:#f3e9de;color:#76543d}
.featured-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px}
.featured-card{display:flex;min-width:0;flex-direction:column;overflow:hidden;border:1px solid #e8ddd1;border-radius:18px;background:white;box-shadow:0 8px 22px #3823190d;transition:.2s ease}
.featured-card:hover{transform:translateY(-4px);box-shadow:0 14px 30px #38231918}
.featured-image{position:relative;display:grid;height:225px;overflow:hidden;place-items:center;background:#efe3d5}
.featured-image img{display:block;width:100%;height:100%;object-fit:cover;transition:transform .4s ease}
.featured-card:hover .featured-image img{transform:scale(1.05)}
.featured-image-placeholder{display:flex;width:100%;height:100%;flex-direction:column;align-items:center;justify-content:center;gap:9px;color:#8e6c4e;font-size:35px}
.featured-image-placeholder span{font-size:12px;font-weight:600}
.featured-badge,.featured-stock-badge{position:absolute;z-index:2;top:12px;padding:6px 10px;border-radius:30px;font-size:10px;font-weight:700}
.featured-badge{left:12px;background:#49382e;color:#f4dcc2}
.featured-stock-badge{right:12px;background:#e7f6ee;color:#1f6e4a}
.featured-stock-badge.out{background:#fdf0ee;color:#a83228}
.featured-info{display:flex;flex:1;flex-direction:column;padding:18px}
.featured-category{margin-bottom:7px;color:#a16f47;font-size:10px;font-weight:800;letter-spacing:1px;text-transform:uppercase}
.featured-name{margin:0 0 8px;color:#291a13;font-size:16px;font-weight:800}
.featured-desc{display:-webkit-box;margin:0 0 15px;overflow:hidden;color:#827267;font-size:12px;line-height:1.7;-webkit-box-orient:vertical;-webkit-line-clamp:2}
.featured-bottom{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-top:auto;padding-top:14px;border-top:1px solid #f0e7de}
.featured-price{color:#533526;font-size:15px;font-weight:800}
.featured-order{padding:10px 13px;white-space:nowrap}
.empty-featured{grid-column:1/-1;padding:35px;border:1px dashed #d8c6b5;border-radius:15px;background:white;color:#827267;text-align:center}
.home-cta{display:flex;align-items:center;justify-content:space-between;gap:20px;padding:30px;border-radius:19px;background:linear-gradient(120deg,#231712,#533526);color:white}
.home-cta h2{margin:0 0 8px;font-family:'Playfair Display',Georgia,serif;font-size:26px}
.home-cta p{margin:0;color:#ead9c6;font-size:13px;line-height:1.7}
.home-cta .hero-button{flex-shrink:0;background:#e7c7a5;color:#291a13}
@media(max-width:1000px){.category-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.featured-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:700px){.home-hero{grid-template-columns:1fr}.hero-photo{min-height:230px}.hero-photo img{min-height:230px}.home-benefits{grid-template-columns:1fr}.home-cta{align-items:flex-start;flex-direction:column}}
@media(max-width:520px){.featured-grid,.category-grid{grid-template-columns:1fr}.section-heading{align-items:flex-start;flex-direction:column}.hero-actions,.hero-actions a{width:100%}.featured-image{height:220px}}
</style>
@endpush

@section('content')

@php
    $featuredProducts = isset($products)
        ? collect($products)->take(3)
        : collect();
@endphp

<div class="home-page">

    <section class="home-hero">
        <div class="hero-copy">
            <div class="hero-eyebrow">Coffee &amp; Stories</div>

            @auth
                <p class="hero-greeting">
                    Halo, {{ auth()->user()->name }}
                </p>
            @endauth

            <h1 class="hero-title">
                Temukan Rasa,<br>
                Nikmati <em>Cerita.</em>
            </h1>

            <p class="hero-description">
                Dari aroma espresso hingga minuman favoritmu,
                temukan teman terbaik untuk setiap momen di BrewPoint.
            </p>

            <div class="hero-actions">
                @if(auth()->check() && auth()->user()->role === 'kasir')
                    @if(Route::has('admin.orders.index'))
                        <a href="{{ route('admin.orders.index') }}" class="hero-button">
                            Pesanan Masuk →
                        </a>
                    @endif

                @elseif(!auth()->check() || auth()->user()->role === 'pelanggan')
                    <a href="{{ route('menu') }}" class="hero-button">
                        Pesan Sekarang →
                    </a>

                    @if(auth()->check() && auth()->user()->role === 'pelanggan' && Route::has('orders.mine'))
                        <a href="{{ route('orders.mine') }}" class="hero-secondary">
                            Pesanan Saya
                        </a>
                    @endif

                    @guest
                        @if(Route::has('login'))
                            <a href="{{ route('login') }}" class="hero-secondary">
                                Masuk ke Akun
                            </a>
                        @endif
                    @endguest
                @endif
            </div>
        </div>

        <div class="hero-photo">
            <img
                src="https://images.unsplash.com/photo-1442512595331-e89e73853f31?auto=format&fit=crop&w=1200&q=85"
                alt="Suasana kopi BrewPoint"
                onerror="this.style.display='none';"
            >

            <div class="hero-photo-caption">
                <strong>Your Daily Coffee Ritual</strong>
                <span>Dibuat untuk menemani harimu.</span>
            </div>
        </div>
    </section>

    <section class="home-benefits">
        <div class="benefit">
            <div class="benefit-icon">☕</div>
            <div>
                <strong>Rasa Berkualitas</strong>
                <span>Menu pilihan untuk setiap selera</span>
            </div>
        </div>

        <div class="benefit">
            <div class="benefit-icon">♡</div>
            <div>
                <strong>Dibuat dengan Sepenuh Hati</strong>
                <span>Setiap cangkir punya cerita</span>
            </div>
        </div>

        <div class="benefit">
            <div class="benefit-icon">✦</div>
            <div>
                <strong>Mudah Dipesan</strong>
                <span>Pilih menu favorit dengan praktis</span>
            </div>
        </div>
    </section>

    <section class="home-section">
        <div class="section-heading">
            <div>
                <div class="section-eyebrow">Explore Our Menu</div>
                <h2 class="section-title">Apa yang kamu inginkan?</h2>
                <p class="section-description">
                    Pilih kategori dan temukan favoritmu.
                </p>
            </div>

            <a href="{{ route('menu') }}" class="text-link">
                Semua Menu →
            </a>
        </div>

        <div class="category-grid">
            <a href="{{ route('menu', ['kategori' => 'Kopi']) }}" class="category-card">
                <div class="category-emoji">☕</div>
                <div>
                    <div class="category-name">Kopi</div>
                    <div class="category-sub">Espresso, latte, &amp; racikan khas</div>
                </div>
                <span class="category-arrow">↗</span>
            </a>

            <a href="{{ route('menu', ['kategori' => 'Non-Kopi']) }}" class="category-card">
                <div class="category-emoji">🥤</div>
                <div>
                    <div class="category-name">Non-Kopi</div>
                    <div class="category-sub">Matcha, cokelat, &amp; minuman segar</div>
                </div>
                <span class="category-arrow">↗</span>
            </a>

            <a href="{{ route('menu', ['kategori' => 'Makanan']) }}" class="category-card">
                <div class="category-emoji">🍽️</div>
                <div>
                    <div class="category-name">Makanan</div>
                    <div class="category-sub">Sajian utama pengisi energi</div>
                </div>
                <span class="category-arrow">↗</span>
            </a>

            <a href="{{ route('menu', ['kategori' => 'Snack']) }}" class="category-card">
                <div class="category-emoji">🥐</div>
                <div>
                    <div class="category-name">Snack</div>
                    <div class="category-sub">Pastry &amp; teman santai ngopi</div>
                </div>
                <span class="category-arrow">↗</span>
            </a>
        </div>
    </section>

    <section class="home-section">
        <div class="section-heading">
            <div>
                <div class="section-eyebrow">Customer Favorites</div>
                <h2 class="section-title">Pilihan untukmu</h2>
                <p class="section-description">
                    Lihat menu yang tersedia di BrewPoint.
                </p>
            </div>

            <a href="{{ route('menu') }}" class="text-link">
                Lihat Semua →
            </a>
        </div>

        <div class="featured-grid">
            @forelse($featuredProducts as $product)
                @php
                    $categoryName = $product->menu_section
                        ?: optional($product->category)->name
                        ?: 'Menu BrewPoint';

                    $imageRaw = trim((string) ($product->image ?? ''));
                    $imageUrl = null;

                    if ($imageRaw !== '') {
                        if (filter_var($imageRaw, FILTER_VALIDATE_URL)) {
                            $imageUrl = $imageRaw;
                        } else {
                            $imagePath = str_replace('\\', '/', $imageRaw);
                            $imagePath = ltrim($imagePath, '/');

                            // Hilangkan awalan folder yang mungkin tersimpan di database.
                            $imagePath = preg_replace('#^(public/|storage/)+#i', '', $imagePath);

                            // Lokasi utama: storage/app/public.
                            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($imagePath)) {
                                $imageUrl = \Illuminate\Support\Facades\Storage::disk('public')->url($imagePath);
                            }
                            // Lokasi alternatif: public/products atau folder public lainnya.
                            elseif (file_exists(public_path($imagePath))) {
                                $imageUrl = asset($imagePath);
                            }
                            // Lokasi alternatif: public/storage.
                            elseif (file_exists(public_path('storage/' . $imagePath))) {
                                $imageUrl = asset('storage/' . $imagePath);
                            }
                        }
                    }

                    $price = $product->price
                        ?? $product->price_hot
                        ?? $product->price_cold
                        ?? 0;

                    $isAvailable =
                        ($product->status ?? 'aktif') === 'aktif'
                        && ($product->stock ?? 0) > 0;
                @endphp

                <article class="featured-card">
                    <div class="featured-image">
                        @if($imageUrl)
                            <img
                                src="{{ $imageUrl }}"
                                alt="{{ $product->name }}"
                                loading="lazy"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                            >

                            <div class="featured-image-placeholder" style="display:none">
                                ☕
                                <span>Gambar belum tersedia</span>
                            </div>
                        @else
                            <div class="featured-image-placeholder">
                                ☕
                                <span>Gambar belum tersedia</span>
                            </div>
                        @endif

                        @if($product->is_best_seller ?? false)
                            <span class="featured-badge">★ Favorit</span>
                        @endif

                        <span class="featured-stock-badge {{ $isAvailable ? '' : 'out' }}">
                            {{ $isAvailable ? 'Tersedia' : 'Habis' }}
                        </span>
                    </div>

                    <div class="featured-info">
                        <div class="featured-category">
                            {{ $categoryName }}
                        </div>

                        <h3 class="featured-name">
                            {{ $product->name }}
                        </h3>

                        <p class="featured-desc">
                            {{ $product->description ?: 'Racikan menu pilihan terbaik dari dapur BrewPoint untuk menemani harimu.' }}
                        </p>

                        <div class="featured-bottom">
                            <div class="featured-price">
                                Rp{{ number_format((float) $price, 0, ',', '.') }}
                            </div>

                            <a href="{{ route('menu') }}" class="featured-order">
                                Lihat Menu →
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="empty-featured">
                    <p>Belum ada produk yang bisa ditampilkan.</p>
                    <a href="{{ route('menu') }}" class="text-link">
                        Jelajahi Menu →
                    </a>
                </div>
            @endforelse
        </div>
    </section>

    <section class="home-cta">
        <div>
            <h2>Secangkir kopi, sejuta cerita.</h2>
            <p>
                Temukan minuman dan makanan favoritmu.
                Pesan pilihanmu melalui menu BrewPoint.
            </p>
        </div>

        <a href="{{ route('menu') }}" class="hero-button">
            Lihat Menu →
        </a>
    </section>

</div>
@endsection
