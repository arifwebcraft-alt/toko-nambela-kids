@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Daftar Pesanan Masuk</h3>
</div>

<div class="card border-0 shadow-sm p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>No. Invoice</th>
                    <th>Pembeli</th>
                    <th>Total Bayar</th>
                    <th>Metode</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th width="130">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $index => $order)
                <tr>
                    
                    <td>{{ $index + 1 }}</td>
                    <td class="fw-bold text-primary">{{ $order->invoice_number }}</td>
                    <td>
                        <div class="fw-semibold">{{ $order->user->name }}</div>
                        <small class="text-muted">{{ $order->user->phone ?? '-' }}</small>
                    </td>
                    <td class="fw-semibold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                    <td><span class="badge bg-light text-dark border text-uppercase">{{ $order->payment_method }}</span></td>
                    <td>
                        @php
                            $badge = match($order->status) {
                                'pending' => 'bg-warning text-dark',
                                'paid' => 'bg-info text-dark',
                                'shipped' => 'bg-primary',
                                'completed' => 'bg-success',
                                'cancelled' => 'bg-danger',
                            };
                        @endphp
                        <span class="badge {{ $badge }} text-uppercase">{{ $order->status }}</span>
                    </td>
                    <td>{{ $order->created_at->format('d M Y, H:i') }} WIB</td>
                    <td>
                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#detailOrderModal{{ $order->id }}">
                            Detail & Proses
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-4">Belum ada pesanan masuk dari pembeli.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Semua Modal Detail & Update Status di luar tabel -->
@foreach($orders as $order)
<div class="modal fade" id="detailOrderModal{{ $order->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Pesanan #{{ $order->invoice_number }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <small class="text-muted d-block">Nama Penerima:</small>
                        <strong>{{ $order->user->name }}</strong> ({{ $order->user->phone ?? '-' }})
                        <small class="text-muted d-block mt-2">Alamat Pengiriman:</small>
                        <p class="mb-0">{{ $order->shipping_address }}</p>
                    </div>
                    <div class="col-md-6 text-center">
                        <small class="text-muted d-block">Metode Pembayaran:</small>
                        {{-- <strong class="text-uppercase">{{ $order->payment_method }}</strong> --}}
                       @if($order->payment_proof)
                            <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank" title="Klik untuk memperbesar bukti pembayaran">
                                <img src="{{ asset('storage/' . $order->payment_proof) }}" class="img-thumbnail" style="max-height: 125px; cursor: zoom-in;">
                            </a>
                            {{-- <div class="small text-primary mt-1"><i class="bi bi-zoom-in"></i> Klik gambar untuk memperbesar</div> --}}
                        @else
                            <span class="badge bg-secondary">COD / Tanpa Bukti</span>
                        @endif
                    </div>
                </div>

                <h6 class="fw-bold border-top pt-3">Rincian Item Produk</h6>
                <table class="table table-sm table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th>Ukuran</th>
                            <th>Qty</th>
                            <th>Harga Satuan</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                        <tr>
                            <td>{{ $item->product->name }}</td>
                            <td>{{ $item->size }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <form action="{{ route('admin.orders.update', $order->id) }}" method="POST" class="border-top pt-3 mt-3">
                    @csrf
                    @method('PUT')
                    <label class="form-label fw-bold">Ubah Status Pesanan:</label>
                    <div class="input-group">
                        <select name="status" class="form-select">
                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending (Menunggu Konfirmasi)</option>
                            <option value="paid" {{ $order->status == 'paid' ? 'selected' : '' }}>Paid (Sudah Dibayar / Dikemas)</option>
                            <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped (Sedang Dikirim)</option>
                            <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed (Selesai)</option>
                            <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled (Dibatalkan)</option>
                        </select>
                        <button type="submit" class="btn btn-success">Update Status</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach
@endsection