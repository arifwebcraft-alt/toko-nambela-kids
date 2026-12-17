<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Toko Nambela Kids</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { min-height: 100vh; background: #1e293b; color: #fff; }
        .sidebar a { color: #cbd5e1; text-decoration: none; padding: 12px 20px; display: block; border-radius: 8px; margin-bottom: 4px; }
        .sidebar a:hover, .sidebar a.active { background: #3b82f6; color: #fff; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2 sidebar p-3">
            <h5 class="fw-bold text-white mb-1"><i class="bi bi-shop"></i> Toko Nambela Kids</h5>
            <small class="text-secondary d-block mb-4">Panel Admin Toko</small>
            
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
            <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <i class="bi bi-tags me-2"></i> Kategori Produk
            </a>
            <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam me-2"></i> Data Produk
            </a>
            <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                <i class="bi bi-cart-check me-2"></i> Pesanan Masuk
            </a>
            <hr class="border-secondary my-3">
            <a href="{{ route('home') }}" target="_blank" class="text-warning">
                <i class="bi bi-shop me-2"></i> Lihat Toko (Front-Office)
            </a>

            <hr class="border-secondary my-4">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-danger w-100 btn-sm">
                    <i class="bi bi-box-arrow-left"></i> Logout
                </button>
            </form>
        </div>

        <!-- Konten Utama -->
        <div class="col-md-10 p-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Status Aktivasi Notifikasi Suara Kasir -->
            <div class="d-flex justify-content-end align-items-center mb-3 gap-2">
                <button id="btn-enable-sound" type="button" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-volume-up-fill"></i> Aktifkan Suara Notifikasi Pesanan
                </button>
                <span id="sound-status" class="badge bg-secondary">Suara Standby</span>
            </div>

            <!-- Banner Notifikasi Pesanan Baru Real-Time -->
            <div id="realtime-order-alert" class="alert alert-success shadow-sm d-none align-items-center justify-content-between" role="alert">
                <div>
                    <i class="bi bi-bell-fill fs-5 me-2"></i>
                    <strong>Pesanan Baru Masuk!</strong> <span id="alert-order-detail"></span>
                </div>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-success fw-semibold">Lihat Pesanan</a>
            </div>
            @yield('content')
        </div>
    </div>
</div>
@if(auth()->check() && auth()->user()->role === 'admin' && request()->is('admin*'))
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Pastikan 100% hanya jalan di URL /admin
    if (!window.location.pathname.startsWith('/admin')) return;

    let lastKnownOrderId = {{ \App\Models\Order::max('id') ?? 0 }};

    const btnSound = document.getElementById('btn-enable-sound');
    const soundStatus = document.getElementById('sound-status');
    const alertBox = document.getElementById('realtime-order-alert');
    const alertDetail = document.getElementById('alert-order-detail');

    function playOrderNotificationSound(invoice, customer, total) {
        // 1. Bunyi nada bel kasir (Web Audio API)
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            if (ctx.state === 'suspended') ctx.resume();
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.type = 'sine';
            osc.frequency.setValueAtTime(880, ctx.currentTime);
            osc.frequency.setValueAtTime(1174.66, ctx.currentTime + 0.18);
            gain.gain.setValueAtTime(0.25, ctx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.6);
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.start();
            osc.stop(ctx.currentTime + 0.6);
        } catch (e) {}

        // 2. Suara pengumuman Bahasa Indonesia sampai tuntas baru reload
        if ('speechSynthesis' in window) {
            window.speechSynthesis.cancel();
            const pesan = new SpeechSynthesisUtterance(
                `Pesanan baru masuk dari ${customer}, total ${total} rupiah.`
            );
            pesan.lang = 'id-ID';
            pesan.rate = 1.0;
            pesan.pitch = 1.05;

            // Tunggu suara selesai bicara (onend), baru reload halaman /admin/orders
            pesan.onend = function () {
                if (window.location.pathname.includes('/admin/orders')) {
                    window.location.reload();
                }
            };

            setTimeout(() => window.speechSynthesis.speak(pesan), 450);
        } else if (window.location.pathname.includes('/admin/orders')) {
            setTimeout(() => window.location.reload(), 3000);
        }
    }

    if (btnSound) {
        btnSound.addEventListener('click', function () {
            if (soundStatus) {
                soundStatus.className = 'badge bg-success';
                soundStatus.innerHTML = '<i class="bi bi-broadcast"></i> Suara Notifikasi Aktif';
            }
            btnSound.classList.replace('btn-outline-primary', 'btn-primary');

            if ('speechSynthesis' in window) {
                window.speechSynthesis.cancel();
                const tes = new SpeechSynthesisUtterance('Notifikasi suara pesanan Toko Nambela Kids aktif.');
                tes.lang = 'id-ID';
                window.speechSynthesis.speak(tes);
            }
        });
    }

    // Cek pesanan baru setiap 5 detik
    setInterval(function () {
        if (!window.location.pathname.startsWith('/admin')) return;

        fetch("{{ route('admin.orders.check') }}")
            .then(res => res.json())
            .then(data => {
                if (data.latest_id > lastKnownOrderId) {
                    lastKnownOrderId = data.latest_id;

                    if (alertDetail && alertBox) {
                        alertDetail.textContent = `${data.invoice} dari ${data.customer} (Rp ${data.total_price})`;
                        alertBox.classList.remove('d-none');
                        alertBox.classList.add('d-flex');
                    }

                    playOrderNotificationSound(data.invoice, data.customer, data.total_price);
                }
            })
            .catch(err => console.error(err));
    }, 5000);
});
</script>
@endif
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</body>
</html>