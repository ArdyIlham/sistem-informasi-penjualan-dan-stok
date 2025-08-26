@extends('_voler.master')

@section('content')
<div class="row" id="basic-table">
    <div class="col-12 col-md-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Daftar Bahan Baku</h4>
                <div class="float-end">
                    <a href="{{ route('raw-materials.report') }}" class="btn btn-info me-2">
                        <i data-feather="bar-chart-2" class="me-50"></i> Laporan
                    </a>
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
                @if (session('danger'))
                    <div class="alert alert-danger">{{ session('danger') }}</div>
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
                                    <th>Jumlah</th>
                                    <th>Satuan</th>
                                    <th>Status</th>
                                    <th>Harga Satuan</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($datas as $data)
                                <tr>
                                    <td>{{ $data->kode_bahan }}</td>
                                    <td>{{ $data->nama_bahan_baku }}</td>
                                    <td>{{ number_format($data->jumlah) }}</td>
                                     <!-- in future must change schema jumlah -->
                                    <td>{{ $data->satuan }}</td>
                                    <td>{{ $data->status_stok }}</td>
                                    <td>{{ number_format($data->harga_satuan) }}</td>
                                    <td>
                                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editModal{{ $data->id }}">
                                            <i data-feather="edit" class="me-25"></i>
                                        </button>
                                        <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $data->id }}">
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
                                    Menampilkan {{ $datas->firstItem() }} sampai {{ $datas->lastItem() }} dari {{ $datas->total() }} data
                                </small>
                            </div>
                            <div>
                                {{ $datas->links('pagination::bootstrap-5') }}
                            </div>
                        </div>

                        @foreach ($datas as $data)
                        <div class="modal fade" id="deleteModal{{ $data->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $data->id }}" aria-hidden="true">
                            <div class="modal-dialog">
                                <form action="{{ route('raw-materials.destroy', $data->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Hapus Bahan</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            Yakin ingin menghapus <strong>{{ $data->nama_bahan_baku }}</strong>?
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
        <form action="{{ route('raw-materials.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Bahan Baku</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="text" 
                        class="form-control mb-2" 
                        placeholder="Kode akan diisi otomatis" 
                        disabled>

                    <input type="text" name="nama_bahan_baku" class="form-control mb-2" placeholder="Nama Bahan" required>
                    <input type="number" step="0.001" name="jumlah" class="form-control mb-2" placeholder="Jumlah">
                    <input type="number" name="stok_minimum" class="form-control mb-2" placeholder="Stok Minimum">
                    <select name="satuan" class="form-control mb-2" required>
                        <option value="">Pilih Satuan</option>
                        <!-- <option value="pcs" @selected($data->satuan == 'pcs')>pcs</option> -->
                        <option value="kg" @selected($data->satuan == 'kg')>kg</option>
                        <option value="liter" @selected($data->satuan == 'liter')>liter</option>
                        <option value="karton (P)" @selected($data->satuan == 'karton (P)')>karton (P)</option>
                        <option value="sak" @selected($data->satuan == 'sak')>sak</option>
                        <option value="meter" @selected($data->satuan == 'meter')>meter</option>
                    </select>
                    <select name="status_stok" class="form-control mb-2">
                        <option value="tersedia">Tersedia</option>
                        <option value="menipis">Menipis</option>
                        <option value="habis">Habis</option>
                    </select>
                    <input type="number" step="0.01" name="harga_satuan" class="form-control mb-2" placeholder="Harga Satuan">
                    <textarea name="keterangan" class="form-control mb-2" placeholder="Keterangan"></textarea>
                    <!-- <label><input type="checkbox" name="is_active" value="1" checked> Aktif</label> -->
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
@foreach ($datas as $data)
<div class="modal fade" id="editModal{{ $data->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $data->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('raw-materials.update', $data->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Bahan Baku</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="text" name="kode_bahan_tampil" 
                        value="{{ $data->kode_bahan }}" 
                        class="form-control mb-2" 
                        placeholder="Kode Bahan (tidak dapat diubah)" 
                        disabled>

                    <input type="hidden" name="kode_bahan" value="{{ $data->kode_bahan }}">
                    <input type="text" name="nama_bahan_baku" value="{{ $data->nama_bahan_baku }}" class="form-control mb-2" placeholder="Nama Bahan" required>
                    <input type="number" step="0.001" name="jumlah" value="{{ number_format($data->jumlah, 0) }}" class="form-control mb-2" placeholder="Jumlah">
                    <input type="number" name="stok_minimum" value="{{ $data->stok_minimum }}" class="form-control mb-2" placeholder="Stok Minimum">
                    <!-- <input type="text" name="satuan" value="{{ $data->satuan }}" class="form-control mb-2" placeholder="Satuan"> -->
                    <select name="satuan" class="form-control mb-2" required>
                        <option value="">Pilih Satuan</option>
                        <!-- <option value="pcs" @selected($data->satuan == 'pcs')>pcs</option> -->
                        <option value="kg" @selected($data->satuan == 'kg')>kg</option>
                        <option value="liter" @selected($data->satuan == 'liter')>liter</option>
                        <option value="karton (P)" @selected($data->satuan == 'karton (P)')>karton (P)</option>
                        <option value="sak" @selected($data->satuan == 'sak')>sak</option>
                        <option value="meter" @selected($data->satuan == 'meter')>meter</option>
                    </select>
                    <select name="status_stok" class="form-control mb-2">
                        <option value="tersedia" @selected($data->status_stok === 'tersedia')>Tersedia</option>
                        <option value="menipis" @selected($data->status_stok === 'menipis')>Menipis</option>
                        <option value="habis" @selected($data->status_stok === 'habis')>Habis</option>
                    </select>
                    <input type="number" step="0.01" name="harga_satuan" value="{{ $data->harga_satuan }}" class="form-control mb-2" placeholder="Harga Satuan">
                    <textarea name="keterangan" class="form-control mb-2" placeholder="Keterangan">{{ $data->keterangan }}</textarea>

                    <!-- Checkbox Aktif -->
                    <input type="hidden" name="is_active" value="0">
                    <label>
                        <!-- <input type="checkbox" name="is_active" value="1" {{ $data->is_active ? 'checked' : '' }}> Aktif -->
                    </label>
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
