@extends('layouts.app2')

@section('title', 'Hitung rak')
@section('header')Rak {{ $posopnamesublocation->form_number }}@endsection
@section('mobile-actions')
    <a href="{{ route('dashboardpenginput', ['opname_id' => Auth::user()->location_id]) }}" aria-label="Kembali ke daftar rak">
        <i class="fas fa-arrow-left" aria-hidden="true"></i> Rak lain
    </a>
@endsection
@section('main')
    <div class="main-content">
        <section class="section">
            <div class="so-scan-head">
                <h1>Hitung rak {{ $posopnamesublocation->form_number }}</h1>
                <p class="so-lead">Scan barcode barang, isi jumlah fisiknya, lalu simpan. Ulangi sampai rak habis, kemudian tekan Minta cetak.</p>
            </div>

            <div class="section-body">
                <dl class="so-facts">
                    <div>
                        <dt>Lokasi</dt>
                        <dd>{{ $posopnamesublocation->sublocation->location->name ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt>Lokasi opname</dt>
                        <dd>{{ $posopname->location->name ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt>Tanggal</dt>
                        <dd>{{ $posopnamesublocation->date ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt>Status rak</dt>
                        <dd id="rack-status" data-status="{{ $posopnamesublocation->status }}">{{ $posopnamesublocation->status ?? '-' }}</dd>
                    </div>
                </dl>

                {{-- Form Scan --}}
                <form id="scanForm" class="so-scan-form" method="POST"
                    action="{{ route('posopname.scanBarcodePreview', $posopnamesublocation->opname_sub_location_id) }}">
                    @csrf
                    <label for="barcode">Barcode barang</label>
                    <div class="input-group mb-3">
                        <input type="text" name="barcode" id="barcode" class="form-control"
                            placeholder="Scan barcode" autofocus autocomplete="off" inputmode="text" enterkeyhint="search">
                        <button class="btn btn-primary" type="submit"><i class="fas fa-magnifying-glass" aria-hidden="true"></i> Cek barang</button>
                    </div>
                </form>

                <div id="preview-container" style="display:none;" aria-live="polite">
                    <h5>Barang ditemukan. Isi jumlah fisik lalu simpan.</h5>
                    <div class="preview-row">
                        <div class="preview-label">Barcode</div>
                        <div class="preview-value" id="preview-barcode"></div>
                    </div>
                    <div class="preview-row">
                        <div class="preview-label">Nama barang</div>
                        <div class="preview-value" id="preview-name"></div>
                    </div>
                    <div class="preview-row">
                        <div class="preview-label">Perhatian</div>
                        <div class="preview-value text-danger fw-bold" id="preview-warning"></div>
                    </div>
                    <div class="preview-row">
                        <label class="preview-label" for="preview-qty">Jumlah fisik</label>
                        <input type="number" id="preview-qty" min="0" step="any" autofocus autocomplete="off" class="form-control" inputmode="decimal">
                    </div>
                    <button id="btn-save" type="button" class="btn btn-primary"><i class="fas fa-floppy-disk" aria-hidden="true"></i> Simpan jumlah</button>
                </div>
                <h2 class="so-section-title">Barang yang sudah dihitung di rak ini</h2>
                <div class="table-responsive mt-2">
                    <table id="itemsTable" class="table">
                        <thead>
                            <tr>
                                <th>Aksi</th>

                                <th>Barcode</th>
                                <th>Nama barang</th>
                                <th>Jumlah</th>
                            </tr>
                        </thead>
                    </table>
                </div>
                 <form action="{{ route('posopnamesublocation.reqPrint', $posopnamesublocation->opname_sub_location_id) }}"
      method="POST"
      class="so-actions"
      onsubmit="return confirm('Kirim permintaan cetak untuk rak {{ $posopnamesublocation->form_number }}? Status rak berubah menjadi Minta cetak, lalu admin bisa mencetak lembarnya.')">
    @csrf
    <button type="submit" class="btn btn-warning">
        <i class="fas fa-print" aria-hidden="true"></i> Selesai, minta cetak
    </button>
    <span class="so-lead">Tekan setelah semua barang di rak ini sudah dihitung.</span>
</form>
            </div>
        </section>
    </div>
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalTitle" aria-hidden="true">
        <div class="modal-dialog">
            <form id="editForm">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editModalTitle">Ubah jumlah barang</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="edit_id" name="opname_item_id">
                        <div class="mb-3">
                            <label for="edit_nama">Nama barang</label>
                            <input type="text" id="edit_nama" class="form-control" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="edit_qty">Jumlah fisik</label>
                            <input type="number" id="edit_qty" name="qty_real" class="form-control" min="0" step="any" inputmode="decimal">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan perubahan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

@endsection
@push('scripts')
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            const opnameSubLocationId = '{{ $posopnamesublocation->opname_sub_location_id }}';
            let scannedItem = null;

            // Inisialisasi DataTable
            var table = $('#itemsTable').DataTable({
                processing: true,
                serverSide: false,
                ajax: '{{ route('posopname.items', $posopnamesublocation->opname_sub_location_id) }}',
                lengthMenu: [
                    [10, 25, 50, -1],
                    [10, 25, 50, "All"]
                ],
                columns: [{
                        data: 'action',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'item.barcode',
                        defaultContent: '-'
                    },
                    {
                        data: 'item.name',
                        defaultContent: '-'
                    },
                    {
                        data: 'qty_real',
                        defaultContent: '0'
                    }
                ]
            });

            // Submit scan form
            $('#scanForm').on('submit', function(e) {
                e.preventDefault();
                let barcode = $('#barcode').val();

                $.ajax({
                    url: $(this).attr('action'),
                    method: 'POST',
                    data: {
                        barcode: barcode,
                        _token: $('input[name="_token"]').val()
                    },
                    statusCode: {
                        200: function(res) {
                            scannedItem = res.data;
                            $('#preview-barcode').text(scannedItem.barcode);
                            $('#preview-name').text(scannedItem.name);
                            $('#preview-warning').text(''); // clear warning
                            $('#preview-qty').val(1);
                            $('#preview-container').show();
                            $('#barcode').val('').focus();
                        },
                        409: function(res) {
                            scannedItem = res.responseJSON.data;
                            $('#preview-barcode').text(scannedItem.barcode);
                            $('#preview-name').text(scannedItem.name);
                            $('#preview-warning').text(res.responseJSON.message);
                            $('#preview-qty').val(1);
                            $('#preview-container').show();
                            $('#barcode').val('').focus();
                        },
                        404: function(res) {
                            SO.notify(res.responseJSON.message, 'error');
                            $('#preview-container').hide();
                            $('#barcode').val('').focus();
                        }
                    }
                });
            });

            // Save button
            $('#btn-save').on('click', function() {
                if (!scannedItem) {
                    SO.notify('Scan barang dulu sebelum menyimpan.', 'error');
                    return;
                }


                let qty = parseFloat($('#preview-qty').val()); // bisa decimal
                if (isNaN(qty) || qty < 0.000) {
                    SO.notify('Jumlah fisik harus angka 0 atau lebih.', 'error');
                    $('#preview-qty').focus();
                    return;
                }

                $.ajax({
                    url: `/save-scanned-item/${opnameSubLocationId}`,
                    method: 'POST',
                    data: {
                        item_master_id: scannedItem.item_master_id,
                        qty: qty,
                        barcode: scannedItem.barcode,
                        _token: $('input[name="_token"]').val()
                    },
                    success: function(res) {
                        SO.notify(res.message, 'success');
                        $('#preview-container').hide();
                        scannedItem = null;
                        table.ajax.reload();
                        $('#barcode').focus();
                    },
                    error: function(xhr) {
                        console.error(xhr.responseJSON);
                        SO.notify(xhr.responseJSON?.message || 'Jumlah belum tersimpan. Periksa koneksi lalu coba lagi.', 'error');
                    }
                });
            });
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var rackStatus = document.getElementById('rack-status');
            if (rackStatus && window.SO) rackStatus.innerHTML = SO.statusBadge(rackStatus.dataset.status);
        });
    </script>
    <script>
        window.onload = function() {
            document.getElementById('barcode').focus();
        };
    </script>
    <script>
        function editItem(id) {
            $.ajax({
                url: '/posopname-item/' + id,
                type: 'GET',
                success: function(response) {
                    let item = response.data;
                    $('#edit_id').val(item.opname_item_id);
                    $('#edit_nama').val(item.item.name);
                    $('#edit_qty').val(item.qty_real);
                    $('#editModal').modal('show');
                },
                error: function() {
                    SO.notify('Data barang gagal dimuat. Coba lagi.', 'error');
                }
            });
        }
        $('#editForm').on('submit', function(e) {
            e.preventDefault();

            let id = $('#edit_id').val();
            let qty_real = $('#edit_qty').val();
            $.ajax({
                url: '/posopname-item/' + id,
                type: 'PUT',
                data: {
                    qty_real: qty_real,
                    _token: '{{ csrf_token() }}'
                },
                success: function(res) {
                    SO.notify(res.message, 'success');
                    $('#editModal').modal('hide');
                    setTimeout(function() { location.reload(); }, 900);
                },
                error: function(xhr) {
                    SO.notify('Perubahan belum tersimpan. Coba lagi.', 'error');
                }
            });

        });
    </script>
    
@endpush
