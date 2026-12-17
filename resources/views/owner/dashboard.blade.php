<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pemilik Toko - Toko Nambela Kids</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .navbar-owner { background: #2563eb(135deg, #0f172a 0%, #1e293b 100%); }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-success navbar-owner shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('owner.dashboard') }}">
            <i class="bi bi-graph-up-arrow text-warning me-2"></i>Toko Nambela Kids <span class="badge bg-warning text-dark ms-1">OWNER</span>
        </a>
        <div class="d-flex align-items-center gap-3">
            <span class="text-light small d-none d-md-inline">
                <i class="bi bi-person-circle me-1"></i> {{ Auth::user()->name }}
            </span>
            <a href="{{ route('home') }}" target="_blank" class="btn btn-sm btn-light">
                <i class="bi bi-shop me-1"></i> Lihat Toko
            </a>
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn btn-sm btn-danger">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </button>
            </form>
        </div>
    </div>
</nav>

<div class="container pb-5">
    <!-- Header & Filter Periode Laporan -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row align-items-end g-3">
                <div class="col-lg-5">
                    <h4 class="fw-bold mb-1">Laporan Keuangan & Laba Bersih</h4>
                    <p class="text-muted small mb-0">Rekapitulasi transaksi berstatus <strong>Completed (Selesai)</strong></p>
                </div>
                <div class="col-lg-7">
                    <form action="{{ route('owner.dashboard') }}" method="GET" class="row g-2 justify-content-lg-end align-items-end">
                        <div class="col-sm-4">
                            <label class="form-label small text-muted mb-1">Dari Tanggal</label>
                            <input type="date" name="start_date" value="{{ $startDate }}" class="form-control form-control-sm">
                        </div>
                        <div class="col-sm-4">
                            <label class="form-label small text-muted mb-1">Sampai Tanggal</label>
                            <input type="date" name="end_date" value="{{ $endDate }}" class="form-control form-control-sm">
                        </div>
                        <div class="col-sm-4 d-flex gap-1">
                            <button type="submit" class="btn btn-sm btn-primary w-100">
                                <i class="bi bi-funnel"></i> Filter
                            </button>
                            <a href="{{ route('owner.report.pdf', ['start_date' => $startDate, 'end_date' => $endDate]) }}" target="_blank" class="btn btn-sm btn-success w-100">
                                <i class="bi bi-printer-fill"></i> Cetak PDF
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- 4 Kartu Ringkasan Keuangan -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm h-100 border-start border-primary border-4">
                <div class="card-body">
                    <div class="text-muted small">Omzet Penjualan Produk</div>
                    <h4 class="fw-bold text-primary mt-1 mb-1">Rp {{ number_format($totalProductSales, 0, ',', '.') }}</h4>
                    <small class="text-muted">{{ $totalOrders }} transaksi ({{ $totalItemsSold }} pcs)</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm h-100 border-start border-warning border-4">
                <div class="card-body">
                    <div class="text-muted small">Total Modal (HPP) + Diskon</div>
                    <h4 class="fw-bold text-dark mt-1 mb-1">Rp {{ number_format($totalHpp + $totalDiscount, 0, ',', '.') }}</h4>
                    <small class="text-muted">HPP: Rp {{ number_format($totalHpp, 0, ',', '.') }} | Diskon: Rp {{ number_format($totalDiscount, 0, ',', '.') }}</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm h-100 border-start border-success border-4 bg-success bg-opacity-10">
                <div class="card-body">
                    <div class="text-muted small fw-semibold">Laba Bersih (Net Profit)</div>
                    <h4 class="fw-bold text-success mt-1 mb-1">Rp {{ number_format($netProfit, 0, ',', '.') }}</h4>
                    <small class="text-success">Margin bersih siap dibukukan</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm h-100 border-start border-info border-4">
                <div class="card-body">
                    <div class="text-muted small">Total Pelanggan & Member</div>
                    <h4 class="fw-bold text-info mt-1 mb-1">{{ $totalCustomers }} Pelanggan</h4>
                    <small class="text-muted">{{ $totalMembers }} Member Setia (Diskon 15%)</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Tabel Rincian Transaksi Selesai -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0"><i class="bi bi-table text-primary me-2"></i>Rincian Transaksi Selesai & Profit per Invoice</h6>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th>Invoice</th>
                                <th>Tanggal</th>
                                <th>Pelanggan</th>
                                <th class="text-end">Penjualan</th>
                                <th class="text-end">Modal (HPP)</th>
                                <th class="text-end">Diskon</th>
                                <th class="text-end text-success">Laba Bersih</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                                @php
                                    $orderSales = 0;
                                    $orderHpp   = 0;
                                    foreach ($order->items as $it) {
                                        $orderSales += $it->price * $it->quantity;
                                        $orderHpp   += ($it->product->cost_price ?? 0) * $it->quantity;
                                    }
                                    $orderProfit = ($orderSales - ($order->discount_amount ?? 0)) - $orderHpp;
                                @endphp
                                <tr>
                                    <td class="fw-semibold text-primary">{{ $order->invoice_number }}</td>
                                    <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                    <td>{{ $order->user->name ?? '-' }}</td>
                                    <td class="text-end">Rp {{ number_format($orderSales, 0, ',', '.') }}</td>
                                    <td class="text-end text-muted">Rp {{ number_format($orderHpp, 0, ',', '.') }}</td>
                                    <td class="text-end text-danger">-Rp {{ number_format($order->discount_amount ?? 0, 0, ',', '.') }}</td>
                                    <td class="text-end fw-bold text-success">Rp {{ number_format($orderProfit, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">Belum ada transaksi selesai pada periode ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Produk Terlaris -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0"><i class="bi bi-trophy-fill text-warning me-2"></i>5 Produk Terlaris</h6>
                </div>
                <div class="list-group list-group-flush small">
                    @forelse($topProducts as $idx => $top)
                        <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <div>
                                <span class="badge bg-primary me-1">#{{ $idx + 1 }}</span>
                                <strong>{{ $top->product->name ?? 'Produk Dihapus' }}</strong>
                                <div class="text-muted mt-1">Omzet: Rp {{ number_format($top->total_omzet, 0, ',', '.') }}</div>
                            </div>
                            <span class="badge bg-success rounded-pill">{{ $top->total_qty }} pcs</span>
                        </div>
                    @empty
                        <div class="p-4 text-center text-muted">Belum ada data penjualan produk.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>