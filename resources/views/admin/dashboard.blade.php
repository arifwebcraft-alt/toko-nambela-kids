@extends('admin.layout')

@section('content')
@php
    $totalCategories  = \App\Models\Category::count();
    $totalProducts    = \App\Models\Product::count();
    $totalOrders      = \App\Models\Order::count();
    $pendingOrders    = \App\Models\Order::whereIn('status', ['pending', 'processing'])->count();
    $recentOrders     = \App\Models\Order::with('user')->latest()->take(5)->get();
    $lowStockProducts = \App\Models\Product::with('category')->where('stock', '<=', 15)->orderBy('stock', 'asc')->get();

    // 1. Deteksi Pelanggan Pasif (Sudah > 30 hari tidak berbelanja atau belum pernah belanja)
    $passiveCustomers = \App\Models\User::whereNotIn('role', ['admin', 'owner'])
        ->withMax('orders', 'created_at')
        ->withCount('orders')
        ->get()
        ->filter(function ($user) {
            if (!$user->orders_max_created_at) {
                return true; // Belum pernah berbelanja sama sekali
            }
            return \Carbon\Carbon::parse($user->orders_max_created_at)->diffInDays(now()) >= 30;
        })
        ->sortBy('orders_max_created_at')
        ->take(8);

    // 2. Data Grafik Omzet 6 Bulan Terakhir
    $chartLabels = [];
    $chartTotals = [];
    for ($i = 5; $i >= 0; $i--) {
        $monthDate = now()->subMonths($i);
        $chartLabels[] = $monthDate->translatedFormat('M Y');
        $monthlySum = \App\Models\Order::where('status', '!=', 'cancelled')
            ->whereYear('created_at', $monthDate->year)
            ->whereMonth('created_at', $monthDate->month)
            ->sum('total_price');
        $chartTotals[] = (int) $monthlySum;
    }
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Dashboard Admin</h3>
        <small class="text-muted">Ringkasan operasional <strong>Toko Nambela Kids</strong> &mdash; Tanjung Tiram, Kab. Batu Bara</small>
    </div>
    <span class="badge bg-light text-dark border px-3 py-2">
        <i class="bi bi-clock me-1 text-primary"></i> {{ now()->format('d M Y, H:i') }} WIB
    </span>
</div>

