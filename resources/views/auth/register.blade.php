<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Baru - Toko Nambela Kids</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background-color: #f5f5f5; font-family: 'Segoe UI', sans-serif; }
        .auth-header { background: #2563eb(180deg, #2563eb 0%, #ff6533 100%); color: #fff; }
        .btn-shopee { background-color: #2563eb; color: #fff; border: none; }
        .btn-shopee:hover { background-color: #d73211; color: #fff; }
        .text-shopee { color: #2563eb !important; }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="auth-header py-3 shadow-sm">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="{{ route('home') }}" class="text-white text-decoration-none d-inline-flex align-items-center gap-2">
            <i class="bi bi-bag-heart-fill fs-3"></i>
            <span class="fw-bold fs-4">Toko Nambela Kids <span class="fw-light fs-6 opacity-75">Collection 3</span></span>
        </a>
        <a href="{{ route('home') }}" class="text-white text-decoration-none small">
            <i class="bi bi-arrow-left"></i> Kembali ke Toko
        </a>
    </div>
</nav>

<div class="container my-auto py-4">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="bg-white rounded-3 shadow-sm p-4">
                <div class="alert alert-warning border-warning small py-2 mb-3">
                    <i class="bi bi-gift-fill text-danger"></i> <strong>Promo Pelanggan Baru:</strong> Daftar sekarang otomatis dapat <strong>Diskon 10%</strong> pada pesanan pertama!
                </div>

                <h4 class="fw-bold mb-1">Daftar Akun Baru</h4>
                <p class="text-muted small mb-3">Lengkapi data di bawah ini untuk mulai berbelanja.</p>

                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Contoh: Rina Sari" required autofocus>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="email@contoh.com" required>
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">No. HP / WhatsApp</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" placeholder="0812xxxxxxxx" required>
                            @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Alamat Lengkap Pengiriman</label>
                        <textarea name="address" rows="2" class="form-control @error('address') is-invalid @enderror" placeholder="Jalan, Desa/Kelurahan, Kecamatan, Kabupaten/Kota" required>{{ old('address') }}</textarea>
                        @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row g-2 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Password</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Minimal 8 karakter" required>
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-shopee w-100 fw-bold py-2">
                        DAFTAR SEKARANG
                    </button>
                </form>

                <hr class="my-3">

                <div class="text-center small">
                    <span class="text-muted">Sudah punya akun?</span>
                    <a href="{{ route('login') }}" class="text-shopee fw-bold text-decoration-none ms-1">
                        Log In di sini
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>