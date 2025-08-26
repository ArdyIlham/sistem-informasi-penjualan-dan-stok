@extends('_voler.master')

@section('content')
<section id="create-transaction">
    <div class="row match-height">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h4 class="card-title">Create Transaction</h4>
                    <a href="{{ route('transactions.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
                </div>
                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif
                <div class="card-body">
                    <form method="POST" action="{{ route('transactions.store') }}" id="transaction-form">
                        @csrf
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="tanggal_transaksi">Tanggal Transaksi</label>
                            </div>
                            <div class="col-md-8 form-group">
                                <input type="date" class="form-control" name="tanggal_transaksi" value="{{ date('Y-m-d') }}" required>
                            </div>

                            <div class="col-md-4">
                                <label for="nama_pelanggan">Nama Pelanggan</label>
                            </div>
                            <div class="col-md-8 form-group">
                                <input type="text" class="form-control" name="nama_pelanggan">
                            </div>

                            <div class="col-md-4">
                                <label for="metode_pembayaran">Metode Pembayaran</label>
                            </div>
                            <div class="col-md-8 form-group">
                                <select class="form-select" name="metode_pembayaran" id="metode_pembayaran" required>
                                    <option value="Tunai">Tunai</option>
                                    <option value="Transfer">Transfer</option>
                                    <option value="QRIS">QRIS</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label for="diskon">Diskon</label>
                            </div>
                            <div class="col-md-8 form-group">
                                <input type="number" class="form-control" name="diskon" value="0" min="0" step="0.01">
                            </div>

                            <div class="col-md-4">
                                <label for="catatan">Catatan</label>
                            </div>
                            <div class="col-md-8 form-group">
                                <textarea class="form-control" name="catatan" rows="2"></textarea>
                            </div>
                        </div>

                        <hr>

                        <h5>Produk</h5>
                        <div id="produk-list">
                            <div class="row item-produk mb-2">
                                <div class="col-md-3">
                                    <select name="items[0][product_id]" class="form-select select-produk" required>
                                        <option value="" disabled selected>Pilih Produk</option>
                                        @foreach ($products as $product)
                                            <option value="{{ $product->id }}"
                                                @if($product->jumlah <= 0) disabled @endif>
                                                {{ $product->nama_produk }} - {{ number_format($product->jumlah) }} pcs stok tersisa
                                            </option>
                                        @endforeach

                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <input type="number" name="items[0][quantity]" class="form-control qty-input" placeholder="Qty" required>
                                </div>
                                <div class="col-md-3">
                                    <input type="number" name="items[0][harga_satuan]" class="form-control harga-input" placeholder="Harga Satuan" step="0.01" required>
                                </div>
                                <div class="col-md-3">
                                    <input type="number" name="items[0][subtotal]" class="form-control subtotal-input" placeholder="Subtotal" step="0.01" readonly required>
                                </div>
                                <div class="col-md-1">
                                    <button type="button" class="btn btn-danger btn-sm remove-item">X</button>
                                </div>
                            </div>
                        </div>

                        <button type="button" class="btn btn-secondary btn-sm my-2" id="add-produk">Tambah Produk</button>

                        {{-- Total Harga --}}
                        <div class="row mt-4">
                            <div class="col-md-4">
                                <label for="total_harga">Total Harga</label>
                            </div>
                            <div class="col-md-8 form-group">
                                <input type="hidden" name="total_harga" value="0">
                                <input type="text" class="form-control" id="total-display" readonly value="Rp 0">
                            </div>
                        </div>

                        {{-- Uang Diberikan --}}
                        <div class="row mt-2" id="uang-diberikan-section">
                            <div class="col-md-4">
                                <label for="uang_diberikan">Uang Diberikan</label>
                            </div>
                            <div class="col-md-8 form-group">
                                <input type="number" name="uang_diberikan" id="uang_diberikan" class="form-control" min="0" step="0.01" placeholder="Masukkan nominal uang dari pelanggan">
                            </div>
                        </div>

                        {{-- Kembalian --}}
                        <div class="row mt-2" id="kembalian-section">
                            <div class="col-md-4">
                                <label for="kembalian_display">Kembalian</label>
                            </div>
                            <div class="col-md-8 form-group">
                                <input type="text" id="kembalian_display" class="form-control" readonly>
                                <input type="hidden" name="kembalian" id="kembalian" value="0">
                            </div>
                        </div>

                        {{-- Hidden field untuk user_id --}}
                        <input type="hidden" name="user_id" value="{{ auth()->id() }}">

                        {{-- Tombol Action --}}
                        <div class="col-12 d-flex justify-content-end mt-4">
                            <button type="button" class="btn btn-warning me-1 mb-1" data-bs-toggle="modal" data-bs-target="#previewModal" onclick="renderPreview()">Preview Transaksi</button>
                            <a href="{{ route('transactions.index') }}" class="btn btn-light-secondary me-1 mb-1">Cancel</a>
                            <button type="submit" class="btn btn-primary me-1 mb-1">Selesaikan Transaksi</button>
                        </div>
                    </form>

                    <!-- Modal Preview -->
                    <div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-scrollable">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Preview Transaksi</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                </div>
                                <div class="modal-body">
                                    <div id="preview-content"></div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" form="transaction-form" class="btn btn-primary">Selesaikan Transaksi</button>
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kembali</button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
    function renderPreview() {
        const namaPelanggan = document.querySelector('[name="nama_pelanggan"]').value || '-';
        const metode = document.querySelector('[name="metode_pembayaran"]').value || '-';
        const catatan = document.querySelector('[name="catatan"]').value || '-';
        const diskon = parseFloat(document.querySelector('[name="diskon"]').value || 0);
        const total = parseFloat(document.querySelector('[name="total_harga"]').value || 0);
        const uang = parseFloat(document.querySelector('#uang_diberikan').value || 0);
        const kembalian = uang - total;

        let rows = '';
        document.querySelectorAll('.item-produk').forEach((row, idx) => {
            const nama = row.querySelector('.select-produk option:checked')?.textContent || 'Produk';
            const qty = row.querySelector('[name$="[quantity]"]').value || 0;
            const harga = row.querySelector('[name$="[harga_satuan]"]').value || 0;
            const sub = row.querySelector('[name$="[subtotal]"]').value || 0;

            rows += `
                <tr>
                    <td>${idx + 1}</td>
                    <td>${nama}</td>
                    <td>${qty}</td>
                    <td>Rp ${parseFloat(harga).toLocaleString('id-ID')}</td>
                    <td>Rp ${parseFloat(sub).toLocaleString('id-ID')}</td>
                </tr>`;
        });

        const html = `
            <p><strong>Nama Pelanggan:</strong> ${namaPelanggan}</p>
            <p><strong>Metode Pembayaran:</strong> ${metode}</p>
            <p><strong>Catatan:</strong> ${catatan}</p>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Produk</th>
                        <th>Qty</th>
                        <th>Harga Satuan</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    ${rows}
                </tbody>
            </table>

            <hr>
            <p><strong>Diskon:</strong> Rp ${diskon.toLocaleString('id-ID')}</p>
            <p><strong>Total:</strong> Rp ${total.toLocaleString('id-ID')}</p>
            <p><strong>Uang Diberikan:</strong> ${uang > 0 ? 'Rp ' + uang.toLocaleString('id-ID') : '-'}</p>
            <p><strong>Kembalian:</strong> ${kembalian >= 0 && uang > 0 ? 'Rp ' + kembalian.toLocaleString('id-ID') : (uang > 0 ? '<span class="text-danger">Uang kurang</span>' : '-')}</p>
        `;

        document.getElementById('preview-content').innerHTML = html;
    }
