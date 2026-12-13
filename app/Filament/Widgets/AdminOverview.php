<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AdminOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $role = auth()->user()?->role;

        $totalOmzet = Order::where('payment_status', 'Paid')
            ->sum('total_amount');

        $omzetHariIni = Order::where('payment_status', 'Paid')
            ->whereDate('order_date', today())
            ->sum('total_amount');

        $totalPesanan = Order::count();

        $pesananDiproses = Order::where('status', 'Diproses')
            ->count();

        $pesananSelesai = Order::where('status', 'Selesai')
            ->count();

        $pembayaranPending = Order::where('payment_status', 'Pending')
            ->count();

        $totalProduk = Product::count();

        $produkAktif = Product::where('status', 'aktif')
            ->count();

        $totalKategori = Category::count();

        $totalPelanggan = Customer::count();

        $pesananHariIni = Order::whereDate('order_date', today())
            ->count();

        $formatRupiah = fn ($angka): string => 'Rp ' . number_format(
            (float) $angka,
            0,
            ',',
            '.'
        );

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD PEMILIK
        |--------------------------------------------------------------------------
        */

        if ($role === 'pemilik') {
            return [
                Stat::make(
                    'Total Omzet',
                    $formatRupiah($totalOmzet)
                )
                    ->description('Akumulasi transaksi yang sudah dibayar')
                    ->descriptionIcon('heroicon-m-banknotes')
                    ->icon('heroicon-o-currency-dollar')
                    ->color('success'),

                Stat::make(
                    'Omzet Hari Ini',
                    $formatRupiah($omzetHariIni)
                )
                    ->description('Transaksi dibayar dengan tanggal pesanan hari ini')
                    ->descriptionIcon('heroicon-m-calendar-days')
                    ->icon('heroicon-o-calendar')
                    ->color('primary'),

                Stat::make(
                    'Total Pesanan',
                    number_format($totalPesanan)
                )
                    ->description('Seluruh pesanan masuk')
                    ->descriptionIcon('heroicon-m-shopping-bag')
                    ->icon('heroicon-o-shopping-bag')
                    ->color('info'),

                Stat::make(
                    'Pesanan Selesai',
                    number_format($pesananSelesai)
                )
                    ->description('Pesanan dengan status selesai')
                    ->descriptionIcon('heroicon-m-check-circle')
                    ->icon('heroicon-o-check-circle')
                    ->color('success'),

                Stat::make(
                    'Produk Aktif',
                    number_format($produkAktif)
                )
                    ->description('Produk yang tersedia di menu')
                    ->descriptionIcon('heroicon-m-cube')
                    ->icon('heroicon-o-cube')
                    ->color('primary'),

                Stat::make(
                    'Total Pelanggan',
                    number_format($totalPelanggan)
                )
                    ->description('Pelanggan terdaftar')
                    ->descriptionIcon('heroicon-m-users')
                    ->icon('heroicon-o-users')
                    ->color('info'),
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD KASIR
        |--------------------------------------------------------------------------
        */

        if ($role === 'kasir') {
            return [
                Stat::make(
                    'Pembayaran Pending',
                    number_format($pembayaranPending)
                )
                    ->description('Menunggu konfirmasi pembayaran')
                    ->descriptionIcon('heroicon-m-clock')
                    ->icon('heroicon-o-clock')
                    ->color('warning'),

                Stat::make(
                    'Pesanan Diproses',
                    number_format($pesananDiproses)
                )
                    ->description('Pesanan yang sedang dikerjakan')
                    ->descriptionIcon('heroicon-m-arrow-path')
                    ->icon('heroicon-o-arrow-path')
                    ->color('primary'),

                Stat::make(
                    'Pesanan Selesai',
                    number_format($pesananSelesai)
                )
                    ->description('Pesanan berstatus selesai')
                    ->descriptionIcon('heroicon-m-check-circle')
                    ->icon('heroicon-o-check-circle')
                    ->color('success'),

                Stat::make(
                    'Pesanan Hari Ini',
                    number_format($pesananHariIni)
                )
                    ->description('Pesanan berdasarkan tanggal hari ini')
                    ->descriptionIcon('heroicon-m-calendar-days')
                    ->icon('heroicon-o-calendar')
                    ->color('info'),

                Stat::make(
                    'Total Pembayaran',
                    $formatRupiah($totalOmzet)
                )
                    ->description('Akumulasi transaksi yang sudah dibayar')
                    ->descriptionIcon('heroicon-m-banknotes')
                    ->icon('heroicon-o-banknotes')
                    ->color('success'),

                Stat::make(
                    'Menunggu Diproses',
                    number_format($pesananDiproses)
                )
                    ->description('Pesanan yang belum selesai')
                    ->descriptionIcon('heroicon-m-clipboard-document-list')
                    ->icon('heroicon-o-clipboard-document-list')
                    ->color('warning'),
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD ADMIN
        |--------------------------------------------------------------------------
        */

        return [
            Stat::make(
                'Total Produk',
                number_format($totalProduk)
            )
                ->description('Jumlah seluruh produk')
                ->descriptionIcon('heroicon-m-cube')
                ->icon('heroicon-o-cube')
                ->color('primary'),

            Stat::make(
                'Total Kategori',
                number_format($totalKategori)
            )
                ->description('Kategori menu BrewPoint')
                ->descriptionIcon('heroicon-m-tag')
                ->icon('heroicon-o-tag')
                ->color('info'),

            Stat::make(
                'Total Pelanggan',
                number_format($totalPelanggan)
            )
                ->description('Pelanggan terdaftar')
                ->descriptionIcon('heroicon-m-users')
                ->icon('heroicon-o-users')
                ->color('success'),

            Stat::make(
                'Total Pesanan',
                number_format($totalPesanan)
            )
                ->description('Seluruh pesanan masuk')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->icon('heroicon-o-shopping-bag')
                ->color('primary'),

            Stat::make(
                'Pesanan Diproses',
                number_format($pesananDiproses)
            )
                ->description('Pesanan belum selesai')
                ->descriptionIcon('heroicon-m-clock')
                ->icon('heroicon-o-clock')
                ->color('warning'),

            Stat::make(
                'Total Omzet',
                $formatRupiah($totalOmzet)
            )
                ->description('Total pesanan yang sudah dibayar')
                ->descriptionIcon('heroicon-m-banknotes')
                ->icon('heroicon-o-banknotes')
                ->color('success'),
        ];
    }
}
