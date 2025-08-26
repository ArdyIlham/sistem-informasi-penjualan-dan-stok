@extends('_voler.master')

@section('content')
<div class="row" id="basic-table">
    <div class="col-12 col-md-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Daftar Produk</h4>
                <div class="float-end">
                    <a class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addModal">
                    <i data-feather="plus" class="me-50"></i> Tambah
                    </a>
                </div>
            </div>
            <div class="card-content">
                <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama</th>
                                <th>Deskripsi</th>
                                <th>Jumlah</th>
                                <th>Harga Satuan</th>
                                <th>Status</th>
                                <th>Siap Jual</th>
                                <th>Tanggal Produksi</th>
                                <th>Tanggal Kadaluarsa</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($products as $product)
                            <tr>
                                <td>{{ $product->kode_produk }}</td>
                                <td>{{ $product->nama_produk }}</td>
                                <td>{{ $product->deskripsi }}</td>
                                <td>{{ number_format($product->jumlah) }}</td>
                                <td>Rp {{ number_format($product->harga_satuan) }}</td>
                                <td>{{ ucfirst($product->status_stok) }}</td>
                                <td>{{ $product->is_ready_for_sale ? 'Ya' : 'Tidak' }}</td>
                                <td>{{ $product->tanggal_produksi ? \Carbon\Carbon::parse($product->tanggal_produksi)->format('d-m-Y') : '-' }}</td>
                                <td>{{ $product->tanggal_kadaluarsa ? \Carbon\Carbon::parse($product->tanggal_kadaluarsa)->format('d-m-Y') : '-' }}</td>
                                <td>
                                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editModal{{ $product->id }}">
                                        <i data-feather="edit" class="me-25"></i>
                                    </button>
                                    <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $product->id }}">
                                        <i data-feather="trash-2" class="me-25"></i>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-3 d-flex justify-content-between align-items-center">
                        <div>
                            <small>
                                Menampilkan {{ $products->firstItem() }} sampai {{ $products->lastItem() }} dari {{ $products->total() }} data
                            </small>
                        </div>
                        <div>
                            {{ $products->links('pagination::bootstrap-5') }}
                        </div>
                    </div>

                    @foreach ($products as $product)
                    <!-- Modal Delete -->
                    <div class="modal fade" id="deleteModal{{ $product->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $product->id }}" aria-hidden="true">
                        <div class="modal-dialog">
                            <form action="{{ route('products.destroy', $product->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Hapus Produk</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        Yakin ingin menghapus <strong>{{ $product->nama_produk }}</strong>?
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-danger">Hapus</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('products.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Produk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-success">
                        <small>
                            Jika membuat produk melalui fitur tambah product disini, stok akan menjadi 0, karena produk belum melalui proses produksi.
                            Jika ingin menambahkan produk dengan stok tertentu, silakan <strong>gunakan Tambah Product melalui Manajemen Produksi</strong>.
                        </small>
                    </div>
                    <div class="alert alert-info">
                        <small>Kode produk akan dibuat otomatis saat menyimpan</small>
                    </div>
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="nama_produk" class="form-control mb-2" placeholder="Nama Produk" required>

                    <label class="form-label">Deskripsi Produk</label>
                    <input type="text" name="deskripsi" class="form-control mb-2" placeholder="Deskripsi">

                    <input type="hidden" step="0.001" name="jumlah" class="form-control mb-2" value="0" placeholder="Jumlah">

                    <label class="form-label">Harga Satuan Produk</label>
                    <input type="number" step="0.01" name="harga_satuan" class="form-control mb-2" placeholder="Harga Satuan">

                    <label class="form-label">Stok Minimum Produk</label>
                    <input type="number" step="0.01" name="stok_minimum" class="form-control mb-2" placeholder="Stok Minimum Produk">
                    
                    <input type="hidden" name="status_stok" value="habis" class="form-control mb-2">

                    <!-- <select name="status_stok" class="form-control mb-2">
                        <option value="tersedia">Tersedia</option>
                        <option value="habis">Habis</option>
                    </select> -->
                    <label class="form-label">Tanggal Produksi</label>
                    <input type="date" name="tanggal_produksi" class="form-control mb-2">

                    <label class="form-label">Tanggal Kadaluarsa</label>
                    <input type="date" name="tanggal_kadaluarsa" class="form-control mb-2">

                    <input type="hidden" name="is_ready_for_sale" value="0" class="form-control mb-2">

                    <!-- <div class="form-check mb-2">
                        <select name="is_ready_for_sale" class="form-control mb-2">
                            <option value="1">Siap Dijual</option>
                            <option value="0">Belum Siap Dijual</option>
                        </select>
                    </div> -->
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit -->
@foreach ($products as $product)
<div class="modal fade" id="editModal{{ $product->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $product->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('products.update', $product->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Produk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label">Kode Produk</label>
                    <small class="text-muted">Kode produk tidak dapat diubah</small>
                    <input type="text" value="{{ $product->kode_produk }}" class="form-control mb-2" placeholder="Kode Produk" readonly>

                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="nama_produk" value="{{ $product->nama_produk }}" class="form-control mb-2" placeholder="Nama Produk" required>
                    
                    <label class="form-label">Deskripsi Produk</label>
                    <input type="text" name="deskripsi" value="{{ $product->deskripsi }}" class="form-control mb-2" placeholder="Deskripsi">
                    
                    <input type="number" step="0.001" name="jumlah" value="{{ $product->jumlah }}" class="form-control mb-2" placeholder="Jumlah" readonly>
                    
                    <input type="number" step="0.01" name="harga_satuan" value="{{ $product->harga_satuan }}" class="form-control mb-2" placeholder="Harga Satuan">
                    <select name="status_stok" class="form-control mb-2">
                        <option value="tersedia" @selected($product->status_stok === 'tersedia')>Tersedia</option>
                        <option value="habis" @selected($product->status_stok === 'habis')>Habis</option>
                    </select>

                    <label class="form-label">Tanggal Produksi</label>
                    <input type="date" name="tanggal_produksi" value="{{ $product->tanggal_produksi }}" class="form-control mb-2">
                    
                    <label class="form-label">Tanggal Kadaluarsa</label>
                    <input type="date" name="tanggal_kadaluarsa" value="{{ $product->tanggal_kadaluarsa }}" class="form-control mb-2">

                    <label class="form-label">Siap Dijual</label>
                    <select name="is_ready_for_sale" class="form-control mb-2">
                        <option value="1" @selected($product->is_ready_for_sale == 1)>Siap Dijual</option>
                        <option value="0" @selected($product->is_ready_for_sale == 0)>Belum Siap Dijual</option>
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endforeach

@endsection