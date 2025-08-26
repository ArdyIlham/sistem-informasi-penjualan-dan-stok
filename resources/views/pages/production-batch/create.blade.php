@extends('_voler.master')

@section('content')
<div class="row">
    <div class="col-12 col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header">
                <h4>Tambah Batch Produksi</h4>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('production-batches.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label>Produk</label>
                        <select name="product_id" class="form-control" required>
                            <option value="">-- Pilih Produk --</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}">{{ $product->nama_produk }}</option>
                            @endforeach
                        </select>
                        <br/>
                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addProductModal">
                            <i class="fas fa-plus"></i> Tambah
                        </button>
                    </div>

                    <div class="mb-3">
                        <label>Jumlah Diproduksi</label>
                        <input type="number" step="0.001" name="jumlah_diproduksi" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Tanggal Produksi</label>
                        <input type="date" name="tanggal_produksi" class="form-control" required>
                    </div>

                    <hr>
                    <h5>Bahan Baku</h5>
                    <div id="rawMaterialsWrapper">
                        <div class="row mb-2">
                            <div class="col">
                                <select name="raw_materials[0][id]" class="form-control">
                                    <option value="">-- Pilih Bahan --</option>
                                    @foreach($rawMaterials as $material)
                                        <option value="{{ $material->id }}">{{ $material->nama_bahan_baku }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col">
                                <input type="number" step="0.001" name="raw_materials[0][jumlah_pemakaian]" class="form-control" placeholder="Jumlah Pemakaian">
                            </div>
                            <div class="col">
                                <select name="raw_materials[0][satuan]" class="form-control">
                                    <option value="">-- Satuan --</option>
                                    <option value="kg">kg</option>
                                    <option value="g">g</option>
                                    <option value="mg">mg</option>
                                    <option value="ml">ml</option>
                                    <option value="liter">liter</option>
                                    <option value="pcs">pcs</option>
                                    <option value="lembar">lembar</option>
                                    <option value="meter">meter</option>
                                    <option value="roll">roll</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <button type="button" class="btn btn-sm btn-secondary mb-3" onclick="addRawMaterialRow()">+ Tambah Bahan</button>

                    <div>
                        <button type="submit" class="btn btn-primary">Simpan Batch Produksi</button>
                        <a href="{{ route('production-batches.index') }}" class="btn btn-secondary">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Modal Tambah Produk -->
<div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="{{ route('products.store') }}" method="POST">
        @csrf
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Produk Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

                <div class="alert alert-info">
                    Form ini hanya untuk menambahkan produk awal. Data seperti stok akan diatur setelah batch diproduksi.
                </div>

                <!-- <div class="mb-2">
                    <label>Kode Produk</label>
                    <input type="text" name="kode_produk" class="form-control" required>
                </div> -->

                <div class="mb-2">
                    <label>Kode Produk</label>
                    <input type="text" class="form-control" placeholder="Kode akan diisi otomatis saat simpan" disabled>
                </div>

                <div class="mb-2">
                    <label>Nama Produk</label>
                    <input type="text" name="nama_produk" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="2"></textarea>
                </div>

                {{-- Non-editable fields --}}
                <div class="mb-2">
                    <label>Jumlah</label>
                    <input type="number" class="form-control" value="0" disabled>
                    <input type="hidden" name="jumlah" value="0">
                </div>

                <div class="mb-2">
                    <label>Harga Satuan</label>
                    <input type="number" class="form-control" name="harga_satuan" value="{{ old('harga_satuan', 10000) }}" required>
                </div>

                <div class="mb-2">
                    <label>Jumlah Stok Minimum</label>
                    <input type="number" class="form-control" name="stok_minimum" value="{{ old('stok_minimum', 2) }}" required>
                </div>

                <div class="mb-2">
                    <label>Status Stok</label>
                    <select class="form-control" disabled>
                        <option selected>Tersedia</option>
                    </select>
                    <input type="hidden" name="status_stok" value="tersedia">
                </div>

                <div class="mb-2">
                    <label>Tanggal Produksi</label>
                    <input type="date" name="tanggal_produksi" class="form-control">
                </div>

                <div class="mb-2">
                    <label>Tanggal Kadaluarsa</label>
                    <input type="date" name="tanggal_kadaluarsa" class="form-control">
                </div>

                <div class="mb-2">
                    <label>Siap Dijual?</label>
                    <select class="form-control" disabled>
                        <option selected>Tidak</option>
                    </select>
                    <input type="hidden" name="is_ready_for_sale" value="0">
                </div>

            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            </div>
        </div>
    </form>
  </div>
</div>

<script>
function addRawMaterialRow() {
    var wrapper = document.getElementById('rawMaterialsWrapper');
    var index = wrapper.children.length;
    var html = `
    <div class="row mb-2">
        <div class="col">
            <select name="raw_materials[${index}][id]" class="form-control">
                <option value="">-- Pilih Bahan --</option>
                @foreach($rawMaterials as $material)
                    <option value="{{ $material->id }}">{{ $material->nama_bahan_baku }}</option>
                @endforeach
            </select>
        </div>
        <div class="col">
            <input type="number" step="0.001" name="raw_materials[${index}][jumlah_pemakaian]" class="form-control" placeholder="Jumlah Pemakaian">
        </div>
        <div class="col">
            <select name="raw_materials[${index}][satuan]" class="form-control">
                <option value="">-- Satuan --</option>
                <option value="kg">kg</option>
                <option value="g">g</option>
                <option value="mg">mg</option>
                <option value="ml">ml</option>
                <option value="liter">liter</option>
                <option value="pcs">pcs</option>
                <option value="lembar">lembar</option>
                <option value="meter">meter</option>
                <option value="roll">roll</option>
            </select>
        </div>
    </div>
    `;
    wrapper.insertAdjacentHTML('beforeend', html);
}
</script>

@endsection
