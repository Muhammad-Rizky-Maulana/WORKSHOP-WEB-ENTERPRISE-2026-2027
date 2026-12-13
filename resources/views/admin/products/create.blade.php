
@extends('layouts.app')

@section('title', 'Tambah Produk')
@section('page-title', 'Tambah Produk')
@section('page-subtitle', 'Tambahkan menu baru ke BrewPoint')

@section('content')

<div id="brewpoint-create">
    <style>
        #brewpoint-create {
            display: block !important;
            width: 100% !important;
            max-width: 1000px !important;
            margin: 0 auto !important;
            color: #392c25 !important;
            font-family: Arial, sans-serif !important;
        }

        #brewpoint-create * {
            box-sizing: border-box !important;
        }

        #brewpoint-create .create-header {
            display: flex !important;
            flex-direction: row !important;
            justify-content: space-between !important;
            align-items: center !important;
            gap: 16px !important;
            margin-bottom: 24px !important;
        }

        #brewpoint-create .create-header h2 {
            margin: 0 0 8px !important;
            font-size: 26px !important;
            line-height: 1.3 !important;
        }

        #brewpoint-create .create-header p {
            margin: 0 !important;
            color: #82766e !important;
            font-size: 13px !important;
        }

        #brewpoint-create .create-card {
            display: block !important;
            width: 100% !important;
            padding: 30px !important;
            margin: 0 !important;
            border: 1px solid #e8ded4 !important;
            border-radius: 14px !important;
            background: #ffffff !important;
            box-shadow: 0 5px 20px rgba(50, 30, 20, 0.05) !important;
        }

        #brewpoint-create .create-form {
            display: block !important;
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        #brewpoint-create .create-grid {
            display: grid !important;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr) !important;
            gap: 24px !important;
            width: 100% !important;
        }

        #brewpoint-create .create-field {
            display: flex !important;
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 9px !important;
            width: 100% !important;
            min-width: 0 !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        #brewpoint-create .create-field.full {
            grid-column: 1 / -1 !important;
        }

        #brewpoint-create .create-field label {
            display: block !important;
            position: static !important;
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            color: #4a3022 !important;
            font-family: Arial, sans-serif !important;
            font-size: 13px !important;
            font-weight: 700 !important;
            line-height: 1.5 !important;
        }

        #brewpoint-create .create-field input:not([type="checkbox"]):not([type="file"]),
        #brewpoint-create .create-field select,
        #brewpoint-create .create-field textarea {
            display: block !important;
            position: static !important;
            float: none !important;
            width: 100% !important;
            max-width: 100% !important;
            min-width: 0 !important;
            height: auto !important;
            min-height: 46px !important;
            margin: 0 !important;
            padding: 12px 14px !important;
            border: 1px solid #ddd0c4 !important;
            border-radius: 8px !important;
            background: #fff !important;
            color: #392c25 !important;
            font-family: Arial, sans-serif !important;
            font-size: 13px !important;
            line-height: 1.5 !important;
            box-shadow: none !important;
        }

        #brewpoint-create .create-field textarea {
            min-height: 110px !important;
            resize: vertical !important;
        }

        #brewpoint-create .create-field input[type="file"] {
            display: block !important;
            width: 100% !important;
            min-width: 0 !important;
            margin: 0 !important;
            padding: 12px !important;
            border: 1px dashed #cbb8a8 !important;
            border-radius: 8px !important;
            background: #fcfaf7 !important;
            font-size: 12px !important;
        }

        #brewpoint-create .create-help {
            margin: 0 !important;
            color: #82766e !important;
            font-size: 11px !important;
            line-height: 1.6 !important;
        }

        #brewpoint-create .create-checkbox {
            display: flex !important;
            flex-direction: row !important;
            align-items: center !important;
            gap: 10px !important;
        }

        #brewpoint-create .create-checkbox input {
            display: inline-block !important;
            width: 17px !important;
            height: 17px !important;
            min-width: 17px !important;
            margin: 0 !important;
            accent-color: #5b3928;
        }

        #brewpoint-create #image-preview-wrap[hidden] {
            display: none !important;
        }

        #brewpoint-create #image-preview {
            display: block !important;
            width: 180px !important;
            height: 150px !important;
            margin-top: 12px !important;
            border-radius: 9px !important;
            object-fit: cover !important;
        }

        #brewpoint-create .create-actions {
            display: flex !important;
            flex-direction: row !important;
            align-items: center !important;
            flex-wrap: wrap !important;
            gap: 12px !important;
            margin-top: 28px !important;
            padding-top: 22px !important;
            border-top: 1px solid #eee5dc !important;
        }

        #brewpoint-create .create-button {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: auto !important;
            min-height: 43px !important;
            margin: 0 !important;
            padding: 12px 20px !important;
            border: 1px solid transparent !important;
            border-radius: 8px !important;
            font-family: Arial, sans-serif !important;
            font-size: 12px !important;
            font-weight: 700 !important;
            text-decoration: none !important;
            cursor: pointer !important;
        }

        #brewpoint-create .create-save {
            background: #5b3928 !important;
            color: #fff !important;
        }

        #brewpoint-create .create-back {
            border-color: #e3d6ca !important;
            background: #fff !important;
            color: #4a3022 !important;
        }

        #brewpoint-create .create-errors {
            margin-bottom: 20px !important;
            padding: 15px !important;
            border: 1px solid #efc8c3 !important;
            border-radius: 8px !important;
            background: #fff3f2 !important;
            color: #a12f26 !important;
        }

        @media (max-width: 700px) {
            #brewpoint-create .create-card {
                padding: 18px !important;
            }

            #brewpoint-create .create-grid {
                grid-template-columns: minmax(0, 1fr) !important;
                gap: 18px !important;
            }

            #brewpoint-create .create-field.full {
                grid-column: 1 !important;
            }

            #brewpoint-create .create-header {
                align-items: flex-start !important;
                flex-direction: column !important;
            }

            #brewpoint-create .create-actions {
                flex-direction: column !important;
                align-items: stretch !important;
            }

            #brewpoint-create .create-button {
                width: 100% !important;
            }
        }
    </style>

    <div class="create-header">
        <div>
            <h2>Tambah Produk</h2>
            <p>Lengkapi informasi produk yang ingin ditambahkan.</p>
        </div>

        <a href="{{ route('admin.products.index') }}" class="create-button create-back">
            Kembali ke Produk
        </a>
    </div>

    @if ($errors->any())
        <div class="create-errors">
            <strong>Periksa kembali data berikut:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="create-card">
        <form class="create-form"
              action="{{ route('admin.products.store') }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf

            <div class="create-grid">

                <div class="create-field">
                    <label for="name">Nama Produk *</label>
                    <input type="text" id="name" name="name"
                           value="{{ old('name') }}"
                           placeholder="Contoh: Kopi Susu Gula Aren" required>
                </div>

                <div class="create-field">
                    <label for="category_id">Kategori *</label>
                    <select id="category_id" name="category_id" required>
                        <option value="">Pilih kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="create-field">
                    <label for="menu_section">Bagian Menu</label>
                    <input type="text" id="menu_section" name="menu_section"
                           value="{{ old('menu_section') }}"
                           placeholder="Contoh: Kopi">
                </div>

                <div class="create-field">
                    <label for="stock">Stok Produk *</label>
                    <input type="number" id="stock" name="stock"
                           value="{{ old('stock', 0) }}" min="0" required>
                </div>

                <div class="create-field full">
                    <label for="description">Deskripsi Produk</label>
                    <textarea id="description" name="description"
                              rows="4"
                              placeholder="Tuliskan deskripsi produk...">{{ old('description') }}</textarea>
                </div>

                <div class="create-field">
                    <label for="price">Harga Umum (Rp)</label>
                    <input type="number" id="price" name="price"
                           value="{{ old('price') }}" min="0"
                           placeholder="Contoh: 16000">
                </div>

                <div class="create-field">
                    <label for="price_hot">Harga Hot (Rp)</label>
                    <input type="number" id="price_hot" name="price_hot"
                           value="{{ old('price_hot') }}" min="0"
                           placeholder="Contoh: 18000">
                </div>

                <div class="create-field">
                    <label for="price_cold">Harga Cold (Rp)</label>
                    <input type="number" id="price_cold" name="price_cold"
                           value="{{ old('price_cold') }}" min="0"
                           placeholder="Contoh: 20000">
                </div>

                <div class="create-field">
                    <label for="status">Status Produk</label>
                    <select id="status" name="status">
                        <option value="aktif" {{ old('status', 'aktif') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ old('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>

                <div class="create-field full">
                    <label for="image">Foto Produk</label>
                    <input type="file" id="image" name="image"
                           accept="image/jpeg,image/png,image/webp">
                    <p class="create-help">Pilih gambar JPG, PNG, atau WEBP.</p>

                    <div id="image-preview-wrap" hidden>
                        <p class="create-help">Pratinjau foto:</p>
                        <img id="image-preview" alt="Pratinjau foto produk">
                    </div>
                </div>

                <div class="create-field full">
                    <label class="create-checkbox">
                        <input type="checkbox" name="is_best_seller" value="1"
                               {{ old('is_best_seller') ? 'checked' : '' }}>
                        <span>Tandai sebagai best seller</span>
                    </label>
                </div>

            </div>

            <div class="create-actions">
                <button type="submit" class="create-button create-save">
                    Simpan Produk
                </button>

                <a href="{{ route('admin.products.index') }}"
                   class="create-button create-back">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('image');
    const wrap = document.getElementById('image-preview-wrap');
    const preview = document.getElementById('image-preview');

    if (!input || !wrap || !preview) return;

    input.addEventListener('change', function () {
        const file = input.files && input.files[0];

        if (!file) {
            preview.removeAttribute('src');
            wrap.hidden = true;
            return;
        }

        if (!file.type.startsWith('image/')) {
            input.value = '';
            preview.removeAttribute('src');
            wrap.hidden = true;
            alert('Pilih file gambar yang valid.');
            return;
        }

        preview.src = URL.createObjectURL(file);
        wrap.hidden = false;
    });
});
</script>

@endsection
