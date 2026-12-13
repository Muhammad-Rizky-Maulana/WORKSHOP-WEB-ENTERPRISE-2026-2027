<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    /**
     * Menampilkan daftar produk.
     */
    public function index()
    {
        $products = Product::with('category')
            ->latest()
            ->paginate(10);

        return view('admin.products.index', compact('products'));
    }

    /**
     * Menampilkan form tambah produk.
     */
    public function create()
    {
        $categories = Category::all();

        return view('admin.products.create', compact('categories'));
    }

    /**
     * Menyimpan produk baru.
     */
    public function store(Request $request)
    {
        $request->merge([
            'status' => strtolower(trim((string) $request->input('status'))),
        ]);

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'menu_section' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'price_hot' => ['nullable', 'numeric', 'min:0'],
            'price_cold' => ['nullable', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
            'is_best_seller' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'status.in' => 'Status produk harus Aktif atau Nonaktif.',
            'image.image' => 'File harus berupa gambar.',
            'image_file.image' => 'File harus berupa gambar.',
        ]);

        if (
            !isset($validated['price']) &&
            !isset($validated['price_hot']) &&
            !isset($validated['price_cold'])
        ) {
            return back()
                ->withErrors([
                    'price' => 'Isi minimal salah satu harga produk.',
                ])
                ->withInput();
        }

        // Mendukung kedua nama input gambar.
        $image = $request->file('image')
            ?? $request->file('image_file');

        unset($validated['image_file']);

        if ($image) {
            $validated['image'] = $image->store('products', 'public');
        }

        $validated['is_best_seller'] = $request->boolean('is_best_seller');

        Product::create($validated);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit produk.
     */
    public function edit(Product $product)
    {
        $categories = Category::all();

        return view(
            'admin.products.edit',
            compact('product', 'categories')
        );
    }

    /**
     * Memperbarui produk.
     */
    public function update(Request $request, Product $product)
    {
        $request->merge([
            'status' => strtolower(trim((string) $request->input('status'))),
        ]);

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'menu_section' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'price_hot' => ['nullable', 'numeric', 'min:0'],
            'price_cold' => ['nullable', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
            'is_best_seller' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'status.in' => 'Status produk harus Aktif atau Nonaktif.',
            'image.image' => 'File harus berupa gambar.',
            'image_file.image' => 'File harus berupa gambar.',
        ]);

        if (
            !isset($validated['price']) &&
            !isset($validated['price_hot']) &&
            !isset($validated['price_cold'])
        ) {
            return back()
                ->withErrors([
                    'price' => 'Isi minimal salah satu harga produk.',
                ])
                ->withInput();
        }

        // Ambil gambar baru jika pengguna mengunggahnya.
        $image = $request->file('image')
            ?? $request->file('image_file');

        unset($validated['image_file']);

        if ($image) {
            $newImage = $image->store('products', 'public');

            // Hapus gambar lama setelah gambar baru berhasil disimpan.
            if (
                $product->image &&
                Storage::disk('public')->exists($product->image)
            ) {
                Storage::disk('public')->delete($product->image);
            }

            $validated['image'] = $newImage;
        }

        $validated['is_best_seller'] = $request->boolean('is_best_seller');

        $product->update($validated);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    /**
     * Menghapus produk.
     */
    public function destroy(Product $product)
    {
        if (
            $product->image &&
            Storage::disk('public')->exists($product->image)
        ) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
