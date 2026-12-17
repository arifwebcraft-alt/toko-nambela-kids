@extends('shop.layout')

@section('content')
<!-- Section 1: Banner Carousel Utama + 2 Banner Promo (Tata Letak ala Shopee) -->
<div class="row g-2 mb-4">
    <div class="col-md-8">
        <div id="tokoCarousel" class="carousel slide rounded-3 overflow-hidden shadow-sm" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#tokoCarousel" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#tokoCarousel" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#tokoCarousel" data-bs-slide-to="2"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active position-relative">
                    <img src="{{ asset('images/image2.jpeg') }}" class="d-block w-100 object-fit-cover" style="height: 270px; filter: brightness(0.68);">
                    <div class="carousel-caption text-start pb-4">
                        <span class="badge bg-warning text-dark mb-1">TOKO RESMI BATU BARA</span>
                        <h3 class="fw-bold mb-1">Toko Nambela Kids</h3>
                        <p class="mb-0 small">Koleksi pakaian anak cowok & cewek terlengkap dengan harga hemat mulai Rp 35.000!</p>
                    </div>
                </div>
                <div class="carousel-item position-relative">
                    <img src="{{ asset('images/image3.jpeg') }}" class="d-block w-100 object-fit-cover" style="height: 270px; filter: brightness(0.68);">
                    <div class="carousel-caption text-start pb-4">
                        <span class="badge bg-danger mb-1">KOLEKSI TERBARU</span>
                        <h3 class="fw-bold mb-1">Busana Muslim, Dress & Setelan Anak</h3>
                        <p class="mb-0 small">Bahan adem, nyaman dipakai seharian untuk buah hati Anda.</p>
                    </div>
                </div>
                <div class="carousel-item position-relative">
                    <img src="{{ asset('images/image4.jpeg') }}" class="d-block w-100 object-fit-cover" style="height: 270px; filter: brightness(0.68);">
                    <div class="carousel-caption text-start pb-4">
                        <span class="badge bg-info text-dark mb-1">PENGIRIMAN NASIONAL</span>
                        <h3 class="fw-bold mb-1">Melayani Dalam & Luar Pulau</h3>
                        <p class="mb-0 small">Pesan online dari rumah, pesanan langsung dikemas & dikirim ke alamat Anda.</p>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#tokoCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#tokoCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
    </div>
    <div class="col-md-4 d-flex flex-column gap-2">
        <div class="p-3 rounded-3 text-white shadow-sm flex-fill d-flex flex-column justify-content-center" style="background: linear-gradient(180deg, #2563eb, #1d4ed8);">
            <span class="badge bg-white text-danger align-self-start mb-1">VOUCHER PELANGGAN BARU</span>
            <h5 class="fw-bold mb-1">DISKON 10%</h5>
            <small>Otomatis aktif saat checkout pertama Anda!</small>
        </div>
        <div class="p-3 rounded-3 text-dark shadow-sm flex-fill d-flex flex-column justify-content-center" style="background: #2563eb(135deg, #f6d365 0%, #fda085 100%);">
            <span class="badge bg-dark text-warning align-self-start mb-1">KHUSUS MEMBER SETIA</span>
            <h5 class="fw-bold mb-1">DISKON LEBIH BESAR 15%</h5>
            <small>Nikmati potongan harga spesial di setiap transaksi member.</small>
        </div>
    </div>
</div>

<!-- Section 2: Kotak Kategori ala Shopee -->
<div class="bg-white rounded-3 shadow-sm p-3 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <span class="text-muted fw-bold small text-uppercase">KATEGORI PILIHAN</span>
        @if(request('category'))
            <a href="{{ route('home') }}" class="text-shopee small text-decoration-none fw-semibold">Tampilkan Semua Kategori &raquo;</a>
        @endif
    </div>
    <div class="row row-cols-2 row-cols-sm-5 g-2">
        @foreach($categories as $cat)
        <div class="col">
            <a href="{{ route('home', ['category' => $cat->slug]) }}" class="text-decoration-none text-dark">
                <div class="category-box rounded-2 p-2 text-center h-100 {{ request('category') == $cat->slug ? 'active' : '' }}">
                    @php $thumb = $cat->products->first()?->image; @endphp
                    @if($thumb)
                        <img src="{{ asset('storage/' . $thumb) }}" class="rounded-circle object-fit-cover mb-2 border" width="54" height="54">
                    @else
                        <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center mb-2 border text-shopee" style="width: 54px; height: 54px;">
                            <i class="bi bi-bag-heart fs-4"></i>
                        </div>
                    @endif
                    <div class="small fw-semibold lh-sm" style="font-size: 0.78rem;">{{ $cat->name }}</div>
                </div>
            </a>
        </div>
        @endforeach
    </div>
</div>

<!-- Section 3: Rekomendasi / Katalog Produk -->
<div class="bg-white p-3 rounded-3 shadow-sm mb-3 border-bottom border-danger border-3">
    <h6 class="fw-bold text-shopee mb-0 text-uppercase text-center">REKOMENDASI PRODUK UNTUK BUAH HATI</h6>
</div>

<div class="row g-3">
    @forelse($products as $product)
    <div class="col-6 col-md-3">
        <div class="card h-100 rounded-2 shadow-sm product-card">
            <a href="{{ route('product.show', $product->slug) }}" class="text-decoration-none">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top object-fit-cover" style="height: 200px;" alt="{{ $product->name }}">
                @else
                    <div class="bg-light d-flex align-items-center justify-content-center text-muted" style="height: 200px;">
                        <i class="bi bi-image fs-1"></i>
                    </div>
                @endif
            </a>
            <div class="card-body p-2 d-flex flex-column">
                <span class="badge bg-light text-secondary border align-self-start mb-1" style="font-size: 0.7rem;">{{ $product->category->name }}</span>
                <a href="{{ route('product.show', $product->slug) }}" class="text-decoration-none text-dark">
                    <h6 class="card-title fw-semibold mb-1 text-truncate" title="{{ $product->name }}">{{ $product->name }}</h6>
                </a>
                
                <div class="text-shopee fw-bold fs-5 mb-1">Rp {{ number_format($product->price, 0, ',', '.') }}</div>

                <!-- Rating Bintang & Terjual ala Shopee -->
                <div class="d-flex justify-content-between align-items-center text-muted mb-2" style="font-size: 0.75rem;">
                    <span>
                        <i class="bi bi-star-fill text-warning"></i>
                        {{ $product->reviews_avg_rating ? number_format($product->reviews_avg_rating, 1) : '5.0' }}
                        ({{ $product->reviews_count }})
                    </span>
                    <span>Stok: <strong class="text-dark">{{ $product->stock }}</strong></span>
                </div>

                <!-- Tombol Beli Langsung -->
                <a href="{{ route('product.show', $product->slug) }}" class="btn btn-shopee btn-sm mt-auto w-100 fw-semibold">
                    <i class="bi bi-cart-plus"></i> Beli Sekarang
                </a>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="bg-white rounded-3 p-5 text-center shadow-sm">
            <i class="bi bi-box-seam fs-1 text-muted"></i>
            <h6 class="text-muted mt-2">Belum ada produk pada kategori ini.</h6>
        </div>
    </div>
    @endforelse
</div>
@endsection