</script>

<script>
    const produkHargaMap = @json($products->pluck('harga_satuan', 'id'));
    let index = 1;

    function hitungTotal() {
        let total = 0;
        const diskon = parseFloat(document.querySelector('[name="diskon"]').value || 0);
        
        document.querySelectorAll('[name$="[subtotal]"]').forEach(input => {
            total += parseFloat(input.value) || 0;
        });

        // Apply discount
        total = Math.max(0, total - diskon);

        document.querySelector('[name="total_harga"]').value = total.toFixed(2);
        document.getElementById('total-display').value = 'Rp ' + total.toLocaleString('id-ID');
        hitungKembalian();
    }

    function hitungKembalian() {
        const total = parseFloat(document.querySelector('[name="total_harga"]').value) || 0;
        const uangDiberikan = parseFloat(document.getElementById('uang_diberikan').value) || 0;
        const metode = document.getElementById('metode_pembayaran').value;
        
        // Show/hide uang diberikan and kembalian based on payment method
        const uangSection = document.getElementById('uang-diberikan-section');
        const kembalianSection = document.getElementById('kembalian-section');
        
        if (metode === 'Tunai') {
            uangSection.style.display = 'flex';
            kembalianSection.style.display = 'flex';
            document.getElementById('uang_diberikan').required = true;
            
            if (uangDiberikan > 0) {
                const kembalian = uangDiberikan - total;
                
                if (kembalian >= 0) {
                    document.getElementById('kembalian_display').value = 'Rp ' + kembalian.toLocaleString('id-ID');
                    document.getElementById('kembalian').value = kembalian.toFixed(2);
                    document.getElementById('kembalian_display').classList.remove('text-danger');
                } else {
                    document.getElementById('kembalian_display').value = 'Uang kurang';
                    document.getElementById('kembalian').value = '0';
                    document.getElementById('kembalian_display').classList.add('text-danger');
                }
            } else {
                document.getElementById('kembalian_display').value = '';
                document.getElementById('kembalian').value = '0';
            }
        } else {
            // For Transfer and QRIS, hide uang diberikan and kembalian
            uangSection.style.display = 'none';
            kembalianSection.style.display = 'none';
            document.getElementById('uang_diberikan').required = false;
            document.getElementById('uang_diberikan').value = total; // Set uang diberikan equal to total
            document.getElementById('kembalian').value = '0';
        }
    }

    function hitungSubtotal(row) {
        const qty = parseFloat(row.querySelector('[name$="[quantity]"]').value) || 0;
        const harga = parseFloat(row.querySelector('[name$="[harga_satuan]"]').value) || 0;
        const subtotal = qty * harga;
        row.querySelector('[name$="[subtotal]"]').value = subtotal.toFixed(2);
        hitungTotal();
    }

    document.addEventListener('DOMContentLoaded', function () {
        // Event listeners
        document.getElementById('uang_diberikan').addEventListener('input', hitungKembalian);
        document.getElementById('metode_pembayaran').addEventListener('change', hitungKembalian);
        document.querySelector('[name="diskon"]').addEventListener('input', hitungTotal);
        
        // Initial calculations
        hitungTotal();
        hitungKembalian();
        
        document.querySelectorAll('.item-produk').forEach(row => {
            hitungSubtotal(row);
        });
    });

    document.getElementById('add-produk').addEventListener('click', function () {
        let template = `
            <div class="row item-produk mb-2">
                <div class="col-md-3">
                    <select name="items[${index}][product_id]" class="form-select select-produk" required>
                        <option value="" disabled selected>Pilih Produk</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}">{{ $product->nama_produk }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="number" name="items[${index}][quantity]" class="form-control qty-input" placeholder="Qty" required>
                </div>
                <div class="col-md-3">
                    <input type="number" name="items[${index}][harga_satuan]" class="form-control harga-input" placeholder="Harga Satuan" step="0.01" required>
                </div>
                <div class="col-md-3">
                    <input type="number" name="items[${index}][subtotal]" class="form-control subtotal-input" placeholder="Subtotal" step="0.01" readonly required>
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-danger btn-sm remove-item">X</button>
                </div>
            </div>
        `;
        document.getElementById('produk-list').insertAdjacentHTML('beforeend', template);
        index++;
    });

    document.addEventListener('change', function (e) {
        const row = e.target.closest('.item-produk');
        if (!row) return;

        if (e.target.classList.contains('select-produk')) {
            const harga = produkHargaMap[e.target.value] || 0;
            row.querySelector('[name$="[harga_satuan]"]').value = parseFloat(harga).toFixed(2);
        }

        if (
            e.target.classList.contains('select-produk') ||
            e.target.classList.contains('qty-input') ||
            e.target.classList.contains('harga-input')
        ) {
            hitungSubtotal(row);
        }
    });

    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-item')) {
            e.target.closest('.item-produk').remove();
            hitungTotal();
        }
    });

    // Form submission validation
    document.getElementById('transaction-form').addEventListener('submit', function(e) {
        const metode = document.getElementById('metode_pembayaran').value;
        const total = parseFloat(document.querySelector('[name="total_harga"]').value) || 0;
        const uangDiberikan = parseFloat(document.getElementById('uang_diberikan').value) || 0;
        
        if (metode === 'Tunai') {
            if (uangDiberikan <= 0) {
                e.preventDefault();
                alert('Untuk pembayaran tunai, uang diberikan harus diisi!');
                return;
            }
            
            if (uangDiberikan < total) {
                e.preventDefault();
                alert('Uang yang diberikan tidak mencukupi!');
                return;
            }
        } else {
            // For non-cash payments, set uang_diberikan to total
            document.getElementById('uang_diberikan').value = total;
        }
    });
</script>
@endpush
@endsection