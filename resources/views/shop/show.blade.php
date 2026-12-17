@extends('shop.layout')

@section('content')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small">
        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-shopee text-decoration-none">Beranda</a></li>
        <li class="breadcrumb-item"><a href="{{ route('home', ['category' => $product->category->slug]) }}" class="text-shopee text-decoration-none">{{ $product->category->name }}</a></li>
        <li class="breadcrumb-item active">{{ $product->name }}</li>
    </ol>
</nav>

<div class="bg-white rounded-3 shadow-sm p-4 mb-4">
    <div class="row g-4">
        <!-- Kolom Kiri: Slider Galeri Foto Produk -->
        <div class="col-md-5">
            @php
                $gallery = array_filter([$product->image, $product->image_2, $product->image_3]);
            @endphp

            @if(count($gallery) > 0)
                <div id="productGallery" class="carousel slide border rounded-3 overflow-hidden" data-bs-ride="false">
                    <div class="carousel-inner">
                        @foreach($gallery as $idx => $img)
                        <div class="carousel-item {{ $idx === 0 ? 'active' : '' }}">
                            <img src="{{ asset('storage/' . $img) }}" class="d-block w-100 object-fit-cover" style="height: 380px;">
                        </div>
                        @endforeach
                    </div>
                    @if(count($gallery) > 1)
                    <button class="carousel-control-prev" type="button" data-bs-target="#productGallery" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon bg-dark rounded-circle p-2"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#productGallery" data-bs-slide="next">
                        <span class="carousel-control-next-icon bg-dark rounded-circle p-2"></span>
                    </button>
                    @endif
                </div>
                <!-- Thumbnail Kecil di Bawah -->
                @if(count($gallery) > 1)
                <div class="d-flex gap-2 mt-2">
                    @foreach($gallery as $idx => $img)
                        <img src="{{ asset('storage/' . $img) }}" width="65" height="65"
                             class="rounded border object-fit-cover" style="cursor: pointer;"
                             data-bs-target="#productGallery" data-bs-slide-to="{{ $idx }}">
                    @endforeach
                </div>
                @endif
            @else
                <div class="bg-light rounded-3 d-flex align-items-center justify-content-center text-muted" style="height: 380px;">No Image</div>
            @endif
        </div>

        <!-- Kolom Kanan: Info Produk & Pilih Ukuran -->
        <div class="col-md-7">
            <span class="badge bg-danger mb-2">Toko Nambela Kids Original</span>
            <h3 class="fw-bold mb-2">{{ $product->name }}</h3>

            <div class="d-flex align-items-center gap-3 text-muted small mb-3">
                <span class="text-warning fw-bold fs-6">
                    <i class="bi bi-star-fill"></i> {{ $product->reviews_avg_rating ? number_format($product->reviews_avg_rating, 1) : '5.0' }}
                </span>
                <span>|</span>
                <span><strong>{{ $product->reviews_count }}</strong> Penilaian</span>
                <span>|</span>
                <span><strong>{{ $product->order_items_sum_quantity ?? 0 }}</strong> Terjual</span>
            </div>

            <div class="p-3 rounded-2 mb-3" style="background-color: #fafafa;">
                <h2 class="text-shopee fw-bold mb-0">Rp {{ number_format($product->price, 0, ',', '.') }}</h2>
                <small class="text-muted">Dapatkan potongan diskon otomatis 10% (Pelanggan Baru) atau 15% (Member) saat Checkout!</small>
            </div>

            <p class="text-muted mb-3">{{ $product->description ?? 'Pakaian anak berkualitas dari Toko Nambela Kids, bahan lembut, adem, dan nyaman dipakai anak.' }}</p>

            @auth
                @if(in_array(Auth::user()->role, ['customer', 'member']))
                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="border-top pt-3">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold d-block">Pilih Ukuran:</label>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach(explode(',', $product->sizes) as $i => $size)
                                @php $sz = trim($size); @endphp
                                <input type="radio" class="btn-check" name="size" id="size_{{ $sz }}" value="{{ $sz }}" {{ $i === 0 ? 'checked' : '' }} required>
                                <label class="btn btn-outline-shopee px-3 fw-semibold" for="size_{{ $sz }}">{{ $sz }}</label>
                            @endforeach
                        </div>
                    </div>

                    <div class="mb-4" style="max-width: 180px;">
                        <label class="form-label fw-semibold">Jumlah (Stok: {{ $product->stock }})</label>
                        <input type="number" name="quantity" class="form-control" value="1" min="1" max="{{ $product->stock }}" required>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-shopee btn-lg px-4 fw-semibold">
                            <i class="bi bi-cart-plus"></i> Masukkan Keranjang & Beli
                        </button>
                    </div>
                </form>
                @else
                    <div class="alert alert-warning">Anda login sebagai Admin/Owner. Gunakan akun Customer untuk menguji pembelian.</div>
                @endif
            @else
                <div class="alert alert-light border">
                    Silakan <a href="{{ route('login') }}" class="text-shopee fw-bold">Log In</a> atau <a href="{{ route('register') }}" class="text-shopee fw-bold">Daftar</a> untuk memesan produk ini.
                </div>
            @endauth
        </div>
    </div>
</div>

<!-- Section Penilaian / Ulasan Pembeli -->
<div class="bg-white rounded-3 shadow-sm p-4">
    <h5 class="fw-bold mb-3">Penilaian Produk ({{ $product->reviews_count }})</h5>
    @forelse($product->reviews as $rev)
        <div class="border-bottom pb-3 mb-3">
            <div class="d-flex justify-content-between">
                <strong class="small">{{ $rev->user->name }}</strong>
                <small class="text-muted">{{ $rev->created_at->format('d M Y') }}</small>
            </div>
            <div class="text-warning small my-1">
                @for($s = 1; $s <= 5; $s++)
                    <i class="bi {{ $s <= $rev->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                @endfor
            </div>
            <p class="mb-0 small text-dark">{{ $rev->comment }}</p>
        </div>
    @empty
        <p class="text-muted small mb-0">Belum ada ulasan tertulis untuk produk ini.</p>
    @endforelse
</div>
@endsection