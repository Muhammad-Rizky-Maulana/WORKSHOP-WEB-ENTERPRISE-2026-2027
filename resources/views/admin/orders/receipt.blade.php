
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembayaran - BrewPoint</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 25px;
            background: #f2eee9;
            color: #33241b;
            font-family: Arial, sans-serif;
        }

        .receipt {
            width: 100%;
            max-width: 380px;
            margin: auto;
            padding: 24px;
            background: white;
            box-shadow: 0 5px 20px #00000012;
        }

        .header {
            text-align: center;
            padding-bottom: 15px;
            border-bottom: 1px dashed #888;
        }

        .header h1 {
            margin: 0;
            font-size: 27px;
            letter-spacing: 2px;
        }

        .header p {
            margin: 5px 0;
            font-size: 12px;
        }

        .title {
            margin: 18px 0;
            text-align: center;
            font-weight: bold;
        }

        .info {
            font-size: 12px;
            line-height: 1.9;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
        }

        .info-row span:last-child {
            text-align: right;
            overflow-wrap: anywhere;
        }

        .separator {
            border: none;
            border-top: 1px dashed #888;
            margin: 14px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        th {
            text-align: left;
            border-bottom: 1px solid #ddd;
            padding: 8px 2px;
        }

        td {
            padding: 9px 2px;
            vertical-align: top;
            overflow-wrap: anywhere;
        }

        th:last-child,
        td:last-child {
            text-align: right;
        }

        .total {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            font-size: 17px;
            font-weight: bold;
        }

        .footer {
            margin-top: 24px;
            text-align: center;
            font-size: 12px;
            line-height: 1.8;
        }

        .actions {
            display: flex;
            gap: 10px;
            max-width: 380px;
            margin: 16px auto;
        }

        .actions a,
        .actions button {
            flex: 1;
            padding: 12px 8px;
            border: none;
            border-radius: 6px;
            text-align: center;
            text-decoration: none;
            font-size: 13px;
            cursor: pointer;
        }

        .back {
            background: #e3d9d0;
            color: #33241b;
        }

        .print {
            background: #6f4e37;
            color: white;
        }

        @media print {
            @page {
                size: 80mm auto;
                margin: 4mm;
            }

            body {
                padding: 0;
                background: white;
            }

            .receipt {
                width: 100%;
                max-width: none;
                padding: 2mm;
                box-shadow: none;
            }

            .actions {
                display: none !important;
            }
        }
    </style>
</head>

<body>
@php
    $customerName = $order->customer->name
        ?? $order->user->name
        ?? 'Pelanggan';

    $orderDate = $order->order_date
        ? $order->order_date->format('d/m/Y H:i')
        : '-';
@endphp

<div class="receipt">
    <div class="header">
        <h1>BrewPoint</h1>
        <p>Sistem Pemesanan Kopi</p>
        <p>Struk Pembayaran</p>
    </div>

    <div class="title">BUKTI PEMBAYARAN</div>

    <div class="info">
        <div class="info-row">
            <span>No. Pesanan</span>
            <span>#{{ $order->id }}</span>
        </div>

        <div class="info-row">
            <span>Tanggal</span>
            <span>{{ $orderDate }}</span>
        </div>

        <div class="info-row">
            <span>Pelanggan</span>
            <span>{{ $customerName }}</span>
        </div>

        <div class="info-row">
            <span>Meja</span>
            <span>{{ $order->meja->nomor_meja ?? '-' }}</span>
        </div>

        <div class="info-row">
            <span>Metode Pembayaran</span>
            <span>{{ $order->payment_method }}</span>
        </div>

        <div class="info-row">
            <span>Status Pembayaran</span>
            <span>{{ $order->payment_status }}</span>
        </div>

        <div class="info-row">
            <span>Status Pesanan</span>
            <span>{{ $order->status }}</span>
        </div>
    </div>

    <hr class="separator">

    <table>
        <thead>
            <tr>
                <th>Menu</th>
                <th>Qty</th>
                <th>Subtotal</th>
            </tr>
        </thead>

        <tbody>
            @foreach($order->details as $detail)
                <tr>
                    <td>
                        {{ $detail->product->name ?? 'Menu dihapus' }}
                        <br>
                        <small>
                            Rp{{ number_format((float) $detail->price, 0, ',', '.') }}
                            / item
                        </small>
                    </td>

                    <td>{{ $detail->quantity }}</td>

                    <td>
                        Rp{{ number_format((float) $detail->subtotal, 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <hr class="separator">

    <div class="total">
        <span>TOTAL</span>
        <span>
            Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}
        </span>
    </div>

    <div class="footer">
        <strong>Terima kasih telah memesan!</strong>
        <br>
        Semoga harimu menyenangkan.
        <br>
        <small>BrewPoint - Enjoy Your Coffee ☕</small>
    </div>
</div>

<div class="actions">
    <a href="{{ route('admin.orders.index') }}" class="back">
        Kembali
    </a>

    <button type="button" class="print" onclick="window.print()">
        Cetak Struk
    </button>
</div>

</body>
</html>
