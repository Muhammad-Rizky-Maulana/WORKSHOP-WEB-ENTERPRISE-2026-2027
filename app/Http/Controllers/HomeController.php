<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class HomeController extends Controller
{
    /**
     * Halaman Beranda
     */
    public function index()
    {
        $categories = Category::all();

        $products = Product::with('category')
            ->latest('id')
            ->get();

        return view('home', compact('categories', 'products'));
    }

    /**
     * Halaman Menu
     */
    public function menu(Request $request)
    {
        // Mengambil produk beserta kategori
        $query = Product::with('category');

        // Filter berdasarkan kategori yang dipilih
        if (
            $request->filled('kategori') &&
            $request->kategori !== 'Semua Menu'
        ) {
            $kategori = $request->kategori;

            $query->where(function ($q) use ($kategori) {
                $q->where('menu_section', $kategori)
                    ->orWhereHas('category', function ($categoryQuery) use ($kategori) {
                        $categoryQuery->where('name', $kategori);
                    });
            });
        }

        // Pencarian berdasarkan nama atau deskripsi produk
        if ($request->filled('q')) {
            $keyword = $request->q;

            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', '%' . $keyword . '%')
                    ->orWhere('description', 'like', '%' . $keyword . '%');
            });
        }

        // Mengambil produk sesuai filter dan pencarian
        $products = $query->latest('id')->get();

        // Mengirim data ke halaman menu
        return view('menu', compact('products'));
    }
}
