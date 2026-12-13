<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - BrewPoint</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f8f5f1;
            color: #30251f;
        }

        main {
            max-width: 750px;
            margin: 35px auto;
            padding: 30px;
            background: white;
            border-radius: 14px;
        }

        label {
            display: block;
            margin: 17px 0 7px;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font: inherit;
        }

        textarea { min-height: 90px; }

        .btn {
            display: inline-block;
            margin-top: 20px;
            background: #70452c;
            color: white;
            padding: 12px 18px;
            border: 0;
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
        }

        .back {
            color: #70452c;
            text-decoration: none;
        }

        .error {
            color: #b42318;
            font-size: 14px;
        }

        .current-image {
            max-width: 180px;
            display: block;
            margin-top: 10px;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<main>
    <a class="back" href="{{ route('admin.products.index') }}">
        ← Kembali ke Produk
    </a>

    <h1>Edit Produk</h1>
    <p>Ubah informasi menu cafe.</p>

    @if ($errors->any())
        <div class="error">
            <strong>Periksa kembali data berikut:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ route('admin.products.update', $product) }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <label>Nama Produk</label>
        <input type="text" name="name"
               value="{{ old('name', $product->name) }}" required>

        <label>Kategori</label>
        <select name="category_id" required>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    @selected(old('category_id', $product->category_id) == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <label>Menu Section</label>
        <input type="text" name="menu_section"
               value="{{ old('menu_section', $product->menu_section) }}"
               required>

        <label>Deskripsi</label>
        <textarea name="description">{{ old('description', $product->description) }}</textarea>

        <label>Harga</label>
        <input type="number" name="price" min="0" step="0.01"
               value="{{ old('price', $product->price) }}">

        <label>Harga Hot</label>
        <input type="number" name="price_hot" min="0" step="0.01"
               value="{{ old('price_hot', $product->price_hot) }}">

        <label>Harga Cold</label>
        <input type="number" name="price_cold" min="0" step="0.01"
               value="{{ old('price_cold', $product->price_cold) }}">

        <label>Stok</label>
        <input type="number" name="stock" min="0"
               value="{{ old('stock', $product->stock ?? 0) }}">

        <label>Gambar Produk</label>
        <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp">

        @if ($product->image)
            <img class="current-image"
                 src="{{ asset('storage/' . $product->image) }}"
                 alt="{{ $product->name }}">
            <p>Biarkan kosong jika tidak ingin mengganti gambar.</p>
        @endif

        <label>Status</label>
        <select name="status" required>
            <option value="aktif"
                @selected(old('status', $product->status) == 'aktif')>
                Aktif
            </option>

            <option value="nonaktif"
                @selected(old('status', $product->status) == 'nonaktif')>
                Nonaktif
            </option>
        </select>

        <label>
            <input type="checkbox" name="is_best_seller" value="1"
                   style="width:auto"
                   @checked(old('is_best_seller', $product->is_best_seller))>
            Tandai sebagai Best Seller
        </label>

        <button class="btn" type="submit">Simpan Perubahan</button>
    </form>
</main>

</body>
</html>