<!-- 4 Kartu Metrik Utama -->
<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small mb-1">Total Kategori</div>
                <h2 class="fw-bold text-primary mb-0">{{ $totalCategories }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small mb-1">Total Produk</div>
                <h2 class="fw-bold text-success mb-0">{{ $totalProducts }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small mb-1">Total Pesanan</div>
                <h2 class="fw-bold text-warning mb-0">{{ $totalOrders }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card border-0 shadow-sm h-100 border-start border-danger border-4">
            <div class="card-body">
                <div class="text-muted small mb-1">Perlu Diproses</div>
                <h2 class="fw-bold text-danger mb-0">{{ $pendingOrders }}</h2>
            </div>
        </div>
    </div>
</div>

<!-- Grafik Tren Penjualan & Widget Peringatan Stok -->
<div class="row g-4 mb-4">
    <!-- Grafik Omzet 6 Bulan Terakhir -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class="bi bi-bar-chart-line-fill text-primary me-2"></i>Grafik Omzet Penjualan (6 Bulan Terakhir)</h6>
                <span class="badge bg-primary-subtle text-primary">Realtime</span>
            </div>
            <div class="card-body">
                <canvas id="adminSalesChart" height="135"></canvas>
            </div>
        </div>
    </div>

    <!-- Widget Peringatan Stok Menipis -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class="bi bi-exclamation-triangle-fill text-danger me-2"></i>Peringatan Stok Menipis (&le; 15)</h6>
                <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-secondary">Kelola Stok</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th class="text-end">Sisa Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lowStockProducts as $item)
                        <tr>
                            <td class="fw-semibold">{{ $item->name }}</td>
                            <td class="text-muted">{{ $item->category->name ?? '-' }}</td>
                            <td class="text-end">
                                <span class="badge {{ $item->stock <= 5 ? 'bg-danger' : 'bg-warning text-dark' }}">
                                    {{ $item->stock }} pcs
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center text-success py-4">
                                <i class="bi bi-check-circle me-1"></i> Semua stok produk dalam kondisi aman!
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Widget 5 Pesanan Terbaru -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class="bi bi-receipt text-primary me-2"></i>5 Pesanan Terbaru</h6>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-primary">Semua Pesanan</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>Invoice</th>
                            <th>Pembeli</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentOrders as $order)
                        <tr>
                            <td class="fw-semibold text-primary">{{ $order->invoice_number }}</td>
                            <td>{{ $order->user->name ?? '-' }}</td>
                            <td class="fw-semibold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                            <td>
                                @php
                                    $badge = match($order->status) {
                                        'pending' => 'bg-warning text-dark',
                                        'processing' => 'bg-info text-dark',
                                        'shipped' => 'bg-primary',
                                        'completed' => 'bg-success',
                                        'cancelled' => 'bg-danger',
                                        default => 'bg-secondary',
                                    };
                                @endphp
                                <span class="badge {{ $badge }}">{{ strtoupper($order->status) }}</span>
                            </td>
                            <td class="text-muted">{{ $order->created_at->format('d M, H:i') }} WIB</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada pesanan masuk.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Widget Respon Admin: Retensi Pelanggan Pasif (Kirim Diskon via WA) -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100 border-top border-success border-3">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-bold mb-0"><i class="bi bi-whatsapp text-success me-2"></i>Retensi Pelanggan Pasif (&ge; 30 Hari)</h6>
                    <small class="text-muted">Kirim notifikasi promo &amp; diskon otomatis via WhatsApp</small>
                </div>
                <span class="badge bg-success">{{ $passiveCustomers->count() }} Pelanggan</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>Pelanggan</th>
                            <th>Terakhir Belanja</th>
                            <th class="text-end">Aksi Admin</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($passiveCustomers as $cust)
                        @php
                            $lastDate = $cust->orders_max_created_at ? \Carbon\Carbon::parse($cust->orders_max_created_at) : null;
                            $daysAgo = $lastDate ? $lastDate->diffInDays(now()) : null;

                            // Format nomor HP ke standar WhatsApp (628xxx)
                            $rawPhone = preg_replace('/[^0-9]/', '', $cust->phone ?? '081260000000');
                            if (str_starts_with($rawPhone, '0')) {
                                $waPhone = '62' . substr($rawPhone, 1);
                            } elseif (!str_starts_with($rawPhone, '62')) {
                                $waPhone = '62' . $rawPhone;
                            } else {
                                $waPhone = $rawPhone;
                            }

                            $waMessage = urlencode(
                                "Halo Kak *{$cust->name}*! Apa kabar? Kami dari *Toko Nambela Kids (Tanjung Tiram)* kangen nih karena Kakak sudah lama tidak berbelanja di toko kami. Khusus hari ini, nikmati *DISKON SPESIAL 15%* untuk koleksi kemeja & pakaian terbaru kami! Yuk cek katalognya sekarang sebelum kehabisan stok."
                            );
                        @endphp
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $cust->name }}</div>
                                <div class="text-muted" style="font-size: 11px;">{{ $cust->phone ?? 'No. HP belum diisi' }} &bull; {{ $cust->orders_count }}x order</div>
                            </td>
                            <td>
                                @if($lastDate)
                                    <span class="badge bg-warning-subtle text-warning-emphasis">
                                        {{ $daysAgo }} hari lalu ({{ $lastDate->format('d M Y') }})
                                    </span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary">Belum pernah order</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="https://wa.me/{{ $waPhone }}?text={{ $waMessage }}" target="_blank"
                                   class="btn btn-sm btn-success fw-semibold">
                                    <i class="bi bi-whatsapp me-1"></i> Kirim Diskon
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted py-4">Semua pelanggan aktif berbelanja dalam 30 hari terakhir.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('adminSalesChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    label: 'Total Omzet (Rp)',
                    data: @json($chartTotals),
                    backgroundColor: 'rgba(238, 77, 45, 0.8)',
                    borderColor: 'rgba(238, 77, 45, 1)',
                    borderWidth: 1,
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Omzet: Rp ' + context.parsed.y.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });
    }
});
</script>
@endsection