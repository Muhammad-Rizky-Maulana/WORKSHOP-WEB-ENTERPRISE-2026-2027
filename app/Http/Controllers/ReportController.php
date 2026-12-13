<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderDetail;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | PERIODE LAPORAN
        |--------------------------------------------------------------------------
        */

        $period = $request->get('period', 'today');

        if (!in_array($period, ['today', 'week', 'month', 'year'], true)) {
            $period = 'today';
        }

        $now = Carbon::now();

        switch ($period) {

            case 'week':
                $startDate = $now->copy()->startOfWeek(Carbon::MONDAY);
                $endDate = $now->copy()->endOfWeek(Carbon::SUNDAY);
                $periodLabel = 'Minggu Ini';
                break;

            case 'month':
                $startDate = $now->copy()->startOfMonth();
                $endDate = $now->copy()->endOfMonth();
                $periodLabel = 'Bulan Ini';
                break;

            case 'year':
                $startDate = $now->copy()->startOfYear();
                $endDate = $now->copy()->endOfYear();
                $periodLabel = 'Tahun Ini';
                break;

            default:
                $startDate = $now->copy()->startOfDay();
                $endDate = $now->copy()->endOfDay();
                $periodLabel = 'Hari Ini';
                break;
        }


        /*
        |--------------------------------------------------------------------------
        | PESANAN DALAM PERIODE
        |--------------------------------------------------------------------------
        */

        $ordersQuery = Order::query()
            ->where('payment_status', 'Paid')
            ->where('status', '!=', 'Dibatalkan')
            ->whereBetween('order_date', [
                $startDate,
                $endDate
            ]);


        /*
        |--------------------------------------------------------------------------
        | RINGKASAN UTAMA
        |--------------------------------------------------------------------------
        */

        $totalRevenue = (clone $ordersQuery)
            ->sum('total_amount');

        $totalOrders = (clone $ordersQuery)
            ->count();

        $totalItems = OrderDetail::query()
            ->join(
                'orders',
                'order_details.order_id',
                '=',
                'orders.id'
            )
            ->where('orders.payment_status', 'Paid')
            ->where('orders.status', '!=', 'Dibatalkan')
            ->whereBetween('orders.order_date', [
                $startDate,
                $endDate
            ])
            ->sum('order_details.quantity');

        $completedOrders = (clone $ordersQuery)
            ->where('status', 'Selesai')
            ->count();


        /*
        |--------------------------------------------------------------------------
        | MENU TERLARIS
        |--------------------------------------------------------------------------
        */

        $topProducts = OrderDetail::query()
            ->select(
                'order_details.product_id',
                'products.name',
                DB::raw('SUM(order_details.quantity) as total_quantity'),
                DB::raw('SUM(order_details.subtotal) as total_sales')
            )
            ->join(
                'orders',
                'order_details.order_id',
                '=',
                'orders.id'
            )
            ->join(
                'products',
                'order_details.product_id',
                '=',
                'products.id'
            )
            ->where('orders.payment_status', 'Paid')
            ->where('orders.status', '!=', 'Dibatalkan')
            ->whereBetween('orders.order_date', [
                $startDate,
                $endDate
            ])
            ->groupBy(
                'order_details.product_id',
                'products.name'
            )
            ->orderByDesc('total_quantity')
            ->limit(5)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | DATA PENJUALAN PER HARI
        |--------------------------------------------------------------------------
        */

        $dailySales = Order::query()
            ->select(
                DB::raw('DATE(order_date) as sale_date'),
                DB::raw('COUNT(*) as total_orders'),
                DB::raw('SUM(total_amount) as total_revenue')
            )
            ->where('payment_status', 'Paid')
            ->where('status', '!=', 'Dibatalkan')
            ->whereBetween('order_date', [
                $startDate,
                $endDate
            ])
            ->groupBy(
                DB::raw('DATE(order_date)')
            )
            ->orderBy('sale_date')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | DATA UNTUK GRAFIK
        |--------------------------------------------------------------------------
        */

        $maxRevenue = $dailySales->max('total_revenue') ?? 0;


        /*
        |--------------------------------------------------------------------------
        | TOTAL PENDAPATAN PER METODE PEMBAYARAN
        |--------------------------------------------------------------------------
        */

        $paymentSummary = Order::query()
            ->select(
                'payment_method',
                DB::raw('COUNT(*) as total_orders'),
                DB::raw('SUM(total_amount) as total_revenue')
            )
            ->where('payment_status', 'Paid')
            ->where('status', '!=', 'Dibatalkan')
            ->whereBetween('order_date', [
                $startDate,
                $endDate
            ])
            ->groupBy('payment_method')
            ->orderByDesc('total_revenue')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | KIRIM KE VIEW
        |--------------------------------------------------------------------------
        */

        return view('admin.reports.index', compact(
            'period',
            'periodLabel',
            'startDate',
            'endDate',
            'totalRevenue',
            'totalOrders',
            'totalItems',
            'completedOrders',
            'topProducts',
            'dailySales',
            'maxRevenue',
            'paymentSummary'
        ));
    }
}