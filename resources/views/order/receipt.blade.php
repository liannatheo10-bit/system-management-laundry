<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk_{{ $order->invoice_code }}</title>
    <style>
        @page { size: 80mm 200mm; margin: 0; }
        body { 
            font-family: 'Courier New', Courier, monospace; 
            width: 70mm; 
            margin: 5mm auto; 
            font-size: 12px; 
            color: #000;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .line { border-bottom: 1px dashed #000; margin: 5px 0; }
        .header { margin-bottom: 10px; }
        .info { margin-bottom: 10px; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; }
        .items td { padding: 3px 0; vertical-align: top; }
        .total-row td { padding-top: 10px; font-weight: bold; }
        .footer { margin-top: 15px; font-size: 10px; }
        
        /* Tombol print otomatis saat dibuka */
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print" style="background: #eee; padding: 10px; text-align: center; margin-bottom: 20px;">
        <button onclick="window.print()">Cetak Sekarang</button>
    </div>

    <div class="header text-center">
        <strong style="font-size: 16px;">LAUNDRY </strong><br>
        <span>Jl. Alamat Lengkap No. 123</span><br>
        <span>Telp: 0812-3456-7890</span>
    </div>

    <div class="line"></div>

    <div class="info">
        <table>
            <tr>
                <td>No. Invoice</td>
                <td>: {{ $order->invoice_code }}</td>
            </tr>
            <tr>
                <td>Pelanggan</td>
                <td>: {{ $order->customer->name }}</td>
            </tr>
            <tr>
                <td>Tanggal Terima</td>
                <td>: {{ $order->received_at }}</td>
            </tr>
            <tr>
                <td>Estimasi Selesai</td>
                <td>: {{ $order->pickup_at}}</td>
            </tr>
            
        </table>
    </div>

    <div class="line"></div>

    <table class="items">
        <thead>
            <tr>
                <th align="left">Layanan</th>
                <th align="right">Qty</th>
                <th align="right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->details as $item)
            <tr>
                <td>{{ $item->service_name }}</td>
                <td align="right">{{ $item->quantity }}</td>
                <td align="right">{{ number_format($item->sub_total) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="line"></div>

    <table>
        <tr class="total-row">
            <td>TOTAL BAYAR</td>
            <td align="right">Rp {{ number_format($order->total_amount) }}</td>
        </tr>
        <tr>
            <td colspan="2" align="right">
                {{ strtoupper($order->payment_status) }}
            </td>
        </tr>
    </table>

    <div class="line"></div>

    <div class="footer text-center">
        <p>Terima kasih telah mempercayakan<br>pakaian Anda kepada kami.</p>
        <p>*** Pakaian yang tidak diambil dalam 30 hari <br> di luar tanggung jawab kami ***</p>
    </div>

</body>
</html>