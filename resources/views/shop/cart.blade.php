@extends('shop.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0"><i class="bi bi-cart3 text-shopee"></i> Keranjang Belanja & Checkout</h4>
    <a href="{{ route('home') }}" class="btn btn-outline-shopee btn-sm fw-semibold">
        <i class="bi bi-arrow-left"></i> Lanjut Belanja
    </a>
</div>

@if($carts->isEmpty())
    <div class="bg-white rounded-3 shadow-sm p-5 text-center">
        <i class="bi bi-cart-x fs-1 text-muted"></i>
        <h5 class="text-muted mt-3">Keranjang belanja Anda masih kosong</h5>
        <a href="{{ route('home') }}" class="btn btn-shopee mt-2">Belanja Sekarang</a>
    </div>
@else
<div class="row g-4">
    <!-- Daftar Barang di Keranjang -->
    <div class="col-lg-7">
        <div class="bg-white rounded-3 shadow-sm p-3">
            @foreach($carts as $item)
            <div class="d-flex align-items-center gap-3 border-bottom py-3">
                <img src="{{ $item->product->image ? asset('storage/' . $item->product->image) : asset('images/image1.jpeg') }}"
                     class="rounded object-fit-cover border" width="75" height="75">
                <div class="flex-grow-1">
                    <h6 class="fw-bold mb-1">{{ $item->product->name }}</h6>
                    <span class="badge bg-light text-dark border">Ukuran: {{ $item->size }}</span>
                    <div class="text-shopee fw-bold mt-1">Rp {{ number_format($item->product->price, 0, ',', '.') }}</div>
                </div>
                <form action="{{ route('cart.update', $item->id) }}" method="POST" class="d-flex align-items-center gap-1">
                    @csrf @method('PATCH')
                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}"
                           class="form-control form-control-sm text-center" style="width: 60px;" onchange="this.form.submit()">
                </form>
                <form action="{{ route('cart.destroy', $item->id) }}" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                </form>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Form Checkout & Rincian Pengiriman Otomatis -->
    <div class="col-lg-5">
        <form id="checkoutForm" action="{{ route('checkout.process') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-3 shadow-sm p-4">
            @csrf
            <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                <h5 class="fw-bold mb-0">Pengiriman & Pembayaran</h5>
                <span id="zoneBadge" class="badge bg-success">Zona: Dalam Pulau Sumatera</span>
            </div>

            <!-- 1. Provinsi -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Provinsi Tujuan Pengiriman</label>
                <select name="province" id="provinceSelect" class="form-select" required onchange="updateKabupaten()">
                    <optgroup label="Dalam Pulau Sumatera (Harga Normal)">
                        <option value="Sumatera Utara" data-luar="0" selected>Sumatera Utara (Lokasi Toko)</option>
                        <option value="Aceh" data-luar="0">Aceh</option>
                        <option value="Sumatera Barat" data-luar="0">Sumatera Barat</option>
                        <option value="Riau" data-luar="0">Riau</option>
                        <option value="Kepulauan Riau" data-luar="0">Kepulauan Riau</option>
                        <option value="Jambi" data-luar="0">Jambi</option>
                        <option value="Sumatera Selatan" data-luar="0">Sumatera Selatan</option>
                        <option value="Lampung" data-luar="0">Lampung</option>
                    </optgroup>
                    <optgroup label="Luar Pulau Sumatera (+10% Penyesuaian Harga & Tarif Kargo)">
                        <option value="DKI Jakarta" data-luar="1">DKI Jakarta</option>
                        <option value="Jawa Barat" data-luar="1">Jawa Barat</option>
                        <option value="Jawa Tengah" data-luar="1">Jawa Tengah</option>
                        <option value="Jawa Timur" data-luar="1">Jawa Timur</option>
                        <option value="Bali" data-luar="1">Bali</option>
                        <option value="Kalimantan Timur" data-luar="1">Kalimantan Timur</option>
                        <option value="Sulawesi Selatan" data-luar="1">Sulawesi Selatan</option>
                        <option value="Papua" data-luar="1">Papua</option>
                    </optgroup>
                </select>
                <small id="zoneInfoText" class="text-muted">Pengiriman dalam Pulau Sumatera menggunakan harga katalog normal.</small>
            </div>

            <!-- 2. Kabupaten / Kota Otomatis -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Kabupaten / Kota</label>
                <select name="city" id="citySelect" class="form-select" required onchange="updateKecamatan()">
                </select>
            </div>

            <!-- 3. Kecamatan Otomatis -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Kecamatan Tujuan <span class="badge bg-info text-dark">Otomatis</span></label>
                <select name="district" id="districtSelect" class="form-select" required onchange="hitungTotal()">
                </select>
            </div>

            <!-- 4. Layanan Ekspedisi / Kurir (4 Pilihan) -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Layanan Ekspedisi / Kurir</label>
                <select name="courier" id="courierSelect" class="form-select" required onchange="hitungTotal()">
                    <option value="lokal">Kurir Lokal Toko / Instan (Khusus Area Batu Bara - Hari Ini)</option>
                    <option value="reguler" selected>J&amp;T / JNE Reguler (Estimasi 2-4 Hari)</option>
                    <option value="express">SiCepat / JNE YES Express (Estimasi 1-2 Hari)</option>
                    <option value="kargo">JNE Trucking / Kargo Hemat (Estimasi 4-7 Hari)</option>
                </select>
            </div>

            <!-- 5. Detail Alamat Jalan / Dusun -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Detail Alamat (Jalan / Gang / No. Rumah)</label>
                <textarea id="detailAddressInput" class="form-control" rows="2" placeholder="Contoh: Jl. Merdeka No. 12, Kel. Bogak" required>{{ Auth::user()->address }}</textarea>
                <input type="hidden" name="shipping_address" id="fullShippingAddress">
            </div>

            <!-- 6. Metode Pembayaran -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Metode Pembayaran</label>
                <select name="payment_method" class="form-select" required>
                    <option value="transfer">Transfer Bank BRI (0123-01-009876-53-1 a.n Toko Nambela Kids)</option>
                    <option value="ewallet">E-Wallet (DANA / OVO: 0812-6000-0001 a.n Nambela Kids)</option>
                    <option value="cod">COD (Bayar di Tempat)</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Upload Bukti Pembayaran (Opsional jika COD)</label>
                <input type="file" name="payment_proof" class="form-control" accept="image/*">
            </div>

            <!-- Ringkasan Harga Dinamis -->
            <div class="bg-light rounded-2 p-3 mb-3 small">
                <div class="d-flex justify-content-between mb-1">
                    <span>Subtotal Produk Awal:</span>
                    <span class="fw-semibold">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="d-flex justify-content-between mb-1 text-warning-emphasis" id="adjustmentRow" style="display: none !important;">
                    <span>Penyesuaian Harga Luar Pulau (+10%):</span>
                    <span class="fw-semibold" id="adjustmentText">+ Rp 0</span>
                </div>
                <div class="d-flex justify-content-between mb-1 text-success">
                    <span>{{ $discountLabel }}:</span>
                    <span class="fw-semibold" id="discountText">- Rp {{ number_format($discountAmount, 0, ',', '.') }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Ongkos Kirim (<span id="courierLabel">Reguler</span>):</span>
                    <span class="fw-semibold" id="ongkirText">Rp 15.000</span>
                </div>
                <div class="d-flex justify-content-between border-top pt-2 fs-6 fw-bold text-shopee">
                    <span>Total Pembayaran:</span>
                    <span id="grandTotalText">Rp {{ number_format(($subtotal - $discountAmount) + 15000, 0, ',', '.') }}</span>
                </div>
            </div>

            <button type="submit" class="btn btn-shopee w-100 btn-lg fw-bold">
                Buat Pesanan Sekarang
            </button>
        </form>
    </div>
</div>

<script>
    const baseSubtotal = {{ $subtotal }};
    const discountPercent = {{ $discountPercent }};

    // Data Wilayah Otomatis: Provinsi -> Kabupaten/Kota -> Kecamatan
    const wilayahIndonesia = {
        "Sumatera Utara": {
            "Kabupaten Batu Bara": ["Tanjung Tiram", "Talawi", "Lima Puluh", "Lima Puluh Pesisir", "Datuk Lima Puluh", "Datuk Tanah Datar", "Air Putih", "Sei Suka", "Medang Deras", "Sei Balai", "Laut Tador", "Nibung Hangus"],
            "Kabupaten Asahan": ["Kota Kisaran Timur", "Kota Kisaran Barat", "Air Joman", "Tanjung Balai", "Simpang Empat", "Meranti", "Rawang Panca Arga", "Sei Kepayang", "Pulau Rakyat"],
            "Kota Medan": ["Medan Kota", "Medan Amplas", "Medan Denai", "Medan Area", "Medan Sunggal", "Medan Johor", "Medan Tembung"],
            "Kota Tanjungbalai": ["Tanjungbalai Selatan", "Tanjungbalai Utara", "Datuk Bandar", "Datuk Bandar Timur", "Sei Tualang Raso", "Teluk Nibung"],
            "Kabupaten Deli Serdang": ["Lubuk Pakam", "Tanjung Morawa", "Percut Sei Tuan", "Batang Kuis", "Sunggal"],
            "Kota Pematangsiantar": ["Siantar Barat", "Siantar Timur", "Siantar Utara", "Siantar Selatan", "Siantar Marihat"]
        },
        "Aceh": {
            "Kota Banda Aceh": ["Baiturrahman", "Kuta Alam", "Syiah Kuala", "Ulee Kareng"],
            "Kota Langsa": ["Langsa Kota", "Langsa Barat", "Langsa Timur", "Langsa Lama"],
            "Kabupaten Aceh Tamiang": ["Kuala Simpang", "Karang Baru", "Manyak Payed"]
        },
        "Sumatera Barat": {
            "Kota Padang": ["Padang Barat", "Padang Timur", "Padang Utara", "Koto Tangah"],
            "Kota Bukittinggi": ["Guguk Panjang", "Mandiangin Koto Selayan", "Aur Birugo Tigo Baleh"]
        },
        "Riau": {
            "Kota Pekanbaru": ["Sukajadi", "Tampan", "Marpoyan Damai", "Bukit Raya", "Tenayan Raya"],
            "Kota Dumai": ["Dumai Kota", "Dumai Barat", "Dumai Timur"]
        },
        "Kepulauan Riau": {
            "Kota Batam": ["Batam Kota", "Lubuk Baja", "Batu Ampar", "Sekupang", "Nongsa"],
            "Kota Tanjungpinang": ["Tanjungpinang Kota", "Tanjungpinang Barat", "Bukit Bestari"]
        },
        "Jambi": {
            "Kota Jambi": ["Telanaipura", "Jambi Selatan", "Kota Baru", "Pasar Jambi"]
        },
        "Sumatera Selatan": {
            "Kota Palembang": ["Ilir Barat I", "Ilir Timur I", "Seberang Ulu I", "Sukarami"]
        },
        "Lampung": {
            "Kota Bandar Lampung": ["Tanjung Karang Pusat", "Kedaton", "Sukarame", "Teluk Betung Selatan"]
        },
        "DKI Jakarta": {
            "Jakarta Pusat": ["Gambir", "Tanah Abang", "Menteng", "Senen", "Cempaka Putih"],
            "Jakarta Selatan": ["Kebayoran Baru", "Tebet", "Setiabudi", "Cilandak", "Pasar Minggu"],
            "Jakarta Timur": ["Matraman", "Jatinegara", "Cakung", "Duren Sawit"],
            "Jakarta Barat": ["Cengkareng", "Grogol Petamburan", "Kebon Jeruk", "Kembangan"]
        },
        "Jawa Barat": {
            "Kota Bandung": ["Coblong", "Sukajadi", "Cicendo", "Antapani", "Buahbatu"],
            "Kota Bekasi": ["Bekasi Barat", "Bekasi Timur", "Bekasi Selatan", "Pondok Gede"],
            "Kota Depok": ["Beji", "Pancoran Mas", "Sukmajaya", "Cimanggis"]
        },
        "Jawa Tengah": {
            "Kota Semarang": ["Semarang Tengah", "Semarang Selatan", "Banyumanik", "Tembalang"],
            "Kota Surakarta": ["Laweyan", "Serengan", "Pasar Kliwon", "Banjarsari"]
        },
        "Jawa Timur": {
            "Kota Surabaya": ["Gubeng", "Wonokromo", "Tegalsari", "Rungkut", "Sukolilo"],
            "Kota Malang": ["Klojen", "Blimbing", "Lowokwaru", "Sukun"]
        },
        "Bali": {
            "Kota Denpasar": ["Denpasar Barat", "Denpasar Timur", "Denpasar Selatan", "Denpasar Utara"],
            "Kabupaten Badung": ["Kuta", "Kuta Selatan", "Kuta Utara", "Mengwi"]
        },
        "Kalimantan Timur": {
            "Kota Balikpapan": ["Balikpapan Kota", "Balikpapan Selatan", "Balikpapan Tengah"],
            "Kota Samarinda": ["Samarinda Kota", "Samarinda Ulu", "Samarinda Ilir"]
        },
        "Sulawesi Selatan": {
            "Kota Makassar": ["Panakkukang", "Rappocini", "Tamalate", "Ujung Pandang"]
        },
        "Papua": {
            "Kota Jayapura": ["Jayapura Selatan", "Jayapura Utara", "Abepura"]
        }
    };

    function updateKabupaten() {
        const prov = document.getElementById('provinceSelect').value;
        const citySelect = document.getElementById('citySelect');
        citySelect.innerHTML = '';

        const kotaList = Object.keys(wilayahIndonesia[prov] || {});
        kotaList.forEach(kota => {
            const opt = document.createElement('option');
            opt.value = kota;
            opt.textContent = kota;
            citySelect.appendChild(opt);
        });

        updateKecamatan();
    }

    function updateKecamatan() {
        const prov = document.getElementById('provinceSelect').value;
        const kota = document.getElementById('citySelect').value;
        const districtSelect = document.getElementById('districtSelect');
        districtSelect.innerHTML = '';

        const kecList = (wilayahIndonesia[prov] && wilayahIndonesia[prov][kota]) ? wilayahIndonesia[prov][kota] : [];
        kecList.forEach(kec => {
            const opt = document.createElement('option');
            opt.value = kec;
            opt.textContent = 'Kec. ' + kec;
            districtSelect.appendChild(opt);
        });

        hitungTotal();
    }

    function hitungTotal() {
        const provSelect = document.getElementById('provinceSelect');
        const isLuarPulau = provSelect.options[provSelect.selectedIndex].getAttribute('data-luar') === '1';
        const kota = document.getElementById('citySelect').value;
        const courierSelect = document.getElementById('courierSelect');

        // Kurir lokal hanya tersedia jika tujuan Kabupaten Batu Bara
        const lokalOpt = courierSelect.querySelector('option[value="lokal"]');
        if (kota === 'Kabupaten Batu Bara') {
            lokalOpt.disabled = false;
        } else {
            lokalOpt.disabled = true;
            if (courierSelect.value === 'lokal') {
                courierSelect.value = 'reguler';
            }
        }

        const courier = courierSelect.value;

        // 1. Penyesuaian harga +10% jika Luar Pulau
        const adjustment = isLuarPulau ? Math.round(baseSubtotal * 0.10) : 0;
        const adjustedSubtotal = baseSubtotal + adjustment;

        // 2. Hitung diskon
        const discount = Math.round(adjustedSubtotal * (discountPercent / 100));

        // 3. Hitung ongkir untuk 4 layanan ekspedisi
        let ongkir = 15000;
        let courierName = 'Reguler';

        if (isLuarPulau) {
            if (courier === 'express') {
                ongkir = 65000;
                courierName = 'Express/YES';
            } else if (courier === 'kargo') {
                ongkir = 32000;
                courierName = 'Kargo Hemat';
            } else {
                ongkir = 45000;
                courierName = 'Reguler';
            }
        } else {
            if (courier === 'lokal') {
                ongkir = 8000;
                courierName = 'Kurir Lokal Toko';
            } else if (courier === 'express') {
                ongkir = 28000;
                courierName = 'Express/YES';
            } else if (courier === 'kargo') {
                ongkir = 12000;
                courierName = 'Kargo Hemat';
            } else {
                ongkir = 15000;
                courierName = 'Reguler';
            }
        }

        const grandTotal = (adjustedSubtotal - discount) + ongkir;

        // Update UI Badge & Keterangan
        const zoneBadge = document.getElementById('zoneBadge');
        const zoneInfo = document.getElementById('zoneInfoText');
        const adjRow = document.getElementById('adjustmentRow');

        if (isLuarPulau) {
            zoneBadge.className = 'badge bg-danger';
            zoneBadge.innerText = 'Zona: Luar Pulau (+10% Harga)';
            zoneInfo.innerText = 'Pengiriman luar Pulau Sumatera dikenakan penyesuaian harga +10% & tarif kargo antar-pulau.';
            adjRow.style.setProperty('display', 'flex', 'important');
            document.getElementById('adjustmentText').innerText = '+ Rp ' + adjustment.toLocaleString('id-ID');
        } else {
            zoneBadge.className = 'badge bg-success';
            zoneBadge.innerText = 'Zona: Dalam Pulau Sumatera';
            zoneInfo.innerText = 'Pengiriman dalam Pulau Sumatera menggunakan harga katalog normal.';
            adjRow.style.setProperty('display', 'none', 'important');
        }

        document.getElementById('courierLabel').innerText = courierName;
        document.getElementById('discountText').innerText = '- Rp ' + discount.toLocaleString('id-ID');
        document.getElementById('ongkirText').innerText = 'Rp ' + ongkir.toLocaleString('id-ID');
        document.getElementById('grandTotalText').innerText = 'Rp ' + grandTotal.toLocaleString('id-ID');
    }

    // Gabungkan Detail Alamat + Kecamatan + Kab/Kota + Provinsi saat form disubmit
    document.getElementById('checkoutForm').addEventListener('submit', function () {
        const detail = document.getElementById('detailAddressInput').value.trim();
        const kec = document.getElementById('districtSelect').value;
        const kota = document.getElementById('citySelect').value;
        const prov = document.getElementById('provinceSelect').value;
        document.getElementById('fullShippingAddress').value = `${detail}, Kec. ${kec}, ${kota}, Prov. ${prov}`;
    });

    // Inisialisasi awal saat halaman dibuka
    document.addEventListener('DOMContentLoaded', function () {
        updateKabupaten();
    });
</script>
@endif
@endsection