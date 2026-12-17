<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Nambela Kids - Toko Pakaian Anak</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background-color: #f5f5f5; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .shopee-header { background: linear-gradient(180deg, #2563eb 0%, #1d4ed8 100%); color: #fff; }
        .top-bar { font-size: 0.82rem; border-bottom: 1px solid rgba(255,255,255,0.18); }
        .top-bar a { color: #fff; text-decoration: none; }
        .top-bar a:hover { opacity: 0.85; }
        .btn-shopee { background-color: #2563eb; color: #fff; border: none; }
        .btn-shopee:hover { background-color: #1e40af; color: #fff; }
        .btn-outline-shopee { border: 1px solid #2563eb; color: #2563eb; background: #eff6ff; }
        .btn-outline-shopee:hover { background: #2563eb; color: #fff; }
        .text-shopee { color: #2563eb !important; }
        .product-card { transition: all 0.2s ease; border: 1px solid transparent; }
        .product-card:hover { transform: translateY(-4px); border-color: #2563eb; box-shadow: 0 6px 16px rgba(37,99,235,0.15) !important; }
        .category-box { transition: all 0.2s; background: #fff; border: 1px solid #efefef; }
        .category-box:hover, .category-box.active { border-color: #2563eb; background: #eff6ff; transform: translateY(-2px); }
        .top-bar .dropdown-menu {
            background-color: #ffffff !important;
            z-index: 1050;
        }
        .top-bar .dropdown-menu .dropdown-item {
            color: #212529 !important;
        }
        .top-bar .dropdown-menu .dropdown-item:hover {
            background-color: #eff6ff !important;
            color: #2563eb !important;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

<!-- Header Utama ala Shopee -->
<header class="shopee-header shadow-sm sticky-top">
    <!-- Top Mini Bar -->
    <div class="top-bar py-1">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-3">
                <span><i class="bi bi-geo-alt-fill"></i> Jl. Datuk Lima Puluh, Kab. Batu Bara</span>
                <span class="d-none d-md-inline">|</span>
                <span class="d-none d-md-inline">Ikuti Kami:
                    <a href="https://instagram.com" target="_blank" class="ms-1" title="Instagram Toko Nambela Kids"><i class="bi bi-instagram"></i></a>
                    <a href="https://tiktok.com" target="_blank" class="ms-1" title="TikTok Toko Nambela Kids"><i class="bi bi-tiktok"></i></a>
                    <a href="https://wa.me/6283129305440" target="_blank" class="ms-1" title="Chat WhatsApp Toko"><i class="bi bi-whatsapp"></i></a>
                </span>
                @auth
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="fw-bold text-warning"><i class="bi bi-shop-window"></i> Masuk Seller / Admin Centre</a>
                    @elseif(Auth::user()->role === 'owner')
                        <a href="{{ route('owner.dashboard') }}" class="fw-bold text-warning"><i class="bi bi-graph-up-arrow"></i> Panel Pemilik Toko (Owner)</a>
                    @endif
                @endauth
            </div>

            <div class="d-flex gap-3 align-items-center">
                @auth
                    @if(in_array(Auth::user()->role, ['customer', 'member']))
                        @php
                            $userOrders = \App\Models\Order::where('user_id', Auth::id())->latest()->get();
                            $orderCount = $userOrders->count();
                            // Susun notifikasi dinamis dari riwayat pesanan & status member
                            $notifList = [];
                            if (Auth::user()->is_member || Auth::user()->role === 'member') {
                                $notifList[] = ['icon' => 'bi-gem text-warning', 'title' => 'Status Member Setia Aktif!', 'desc' => 'Nikmati potongan diskon 15% otomatis di setiap transaksi.'];
                            } elseif ($orderCount == 0) {
                                $notifList[] = ['icon' => 'bi-gift-fill text-danger', 'title' => 'Voucher Pelanggan Baru 10%', 'desc' => 'Gunakan pada checkout pertama Anda hari ini!'];
                            } else {
                                $notifList[] = ['icon' => 'bi-award text-primary', 'title' => '1 Transaksi Lagi Jadi Member', 'desc' => 'Selesaikan 1 pesanan lagi untuk membuka Diskon Member 15%.'];
                            }
                            foreach ($userOrders->take(3) as $ord) {
                                $labelStatus = match($ord->status) {
                                    'pending' => 'menunggu konfirmasi admin.',
                                    'processing' => 'sedang dikemas oleh toko.',
                                    'shipped' => 'sedang dalam pengiriman kurir!',
                                    'completed' => 'telah selesai. Yuk beri ulasan bintang!',
                                    default => 'dibatalkan.'
                                };
                                $notifList[] = [
                                    'icon' => 'bi-bag-check-fill text-success',
                                    'title' => 'Pesanan ' . $ord->invoice_number,
                                    'desc' => 'Status pesanan Anda ' . $labelStatus
                                ];
                            }
                        @endphp

                        @if (Auth::user()->is_member || Auth::user()->role === 'member')
                            <span class="badge bg-warning text-dark d-none d-sm-inline"><i class="bi bi-gem"></i> Member Setia (15%)</span>
                        @elseif($orderCount == 0)
                            <span class="badge bg-light text-danger d-none d-sm-inline"><i class="bi bi-gift-fill"></i> Promo Baru 10%</span>
                        @else
                            <span class="badge bg-info text-dark d-none d-sm-inline"><i class="bi bi-award"></i> 1x Order Lagi Member</span>
                        @endif

                        <!-- Dropdown Lonceng Notifikasi -->
                        <div class="dropdown">
                            <a href="{{ route('help') }}"><i class="bi bi-question-circle"></i> Bantuan</a>
                            <a href="#" class="position-relative text-white" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-bell-fill fs-6"></i> Notifikasi
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark" style="font-size: 0.65rem;">
                                    {{ count($notifList) }}
                                </span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2" style="width: 310px;">
                                <li class="px-2 py-1 border-bottom fw-bold text-dark small">Notifikasi Terbaru</li>
                                @foreach($notifList as $n)
                                <li>
                                    <a class="dropdown-item rounded-2 py-2 text-wrap" href="{{ route('orders.my') }}">
                                        <div class="fw-semibold small text-dark"><i class="bi {{ $n['icon'] }} me-1"></i> {{ $n['title'] }}</div>
                                        <div class="text-muted" style="font-size: 0.75rem;">{{ $n['desc'] }}</div>
                                    </a>
                                </li>
                                @endforeach
                            </ul>
                        </div>

                        <a href="{{ route('orders.my') }}"><i class="bi bi-receipt"></i> Pesanan Saya</a>
                    @endif

                    <!-- Dropdown Akun & Pengaturan -->
                    <div class="dropdown">
                        <a href="#" class="dropdown-toggle fw-semibold text-white" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                            <li><a class="dropdown-item small" href="{{ route('home') }}"><i class="bi bi-house-door me-2"></i> Beranda Toko</a></li>
                            @if(in_array(Auth::user()->role, ['customer', 'member']))
                                <li><a class="dropdown-item small" href="{{ route('orders.my') }}"><i class="bi bi-receipt me-2"></i> Pesanan Saya</a></li>
                                <li><a class="dropdown-item small" href="{{ route('account.settings') }}"><i class="bi bi-gear me-2"></i> Pengaturan Akun</a></li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item small text-danger fw-semibold">
                                        <i class="bi bi-box-arrow-right me-2"></i> Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('register') }}" class="fw-semibold">Daftar (Diskon 10%)</a>
                    <span>|</span>
                    <a href="{{ route('login') }}" class="fw-semibold">Log In</a>
                @endauth
            </div>
        </div>
    </div>

    <!-- Main Search & Cart Bar -->
    <div class="container py-3">
        <div class="row align-items-center g-2">
            <div class="col-6 col-md-3">
                <a class="navbar-brand text-white fs-4 fw-bold d-flex align-items-center gap-2" href="{{ route('home') }}">
                    {{-- <i class="bi bi-bag-heart-fill fs-3"></i> --}}
                    <a class="navbar-brand text-white d-inline-flex align-items-center gap-2 m-0 p-0" href="{{ route('home') }}">
                    <i class="bi bi-bag-heart-fill" style="font-size: 2.3rem; line-height: 1;"></i>
                    <div class="d-flex flex-column justify-content-center" >
                        <span class="fw-bold" style="font-size: 1.45rem; line-height: 1.05; letter-spacing: -0.3px;">Toko Nambela Kids</span>
                        <span class="fw-normal opacity-90" style="font-size: 0.78rem; line-height: 1.1; margin-top: 2px;">Collection 3</span>
                    </div>
                    </a>
                </a>
            </div>
            <div class="col-12 col-md-7 order-3 order-md-2">
                <form action="{{ route('home') }}" method="GET" class="bg-white p-1 rounded-2 d-flex shadow-sm">
                    <input class="form-control border-0 shadow-none" type="search" name="search" value="{{ request('search') }}" placeholder="Cari setelan anak, dress, kemeja dino, baju bayi...">
                    <button class="btn btn-shopee px-4" type="submit"><i class="bi bi-search"></i></button>
                </form>
            </div>
            <div class="col-6 col-md-2 text-end order-2 order-md-3">
                @auth
                    @if(in_array(Auth::user()->role, ['customer', 'member']))
                        <a href="{{ route('cart.index') }}" class="btn btn-link text-white position-relative text-decoration-none">
                            <i class="bi bi-cart3 fs-3"></i>
                            @php $cartCount = \App\Models\Cart::where('user_id', Auth::id())->sum('quantity'); @endphp
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-white text-shopee fw-bold">
                                {{ $cartCount }}
                            </span>
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-link text-white text-decoration-none">
                        <i class="bi bi-cart3 fs-3"></i>
                    </a>
                @endauth
            </div>
        </div>
    </div>
</header>

<!-- Konten Utama -->
<main class="container pt-3 pb-4 mt-2 flex-grow-1">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm">
            <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm">
            <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</main>

<!-- Footer Toko -->
<footer class="bg-white border-top pt-4 pb-3 mt-5">
    <div class="container">
        <div class="row g-4 pb-3 border-bottom">
            <div class="col-md-4">
                <h6 class="fw-bold text-shopee">Toko Nambela Kids</h6>
                <p class="text-muted small mb-2">Pusat pakaian anak laki-laki & perempuan, perlengkapan bayi, hingga busana muslim anak dengan harga terjangkau.</p>
                <p class="text-muted small mb-0"><i class="bi bi-geo-alt"></i> Jl. Datuk Lima Puluh, Empat Negeri, Kec. Lima Puluh, Kab. Batu Bara, Sumatera Utara</p>
            </div>
            <div class="col-md-3">
                <h6 class="fw-bold text-dark">KEUNTUNGAN BELANJA</h6>
                <ul class="list-unstyled text-muted small mb-0">
                    <li><i class="bi bi-check2 text-success"></i> Diskon 10% Pelanggan Baru</li>
                    <li><i class="bi bi-check2 text-success"></i> Diskon 15% Member Setia</li>
                    <li><i class="bi bi-check2 text-success"></i> Pengiriman Dalam & Luar Pulau</li>
                </ul>
            </div>
            <div class="col-md-2">
                <h6 class="fw-bold text-dark">SOSIAL MEDIA</h6>
                <div class="d-flex flex-column gap-1 small">
                    <a href="https://wa.me/6283129305440" target="_blank" class="text-decoration-none text-success fw-semibold">
                        <i class="bi bi-whatsapp"></i> WhatsApp Admin
                    </a>
                    <a href="https://instagram.com" target="_blank" class="text-decoration-none text-danger fw-semibold">
                        <i class="bi bi-instagram"></i> @Nambela Kidskids
                    </a>
                    <a href="https://tiktok.com" target="_blank" class="text-decoration-none text-dark fw-semibold">
                        <i class="bi bi-tiktok"></i> @Nambela Kidskids.id
                    </a>
                </div>
            </div>
            <div class="col-md-3">
                <h6 class="fw-bold text-dark">GALERI TOKO FISIK</h6>
                <div class="d-flex gap-2">
                    <img src="{{ asset('images/image1.jpeg') }}" class="rounded object-fit-cover" width="65" height="50">
                    <img src="{{ asset('images/image3.jpeg') }}" class="rounded object-fit-cover" width="65" height="50">
                    <img src="{{ asset('images/image4.jpeg') }}" class="rounded object-fit-cover" width="65" height="50">
                </div>
            </div>
        </div>
        <div class="text-center text-muted small pt-3">
            &copy; {{ date('Y') }} Toko Nambela Kids &mdash; Sistem Informasi E-Commerce
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>