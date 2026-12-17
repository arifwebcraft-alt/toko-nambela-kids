@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Kelola Data Produk</h3>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProductModal">
        <i class="bi bi-plus-lg"></i> Tambah Produk
    </button>
</div>

<div class="card border-0 shadow-sm p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga Modal</th>
                    <th>Harga Jual</th>
                    <th>Stok</th>
                    <th>Ukuran</th>
                    <th width="140">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        @if($item->image)
                            <img src="{{ asset('storage/' . $item->image) }}" width="55" height="55" class="rounded object-fit-cover">
                        @else
                            <span class="badge bg-light text-muted border">No Image</span>
                        @endif
                    </td>
                    <td class="fw-semibold">{{ $item->name }}</td>
                    <td><span class="badge bg-info text-dark">{{ $item->category->name }}</span></td>
                    <td class="text-muted">Rp {{ number_format($item->cost_price, 0, ',', '.') }}</td>
                    <td class="fw-bold text-success">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                    <td>{{ $item->stock }} pcs</td>
                    <td>{{ $item->sizes }}</td>
                    <td>
                        <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editProductModal{{ $item->id }}">Edit</button>
                        <form action="{{ route('admin.products.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus produk ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center text-muted py-4">Belum ada data produk. Klik "Tambah Produk" di atas.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@php $availableSizes = ['S', 'M', 'L', 'XL', 'XXL']; @endphp

<!-- Modal Edit Produk -->
@foreach($products as $item)
@php $selectedSizes = array_map('trim', explode(',', $item->sizes)); @endphp
<div class="modal fade" id="editProductModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('admin.products.update', $item->id) }}" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title">Edit Produk: {{ $item->name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="name" class="form-control" value="{{ $item->name }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Kategori</label>
                    <select name="category_id" class="form-select" required>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $item->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Harga Modal (Rp)</label>
                    <input type="number" name="cost_price" class="form-control" value="{{ $item->cost_price }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Harga Jual (Rp)</label>
                    <input type="number" name="price" class="form-control" value="{{ $item->price }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stock" class="form-control" value="{{ $item->stock }}" required>
                </div>
                <div class="col-12">
                    <label class="form-label d-block">Pilihan Ukuran Tersedia</label>
                    @foreach($availableSizes as $sz)
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="sizes[]" value="{{ $sz }}" id="editSz{{ $item->id }}{{ $sz }}" {{ in_array($sz, $selectedSizes) ? 'checked' : '' }}>
                            <label class="form-check-label" for="editSz{{ $item->id }}{{ $sz }}">{{ $sz }}</label>
                        </div>
                    @endforeach
                </div>
                <div class="col-12">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="2">{{ $item->description }}</textarea>
                </div>
               <div class="col-md-4">
                    <label class="form-label">Foto 1 (Utama)</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Foto 2 (Opsional)</label>
                    <input type="file" name="image_2" class="form-control" accept="image/*">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Foto 3 (Opsional)</label>
                    <input type="file" name="image_3" class="form-control" accept="image/*">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endforeach

<!-- Modal Tambah Produk -->
<div class="modal fade" id="addProductModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Tambah Produk Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="name" class="form-control" placeholder="Contoh: Setelan Kemeja Anak Dino" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Kategori</label>
                    <select name="category_id" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Harga Modal (Rp)</label>
                    <input type="number" name="cost_price" class="form-control" placeholder="50000" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Harga Jual (Rp)</label>
                    <input type="number" name="price" class="form-control" placeholder="75000" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stock" class="form-control" placeholder="20" required>
                </div>
                <div class="col-12">
                    <label class="form-label d-block">Pilihan Ukuran Tersedia</label>
                    @foreach($availableSizes as $sz)
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="sizes[]" value="{{ $sz }}" id="addSz{{ $sz }}" {{ in_array($sz, ['S','M','L','XL']) ? 'checked' : '' }}>
                            <label class="form-check-label" for="addSz{{ $sz }}">{{ $sz }}</label>
                        </div>
                    @endforeach
                </div>
                <div class="col-12">
                    <label class="form-label">Deskripsi Produk</label>
                    <textarea name="description" class="form-control" rows="2" placeholder="Bahan katun combed adem untuk anak usia 2-8 tahun..."></textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Foto 1 (Utama)</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Foto 2 (Opsional)</label>
                    <input type="file" name="image_2" class="form-control" accept="image/*">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Foto 3 (Opsional)</label>
                    <input type="file" name="image_3" class="form-control" accept="image/*">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Produk</button>
            </div>
        </form>
    </div>
</div>
@endsection