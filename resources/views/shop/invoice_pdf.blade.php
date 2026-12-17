<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $order->invoice_number }} - Toko Nambela Kids</title>
    <style>
        @page { size: A4 portrait; margin: 16mm; }
        body { font-family: Arial, Helvetica, sans-serif; color: #1e293b; font-size: 11pt; margin: 0; }
        .no-print { background: #0f172a; color: #fff; padding: 10px 20px; text-align: right; }
        .no-print button { background: #ea580c; color: #fff; border: none; padding: 8px 16px; border-radius: 5px; font-weight: bold; cursor: pointer; }
        @media print { .no-print { display: none !important; } }

        .header { display: flex; justify-content: space-between; border-bottom: 2px solid #ea580c; padding-bottom: 12px; margin-bottom: 20px; }
        .brand h2 { margin: 0; color: #ea580c; font-size: 16pt; }
        .brand p { margin: 2px 0 0; font-size: 9.5pt; color: #64748b; }
        .inv-meta { text-align: right; }
        .inv-meta h3 { margin: 0; font-size: 14pt; }
        .inv-meta p { margin: 2px 0 0; font-size: 9.5pt; color: #475569; }

        .info-grid { width: 100%; margin-bottom: 18px; font-size: 10pt; }
        .info-grid td { vertical-align: top; padding: 4px 0; }

        table.items { width: 100%; border-collapse: collapse; margin-bottom: 18px; font-size: 10pt; }
        table.items th { background: #f8fafc; border-top: 1px solid #cbd5e1; border-bottom: 2px solid #cbd5e1; padding: 8px; text-align: left; }
        table.items td { border-bottom: 1px solid #e2e8f0; padding: 8px; }
        .text-end { text-align: right; }
        .text-center { text-align: center; }

        .totals { width: 48%; margin-left: auto; font-size: 10pt; }
        .totals td { padding: 5px 8px; }
        .grand-total { background: #fff7ed; font-weight: bold; font-size: 11.5pt; color: #c2410c; border-top: 2px solid #ea580c; }

        .footer-note { margin-top: 35px; padding-top: 12px; border-top: 1px dashed #cbd5e1; font-size: 9.5pt; color: #64748b; text-align: center; }
    </style>
</head>
<body onload="window.print()">

<div class="no-print">
    <button onclick="window.print()">Cetak / Simpan Invoice PDF</button>
</div>

<div class="header">
    <div class="brand">
        <h2>Toko Nambela Kids</h2>
        <p>Kisaran, Kabupaten Asahan, Sumatera Utara</p>
        <p>WhatsApp: 0812-6000-0001 | IG: @Nambela Kidskids</p>
    </div>
    <div class="inv-meta">
        <h3>INVOICE PEMBELIAN</h3>
        <p><strong>No. Invoice:</strong> {{ $order->invoice_number }}</p>
        <p><strong>Tanggal:</strong> {{ $order->created_at->format('d M Y, H:i') }} WIB</p>
        <p><strong>Status:</strong> {{ strtoupper($order->status) }}</p>
    </div>
</div>

<table class="info-grid">
    <tr>
        <td style="width: 55%;">
            <strong>Penerima / Pelanggan:</strong><br>
            {{ $order->user->name ?? '-' }}<br>
            No. HP: {{ $order->phone ?? ($order->user->phone ?? '-') }}<br>
            Alamat: {{ $order->shipping_address ?? '-' }}
        </td>
        <td style="width: 45%;">
            <strong>Metode Pembayaran:</strong><br>
            {{ strtoupper($order->payment_method ?? 'Transfer Bank') }}<br><br>
            <strong>Wilayah Pengiriman:</strong><br>
            {{ $order->region ?? 'Pulau Sumatera' }}
        </td>
    </tr>
</table>

<table class="items">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Produk</th>
            <th class="text-center">Ukuran</th>
            <th class="text-center">Qty</th>
            <th class="text-end">Harga Satuan</th>
            <th class="text-end">Subtotal</th>
        </tr>
    </thead>
    <tbody>
        @php $subtotalProduk = 0; @endphp
        @foreach($order->items as $idx => $item)
            @php
                $rowSub = $item->price * $item->quantity;
                $subtotalProduk += $rowSub;
            @endphp
            <tr>
                <td>{{ $idx + 1 }}</td>
                <td>{{ $item->product->name ?? 'Produk' }}</td>
                <td class="text-center">{{ $item->size ?? '-' }}</td>
                <td class="text-center">{{ $item->quantity }}</td>
                <td class="text-end">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                <td class="text-end">Rp {{ number_format($rowSub, 0, ',', '.') }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<table class="totals">
    <tr>
        <td>Subtotal Produk</td>
        <td class="text-end">Rp {{ number_format($subtotalProduk, 0, ',', '.') }}</td>
    </tr>
    <tr>
        <td>Diskon Pelanggan / Member</td>
        <td class="text-end" style="color: #16a34a;">- Rp {{ number_format($order->discount_amount ?? 0, 0, ',', '.') }}</td>
    </tr>
    <tr>
        <td>Ongkos Kirim</td>
        <td class="text-end">Rp {{ number_format($order->shipping_cost ?? 0, 0, ',', '.') }}</td>
    </tr>
    <tr class="grand-total">
        <td>TOTAL PEMBAYARAN</td>
        <td class="text-end">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
    </tr>
</table>

<div class="footer-note">
    Terima kasih telah berbelanja di <strong>Toko Nambela Kids</strong>.<br>
    Simpan invoice ini sebagai bukti transaksi sah dan syarat penukaran ukuran (maksimal 3 hari setelah barang diterima).
</div>

</body>
</html>