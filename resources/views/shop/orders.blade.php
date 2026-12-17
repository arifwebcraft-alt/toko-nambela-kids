@extends('shop.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0"><i class="bi bi-receipt text-shopee"></i> Riwayat Pesanan Saya</h4>
    <a href="{{ route('home') }}" class="btn btn-outline-shopee btn-sm fw-semibold">
        <i class="bi bi-arrow-left"></i> Kembali ke Beranda
    </a>
</div>

@forelse($orders as $order)
<div class="bg-white rounded-3 shadow-sm p-4 mb-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center border-bottom pb-2 mb-3">
        <div>
            <span class="fw-bold text-dark">{{ $order->invoice_number }}</span>
            <span class="text-muted small ms-2">{{ $order->created_at->format('d M Y, H:i') }}</span>
            <span class="badge bg-light text-dark border ms-2">
                {{ $order->region === 'luar_pulau' ? 'Luar Pulau' : 'Dalam Pulau' }}
            </span>
        </div>
        <div>
            @php
                $statusMap = [
                    'pending' => ['Menunggu Pembayaran / Konfirmasi', 'bg-warning text-dark'],
                    'processing' => ['Lunas - Sedang Dikemas', 'bg-info text-dark'],
                    'shipped' => ['Sedang Dikirim', 'bg-primary'],
                    'completed' => ['Selesai', 'bg-success'],
                    'cancelled' => ['Dibatalkan', 'bg-danger'],
                ];
                $st = $statusMap[$order->status] ?? [$order->status, 'bg-secondary'];
            @endphp
            <span class="badge {{ $st[1] }} px-3 py-2">{{ $st[0] }}</span>
        </div>
    </div>

    <!-- Daftar Item Pesanan -->
    @foreach($order->items as $item)
    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
        <div class="d-flex align-items-center gap-3">
            <img src="{{ $item->product->image ? asset('storage/' . $item->product->image) : asset('images/image1.jpeg') }}"
                 width="55" height="55" class="rounded object-fit-cover border">
            <div>
                <div class="fw-semibold">{{ $item->product->name }}</div>
                <small class="text-muted">Ukuran: {{ $item->size }} | Qty: {{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</small>
            </div>
        </div>

        <!-- Tombol Beri Ulasan Bintang jika Pesanan Selesai -->
        @if($order->status === 'completed')
            @if(in_array($order->id . '-' . $item->product_id, $reviewedPairs))
                <span class="badge bg-success-subtle text-success border border-success">
                    <i class="bi bi-star-fill text-warning"></i> Sudah Diulas
                </span>
            @else
                <button class="btn btn-sm btn-outline-shopee" data-bs-toggle="modal" data-bs-target="#reviewModal{{ $order->id }}_{{ $item->product_id }}">
                    <i class="bi bi-star"></i> Beri Nilai & Ulasan
                </button>

                <!-- Modal Form Ulasan -->
                <div class="modal fade" id="reviewModal{{ $order->id }}_{{ $item->product_id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <form action="{{ route('orders.review', $order->id) }}" method="POST" class="modal-content">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $item->product_id }}">
                            <div class="modal-header">
                                <h6 class="modal-title fw-bold">Ulas Produk: {{ $item->product->name }}</h6>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Rating Bintang</label>
                                    <select name="rating" class="form-select" required>
                                        <option value="5">⭐⭐⭐⭐⭐ (5 - Sangat Puas)</option>
                                        <option value="4">⭐⭐⭐⭐ (4 - Puas)</option>
                                        <option value="3">⭐⭐⭐ (3 - Cukup)</option>
                                        <option value="2">⭐⭐ (2 - Kurang)</option>
                                        <option value="1">⭐ (1 - Kecewa)</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Komentar Ulasan</label>
                                    <textarea name="comment" class="form-control" rows="3" placeholder="Bagaimana kualitas bahan dan ukurannya?"></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-shopee">Kirim Ulasan</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif
        @endif
    </div>
    @endforeach

    <!-- Ringkasan Tagihan -->
    <div class="d-flex justify-content-between align-items-center pt-2 border-top">
        <div class="small text-muted">
            Diskon: <span class="text-success fw-semibold">-Rp {{ number_format($order->discount_amount ?? 0, 0, ',', '.') }}</span>
            | Ongkir: <span class="text-dark fw-semibold">Rp {{ number_format($order->shipping_cost ?? 0, 0, ',', '.') }}</span>
        </div>
        <div class="fs-5 fw-bold" style="color: #2563eb;">
            Total Bayar: Rp {{ number_format($order->total_price, 0, ',', '.') }}
        </div>
    </div>

    <!-- Baris Tombol Aksi -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3 pt-3 border-top">
        <div class="d-flex flex-wrap align-items-center gap-2">
            @if($order->status === 'pending' && strtolower($order->payment_method ?? '') !== 'cod')
                <!-- Tombol Bayar QRIS / Midtrans Snap -->
                <button type="button" onclick="payWithMidtrans({{ $order->id }}, this)" class="btn btn-sm btn-success fw-semibold">
                    <i class="bi bi-qr-code-scan"></i> Bayar QRIS / E-Wallet
                </button>

                <!-- Upload Bukti Transfer Manual -->
                <form action="{{ route('orders.reupload', $order->id) }}" method="POST" enctype="multipart/form-data" class="d-flex flex-wrap align-items-center gap-2 m-0">
                    @csrf
                    <input type="file" name="payment_proof" accept="image/*" class="form-control form-control-sm" required style="max-width: 210px;">
                    <button type="submit" class="btn btn-sm btn-warning text-dark fw-semibold">
                        <i class="bi bi-upload"></i> Upload Bukti
                    </button>
                </form>
            @endif

            @if($order->status === 'shipped')
                <form action="{{ route('orders.receive', $order->id) }}" method="POST" class="m-0">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn btn-sm btn-success fw-semibold">
                        <i class="bi bi-check2-circle"></i> Pesanan Diterima
                    </button>
                </form>
            @endif
        </div>

        <div class="d-flex align-items-center gap-2 ms-auto">
            <a href="{{ route('orders.invoice', $order->id) }}" target="_blank" class="btn btn-sm btn-outline-dark">
                <i class="bi bi-printer"></i> Cetak Invoice
            </a>
        </div>
    </div>
</div>
@empty
<div class="bg-white rounded-3 shadow-sm p-5 text-center">
    <p class="text-muted mb-2">Anda belum memiliki riwayat pesanan.</p>
    <a href="{{ route('home') }}" class="btn btn-shopee">Mulai Belanja</a>
</div>
@endforelse

@php
    $isProduction = filter_var(env('MIDTRANS_IS_PRODUCTION', false), FILTER_VALIDATE_BOOLEAN);
    $snapJsUrl = $isProduction
        ? 'https://app.midtrans.com/snap/snap.js'
        : 'https://app.sandbox.midtrans.com/snap/snap.js';
@endphp

<script src="{{ $snapJsUrl }}" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>
<script>
    function payWithMidtrans(orderId, btn) {
        const originalText = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Memuat QRIS...';

       fetch(`/orders/${orderId}/snap-token`, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        })
        .then(async res => {
            if (res.status === 419) {
                throw new Error('Sesi halaman habis (419). Silakan refresh halaman lalu coba lagi.');
            }
            const data = await res.json();
            if (!res.ok) {
                throw new Error(data.error || ('Server error HTTP ' + res.status));
            }
            return data;
        })
        .then(data => {
            btn.disabled = false;
            btn.innerHTML = originalText;

            window.snap.pay(data.snap_token, {
                onSuccess: function(result) {
                    fetch(`/orders/${orderId}/midtrans-success`, {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        }
                    }).then(() => {
                        alert('Pembayaran berhasil! Status pesanan otomatis diperbarui.');
                        window.location.reload();
                    });
                },
                onPending: function(result) {
                    alert('Menunggu penyelesaian pembayaran QRIS / Virtual Account Anda.');
                },
                onError: function(result) {
                    alert('Terjadi kesalahan saat memproses pembayaran.');
                }
            });
        })
        .catch(err => {
            btn.disabled = false;
            btn.innerHTML = originalText;
            alert('Gagal: ' + err.message);
        });
    }
</script>
@endsection