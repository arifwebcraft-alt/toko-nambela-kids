<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In - Toko Nambela Kids</title>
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

<div class="container my-auto py-5">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="bg-white rounded-3 shadow-sm p-4">
                <h4 class="fw-bold mb-1">Log In</h4>
                <p class="text-muted small mb-4">Masuk untuk mulai belanja atau kelola toko.</p>

                @if(session('status'))
                    <div class="alert alert-success small">{{ session('status') }}</div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="Masukkan email Anda" required autofocus>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Password</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Masukkan password" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember_me">
                            <label class="form-check-label small text-muted" for="remember_me">Ingat saya</label>
                        </div>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="small text-decoration-none text-muted">Lupa password?</a>
                        @endif
                    </div>

                    <button type="submit" class="btn btn-shopee w-100 fw-bold py-2">
                        LOG IN
                    </button>
                </form>
                <!-- Daftar Akun Demo Multi-Role (Klik untuk isi otomatis) -->
<!-- Daftar Akun Demo Multi-Role (Klik untuk isi otomatis) -->
<div class="mt-4 pt-3 border-top">
    <div class="text-center text-muted small fw-semibold mb-2">
        <i class="bi bi-key-fill text-warning me-1"></i> Akun Demo Uji Coba (Klik untuk Isi Otomatis)
    </div>
    <div class="list-group list-group-flush small border rounded-3 overflow-hidden">
        <button type="button" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-2"
                onclick="fillLogin('admin@nambelakids.com', 'password123')">
            <div>
                <span class="badge bg-primary me-1">Admin</span>
                <span class="text-dark fw-medium">admin@nambelakids.com</span>
            </div>
            <span class="text-muted" style="font-size: 0.75rem;">Isi &rarr;</span>
        </button>

        <button type="button" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-2"
                onclick="fillLogin('owner@nambelakids.com', 'password123')">
            <div>
                <span class="badge bg-dark me-1">Owner</span>
                <span class="text-dark fw-medium">owner@nambelakids.com</span>
            </div>
            <span class="text-muted" style="font-size: 0.75rem;">Isi &rarr;</span>
        </button>

        <button type="button" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-2"
                onclick="fillLogin('member@gmail.com', 'password123')">
            <div>
                <span class="badge bg-success me-1">Member 15%</span>
                <span class="text-dark fw-medium">member@gmail.com</span>
            </div>
            <span class="text-muted" style="font-size: 0.75rem;">Isi &rarr;</span>
        </button>

        <button type="button" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-2"
                onclick="fillLogin('customer@gmail.com', 'password123')">
            <div>
                <span class="badge bg-secondary me-1">Customer</span>
                <span class="text-dark fw-medium">customer@gmail.com</span>
            </div>
            <span class="text-muted" style="font-size: 0.75rem;">Isi &rarr;</span>
        </button>

        <button type="button" onclick="fillLogin('putri.rahma@gmail.com', 'password123')"
                class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-2 px-3">
            <div>
                <span class="badge bg-info text-dark me-2">Luar Pulau</span>
                <span class="fw-semibold small">putri.rahma@gmail.com</span>
            </div>
            <small class="text-muted">Isi &rarr;</small>
        </button>
    </div>
</div>

<script>
function fillLogin(email, password) {
    const emailInput = document.querySelector('input[name="email"]');
    const passInput  = document.querySelector('input[name="password"]');
    if (emailInput && passInput) {
        emailInput.value = email;
        passInput.value  = password;
        emailInput.focus();
    }
}
</script>

<script>
function fillLogin(email, password) {
    const emailInput = document.querySelector('input[name="email"]');
    const passInput  = document.querySelector('input[name="password"]');
    if (emailInput && passInput) {
        emailInput.value = email;
        passInput.value  = password;
        emailInput.focus();
    }
}
</script>

                <hr class="my-4">

                <div class="text-center small">
                    <span class="text-muted">Baru di Toko Nambela Kids?</span>
                    <a href="{{ route('register') }}" class="text-shopee fw-bold text-decoration-none ms-1">
                        Daftar Sekarang (Diskon 10%)
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>