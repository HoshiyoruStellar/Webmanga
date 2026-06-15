<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SHOKU X - Laporan Penjualan</title>
    <style>
        body { font-family: Arial, sans-serif; color: #111827; background: #fff; margin: 24px; }
        .kop { border-bottom: 2px solid #111827; padding-bottom: 10px; margin-bottom: 18px; }
        h1 { margin: 0; font-size: 22px; }
        p { margin: 2px 0; font-size: 12px; color: #374151; }
        table { width: 100%; border-collapse: collapse; font-size: 12px; }
        th, td { border: 1px solid #d1d5db; padding: 8px; text-align: left; vertical-align: top; }
        th { background: #f3f4f6; }
        .total-row td { font-weight: bold; background: #f9fafb; }
    </style>
</head>
<body>
    <div class="kop">
        <h1>SHOKU X - LAPORAN PENJUALAN</h1>
        <p>Dicetak pada: {{ now()->translatedFormat('d F Y H:i') }}</p>
        <p>Periode: Semua pesanan yang sudah selesai</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Tanggal</th>
                <th>Nama Pelanggan</th>
                <th>Tipe Pesanan</th>
                <th>Detail</th>
                <th>Status</th>
                <th>Total Harga</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
                <tr>
                    <td>#{{ $order->id }}</td>
                    <td>{{ $order->created_at ? $order->created_at->format('d/m/Y H:i') : '-' }}</td>
                    <td>{{ $order->customer_name ?? '-' }}</td>
                    <td>{{ (($order->order_type ?? 'dine_in') === 'delivery') ? 'Delivery' : 'Dine In' }}</td>
                    <td>
                        @if(($order->order_type ?? 'dine_in') === 'delivery')
                            WA: {{ $order->phone ?? '-' }}<br>Alamat: {{ $order->location ?? '-' }}
                        @else
                            Meja: {{ $order->table_number ?? '-' }}
                        @endif
                    </td>
                    <td>{{ ucfirst($order->status ?? '-') }}</td>
                    <td>Rp {{ number_format((float)($order->total_price ?? $order->total ?? 0), 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;">Belum ada data penjualan selesai.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="6">Grand Total</td>
                <td>Rp {{ number_format((float) $grandTotal, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <script>
        window.print();
    </script>
</body>
</html>
