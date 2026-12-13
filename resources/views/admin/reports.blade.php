@extends('layouts.app')

@section('title', 'Laporan Penjualan')

@section('content')

<h1 style="margin-bottom:8px">
    Laporan Penjualan
</h1>

<p class="muted" style="margin-bottom:22px">
    Ringkasan transaksi BrewPoint.
</p>


<div class="grid" style="margin-bottom:24px">

    <div class="panel">

        <p class="muted">Total Transaksi</p>

        <h2 style="font-size:28px;margin-top:10px">
            {{ $totalTransaksi }}
        </h2>

    </div>


    <div class="panel">

        <p class="muted">Pendapatan Transaksi Selesai</p>

        <h2 style="font-size:25px;margin-top:10px">
            Rp {{ number_format($totalPendapatan,0,',','.') }}
        </h2>

    </div>

</div>


<div class="panel">

    <h2 style="margin-bottom:18px">
        Riwayat Penjualan
    </h2>

    <div class="table-scroll">

        <table>

            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Petugas</th>
                    <th>Total</th>
                    <th>Pembayaran</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                @forelse($orders as $order)

                    <tr>

                        <td>#{{ $order->id }}</td>

                        <td>
                            {{ $order->order_date?->format('d/m/Y H:i')
                                ?? $order->created_at?->format('d/m/Y H:i') }}
                        </td>

                        <td>
                            {{ $order->customer->name ?? '-' }}
                        </td>

                        <td>
                            {{ $order->user->name ?? '-' }}
                        </td>

                        <td>
                            Rp {{ number_format($order->total_amount,0,',','.') }}
                        </td>

                        <td>
                            {{ $order->payment_status }}
                        </td>

                        <td>
                            {{ $order->status }}
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" style="text-align:center">
                            Belum ada transaksi.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div style="margin-top:18px">
        {{ $orders->links() }}
    </div>

</div>

@endsection