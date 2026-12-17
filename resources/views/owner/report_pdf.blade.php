<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan & Laba Bersih - Toko Nambela Kids</title>
    <style>
        @page { size: A4 portrait; margin: 18mm; }
        body { font-family: 'Times New Roman', Times, serif; color: #111; font-size: 12pt; line-height: 1.45; margin: 0; }
        .no-print { background: #1e293b; color: #fff; padding: 10px 20px; text-align: right; font-family: sans-serif; }
        .no-print button { background: #16a34a; color: #fff; border: none; padding: 8px 16px; border-radius: 5px; font-weight: bold; cursor: pointer; }
        @media print { .no-print { display: none !important; } }

        .kop-surat { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 20px; }
        .kop-surat h2 { margin: 0; font-size: 18pt; letter-spacing: 1px; text-transform: uppercase; }
        .kop-surat p { margin: 3px 0 0; font-size: 10pt; color: #333; }

        .judul-laporan { text-align: center; margin-bottom: 18px; }
        .judul-laporan h3 { margin: 0; text-decoration: underline; font-size: 14pt; text-transform: uppercase; }
        .judul-laporan span { font-size: 10.5pt; color: #444; }

        table { width: 100%; border-collapse: collapse; margin-bottom: 18px; font-size: 10.5pt; }
        th, td { border: 1px solid #333; padding: 6px 8px; }
        th { background-color: #f1f5f9; text-align: center; font-weight: bold; }
        .text-end { text-align: right; }
        .text-center { text-align: center; }
        .fw-bold { font-weight: bold; }

        .ringkasan-box { width: 55%; margin-left: auto; margin-bottom: 30px; }
        .ringkasan-box td { border: 1px solid #333; padding: 6px 10px; }

        .ttd-area { width: 100%; margin-top: 30px; }
        .ttd-box { width: 42%; float: right; text-align: center; }
        .ttd-space { height: 70px; position: relative; }
        .stempel {
            display: inline-block;
            border: 2px solid #1d4ed8;
            color: #1d4ed8;
            padding: 3px 10px;
            font-size: 9pt;
            font-weight: bold;
            transform: rotate(-6deg);
            margin-top: 18px;
            opacity: 0.85;
        }
    </style>
</head>
<body onload="window.print()">

<div class="no-print">
    <button onclick="window.print()">Cetak / Simpan Sebagai PDF</button>
</div>

<div class="kop-surat">
    <h2>Toko Nambela Kids</h2>
    <p>Pusat Busana & Perlengkapan Anak Berkualitas — Kisaran, Kabupaten Asahan, Sumatera Utara</p>
    <p>Telp/WhatsApp: 0812-6000-0001 | Email: admin@nambelakids.com</p>
</div>

<div class="judul-laporan">
    <h3>LAPORAN PENJUALAN DAN LABA BERSIH</h3>
    <span>
        Periode:
        {{ $startDate ? \Carbon\Carbon::parse($startDate)->format('d M Y') : 'Awal Transaksi' }}
        s/d
        {{ $endDate ? \Carbon\Carbon::parse($endDate)->format('d M Y') : now()->format('d M Y') }}
    </span>
</div>

<table>
    <thead>
        <tr>
            <th style="width: 5%;">No</th>
            <th style="width: 19%;">No. Invoice</th>
            <th style="width: 15%;">Tanggal</th>
            <th style="width: 19%;">Pelanggan</th>
            <th style="width: 14%;">Penjualan</th>
            <th style="width: 14%;">Modal (HPP)</th>
            <th style="width: 14%;">Laba Bersih</th>
        </tr>
    </thead>
    <tbody>
        @forelse($orders as $i => $order)
            @php
                $sales = 0;
                $hpp   = 0;
                foreach ($order->items as $it) {
                    $sales += $it->price * $it->quantity;
                    $hpp   += ($it->product->cost_price ?? 0) * $it->quantity;
                }
                $profit = ($sales - ($order->discount_amount ?? 0)) - $hpp;
            @endphp
            <tr>
                <td class="text-center">{{ $i + 1 }}</td>
                <td>{{ $order->invoice_number }}</td>
                <td class="text-center">{{ $order->created_at->format('d/m/Y') }}</td>
                <td>{{ $order->user->name ?? '-' }}</td>
                <td class="text-end">Rp {{ number_format($sales, 0, ',', '.') }}</td>
                <td class="text-end">Rp {{ number_format($hpp, 0, ',', '.') }}</td>
                <td class="text-end fw-bold">Rp {{ number_format($profit, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-center">Tidak ada data transaksi selesai pada periode ini.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<table class="ringkasan-box">
    <tr>
        <td>Total Transaksi Selesai</td>
        <td class="text-end fw-bold">{{ $totalOrders }} Pesanan ({{ $totalItemsSold }} pcs)</td>
    </tr>
    <tr>
        <td>Total Penjualan Produk (Bruto)</td>
        <td class="text-end">Rp {{ number_format($totalProductSales, 0, ',', '.') }}</td>
    </tr>
    <tr>
        <td>Total Potongan Diskon Pelanggan</td>
        <td class="text-end">- Rp {{ number_format($totalDiscount, 0, ',', '.') }}</td>
    </tr>
    <tr>
        <td>Total Harga Pokok Penjualan (HPP)</td>
        <td class="text-end">- Rp {{ number_format($totalHpp, 0, ',', '.') }}</td>
    </tr>
    <tr style="background-color: #f1f5f9;">
        <td class="fw-bold">TOTAL LABA BERSIH (NET PROFIT)</td>
        <td class="text-end fw-bold">Rp {{ number_format($netProfit, 0, ',', '.') }}</td>
    </tr>
</table>

<div class="ttd-area">
    <div class="ttd-box">
        <div>Asahan, {{ now()->translatedFormat('d F Y') }}</div>
        <div>Mengetahui, Pemilik Toko</div>
        <div class="ttd-space">
            <span class="stempel">Toko Nambela Kids<br>VERIFIED REPORT</span>
        </div>
        <div class="fw-bold" style="text-decoration: underline;">{{ Auth::user()->name }}</div>
        <div>Owner Toko Nambela Kids</div>
    </div>
</div>

</body>
</html>