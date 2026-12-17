@extends('shop.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0"><i class="bi bi-question-circle-fill text-shopee"></i> Pusat Bantuan Toko Nambela Kids</h4>
    <a href="{{ route('home') }}" class="btn btn-outline-shopee btn-sm fw-semibold">
        <i class="bi bi-arrow-left"></i> Kembali ke Beranda
    </a>
</div>

<div class="row g-4">
    <!-- Kolom Kiri: Tanya Jawab (FAQ) -->
    <div class="col-lg-8">
        <div class="bg-white rounded-3 shadow-sm p-4">
            <h5 class="fw-bold mb-3">Pertanyaan yang Sering Diajukan (FAQ)</h5>

            <div class="accordion" id="faqAccordion">
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                            1. Bagaimana cara mendapatkan Diskon Pelanggan Baru 10% & Member Setia 15%?
                        </button>
                    </h2>
                    <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-muted small">
                            Setiap akun yang baru mendaftar otomatis mendapatkan <strong>Diskon Pelanggan Baru 10%</strong> pada transaksi pertama. Setelah Anda menyelesaikan minimal <strong>2 kali transaksi</strong>, sistem otomatis menaikkan status akun Anda menjadi <strong>Member Setia</strong> dan memberikan <strong>Diskon 15%</strong> di setiap belanja berikutnya.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                            2. Mengapa harga & ongkir tujuan Luar Pulau berbeda dengan Dalam Pulau Sumatera?
                        </button>
                    </h2>
                    <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-muted small">
                            Lokasi toko fisik kami berada di <strong>Kab. Batu Bara, Sumatera Utara</strong>. Pengiriman ke wilayah dalam Pulau Sumatera menggunakan harga katalog normal dengan tarif reguler Rp 15.000. Untuk tujuan <strong>Luar Pulau Sumatera</strong>, sistem otomatis menyesuaikan harga sebesar <strong>+10%</strong> (biaya pengemasan ekstra aman) serta tarif kargo antar-pulau Rp 45.000 (Reguler) atau Rp 65.000 (Express).
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                            3. Bagaimana cara melacak pesanan dan memberikan ulasan bintang?
                        </button>
                    </h2>
                    <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-muted small">
                            Buka menu <strong>Pesanan Saya</strong> di bagian atas halaman. Anda dapat memantau status pesanan mulai dari <em>Menunggu Konfirmasi</em>, <em>Sedang Dikemas</em>, hingga <em>Sedang Dikirim</em>. Setelah paket tiba, klik tombol <strong>Pesanan Diterima</strong> untuk menyelesaikan pesanan dan membuka tombol <strong>Beri Nilai & Ulasan</strong>.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                            4. Panduan Memilih Ukuran Pakaian Anak (S, M, L, XL)
                        </button>
                    </h2>
                    <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-muted small">
                            <ul class="mb-0">
                                <li><strong>Ukuran S:</strong> Estimasi usia 1 – 2 Tahun</li>
                                <li><strong>Ukuran M:</strong> Estimasi usia 3 – 4 Tahun</li>
                                <li><strong>Ukuran L:</strong> Estimasi usia 5 – 6 Tahun</li>
                                <li><strong>Ukuran XL:</strong> Estimasi usia 7 – 9 Tahun</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Hubungi Layanan Pelanggan -->
    <div class="col-lg-4">
        <div class="bg-white rounded-3 shadow-sm p-4 text-center">
            <i class="bi bi-headset text-shopee" style="font-size: 3rem;"></i>
            <h5 class="fw-bold mt-2">Butuh Bantuan Langsung?</h5>
            <p class="text-muted small">Tim Admin Toko Nambela Kids siap membantu cek ketersediaan stok ukuran atau konfirmasi pembayaran Anda setiap hari pukul 08.00 – 21.00 WIB.</p>
            <a href="https://wa.me/6283129305440?text=Halo%20Admin%20Nambela Kids%20Kids,%20saya%20butuh%20bantuan%20terkait%20pesanan." target="_blank" class="btn btn-success w-100 fw-semibold mb-2">
                <i class="bi bi-whatsapp"></i> Chat WhatsApp Admin
            </a>
            <div class="small text-muted mt-2">
                <i class="bi bi-geo-alt-fill text-shopee"></i> Jl. Datuk Lima Puluh, Empat Negeri, Kec. Lima Puluh, Kab. Batu Bara
            </div>
        </div>
    </div>
</div>
@endsection