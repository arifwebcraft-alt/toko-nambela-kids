@extends('shop.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0"><i class="bi bi-gear-fill text-shopee"></i> Pengaturan Akun Saya</h4>
    <a href="{{ route('home') }}" class="btn btn-outline-shopee btn-sm fw-semibold">
        <i class="bi bi-arrow-left"></i> Kembali ke Beranda
    </a>
</div>

<div class="row g-4">
    <!-- Kolom Kiri: Kartu Status Member & Biodata -->
    <div class="col-lg-7">
        <div class="bg-white rounded-3 shadow-sm p-4">
            <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
                <div>
                    <h5 class="fw-bold mb-0">Profil & Alamat Pengiriman Utama</h5>
                    <small class="text-muted">Alamat ini otomatis muncul saat Anda melakukan checkout.</small>
                </div>
                @if($user->is_member || $user->role === 'member')
                    <span class="badge bg-warning text-dark px-3 py-2"><i class="bi bi-gem"></i> Member Setia (Diskon 15%)</span>
                @else
                    <span class="badge bg-light text-danger border px-3 py-2"><i class="bi bi-person-check"></i> Pelanggan Reguler</span>
                @endif
            </div>

            <form action="{{ route('account.profile.update') }}" method="POST">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Alamat Email (Login)</label>
                    <input type="email" value="{{ $user->email }}" class="form-control bg-light" disabled>
                    <small class="text-muted">Email akun tidak dapat diubah.</small>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nomor HP / WhatsApp Aktif</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control" placeholder="Contoh: 081260000002" required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Alamat Lengkap Pengiriman</label>
                    <textarea name="address" rows="3" class="form-control" required>{{ old('address', $user->address) }}</textarea>
                </div>

                <button type="submit" class="btn btn-shopee fw-semibold px-4">
                    <i class="bi bi-save"></i> Simpan Perubahan Profil
                </button>
            </form>
        </div>
    </div>

    <!-- Kolom Kanan: Ubah Password -->
    <div class="col-lg-5">
        <div class="bg-white rounded-3 shadow-sm p-4">
            <h5 class="fw-bold border-bottom pb-3 mb-3"><i class="bi bi-shield-lock text-shopee"></i> Keamanan & Password</h5>

            <form action="{{ route('account.password.update') }}" method="POST">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label class="form-label fw-semibold">Password Saat Ini</label>
                    <input type="password" name="current_password" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Password Baru (Minimal 8 Karakter)</label>
                    <input type="password" name="password" class="form-control" minlength="8" required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" class="form-control" minlength="8" required>
                </div>

                <button type="submit" class="btn btn-dark w-100 fw-semibold">
                    Perbarui Password
                </button>
            </form>
        </div>
    </div>
</div>
@endsection