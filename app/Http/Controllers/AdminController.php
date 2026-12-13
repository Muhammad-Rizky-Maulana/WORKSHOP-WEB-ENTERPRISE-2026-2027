<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use Illuminate\Http\JsonResponse;

class AdminController extends Controller
{
    /**
     * Dashboard admin, pemilik, dan kasir.
     */
    public function dashboard()
    {
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $totalOrders = Order::count();

        $totalRevenue = Order::where('payment_status', 'Paid')
            ->sum('total_amount');

        $pendingOrdersCount = Order::where('payment_status', 'Pending')
            ->where('status', '!=', 'Dibatalkan')
            ->count();

        $paidOrdersCount = Order::where('payment_status', 'Paid')
            ->where('status', 'Diproses')
            ->count();

        $completedOrdersCount = Order::where('status', 'Selesai')
            ->count();

        $orders = Order::with([
            'customer',
            'user',
            'meja',
            'details.product'
        ])
            ->latest('order_date')
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalCategories',
            'totalOrders',
            'totalRevenue',
            'pendingOrdersCount',
            'paidOrdersCount',
            'completedOrdersCount',
            'orders'
        ));
    }

    /**
     * Data notifikasi pesanan untuk dashboard.
     */
    public function orderNotifications(): JsonResponse
    {
        $pendingOrdersCount = Order::where('payment_status', 'Pending')
            ->where('status', '!=', 'Dibatalkan')
            ->count();

        $orders = Order::with([
            'customer',
            'user',
            'details.product'
        ])
            ->where('status', 'Diproses')
            ->where('payment_status', 'Pending')
            ->latest('order_date')
            ->take(10)
            ->get();

        return response()->json([
            'pending_count' => $pendingOrdersCount,
            'orders' => $orders
        ]);
    }

    /**
     * Menampilkan daftar produk.
     */
    public function products()
    {
        $products = Product::with('category')
            ->latest()
            ->paginate(10);

        return view('admin.products.index', compact('products'));
    }

    /**
     * Menampilkan daftar kategori.
     */
    public function categories()
    {
        $categories = Category::latest()->paginate(10);

        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Menampilkan daftar pesanan.
     */
    public function orders()
    {
        $orders = Order::with([
            'customer',
            'user',
            'meja',
            'details.product'
        ])
            ->latest('order_date')
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    /**
     * Menampilkan laporan penjualan.
     */
    public function reports()
    {
        $totalOrders = Order::count();

        $totalRevenue = Order::where('payment_status', 'Paid')
            ->sum('total_amount');

        $completedOrdersCount = Order::where('status', 'Selesai')
            ->count();

        $orders = Order::with([
            'customer',
            'user',
            'details.product'
        ])
            ->where('payment_status', 'Paid')
            ->latest('order_date')
            ->paginate(10);

        return view('admin.reports', compact(
            'totalOrders',
            'totalRevenue',
            'completedOrdersCount',
            'orders'
        ));
    }
}
