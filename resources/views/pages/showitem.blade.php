@extends('layouts.app')
@section('title', 'Item rak')
@push('style')
    <style>
        .text-center {
            text-align: center;
        }
    </style>
@endpush
@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">

                @if ($posopname->isNotEmpty())
                    <h1>Item yang sudah dihitung
                        <small>Lokasi {{ $posopname->first()->ambildarisublocation->location->name ?? 'tidak diketahui' }}. Daftar ini berisi barang yang sudah di-scan penginput beserta jumlah fisiknya.</small>
                    </h1>
                @endif

                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item"><a href="{{ route('dashboard') }}">Daftar opname</a></div>
                    <div class="breadcrumb-item">Item rak</div>
                </div>
            </div>
            <div class="section-body">
                <div class="row">
                    <div class="col-12 col-md-12 col-lg-12">
                        <div class="card">
                            <div class="card-header">

                                {{-- @if ($posopname->isNotEmpty())

                                    @endif --}}
                                <h4><span class="fas fa-box" aria-hidden="true"></span> Rak {{ $form_number }}</h4>
                                <p class="so-card-sub">Sub-lokasi {{ $posopname->first()->ambildarisublocation->name ?? 'tidak diketahui' }}</p>



                            </div>
                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show d-flex justify-content-between align-items-center"
                                    role="alert">
                                    <div>{{ session('success') }}</div>
                                    <button type="button" class="btn btn-sm btn-light border-0 ms-2" data-bs-dismiss="alert" data-dismiss="alert" aria-label="Tutup pesan"><i class="fas fa-xmark" aria-hidden="true"></i></button>
                                </div>
                            @endif
                            <div class="card-body">
                                <p class="so-scroll-hint"><i class="fas fa-arrows-left-right" aria-hidden="true"></i> Geser tabel ke samping untuk melihat semua kolom.</p>
                                <div class="table-responsive">
                                    <table class="table-sm table" id="users-table">
                                        <thead>
                                            <tr>
                                                {{-- <th scope="col">Opname Item ID</th> --}}
                                                <th scope="col">SKU</th>
                                                <th scope="col" class="text-center">Barcode</th>
                                                <th scope="col" class="text-center">Nama barang</th>
                                                <th scope="col" class="text-center">Satuan</th>
                                                <th scope="col" class="text-center">Jumlah fisik</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                    </table>
                                </div>
                                <div class="action-buttons so-actions">
                                    <a href="javascript:history.back()" class="btn btn-secondary"><i class="fas fa-arrow-left" aria-hidden="true"></i> Kembali ke daftar rak</a>
                                    <a href="{{ route('opname.showitem.export', $opname_sub_location_id) }}" class="btn btn-primary" title="Unduh semua item di rak ini sebagai file Excel (.xlsx)"><i class="fas fa-file-excel" aria-hidden="true"></i> Export ke Excel</a>
                                </div>
                                <div class="so-note">
                                    <i class="fas fa-magnifying-glass" aria-hidden="true"></i>
                                    <p>Kolom pencarian hanya mencari berdasarkan <strong>SKU</strong>. Untuk mencari nama barang, urutkan kolom Nama barang lalu telusuri per halaman. Tabel ini memuat ulang sendiri setiap 10 detik. Export ke Excel selalu berisi semua item di rak ini, tanpa terpengaruh pencarian.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        jQuery(document).ready(function($) {
            var table = $('#users-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{ route('opname.getshowitem') }}',
                    type: 'GET',
                    data: {
                        opname_sub_location_id: '{{ $opname_sub_location_id }}'
                    }
                },
                responsive: true,
                lengthMenu: [
                    [10, 25, 50, 100, -1],
                    [10, 25, 50, 100, "All"]
                ],
                columns: [{
                        data: 'item.code',
                        name: 'item.code',
                        className: 'text-center'
                    },
                    {
                        data: null,
                        name: 'note_or_barcode',
                        className: 'text-center',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            return row.note ?? (row.item?.barcode ?? '');
                        }
                    },




                    {
                        data: 'item.name',
                        name: 'item.name',
                        className: 'text-center'
                    },
                    {
                        data: 'item.posunit.unit',
                        name: 'item.posunit.unit',
                        className: 'text-center'
                    },
                    {
                        data: 'qty_real',
                        name: 'qty_real',
                        className: 'text-center'
                    }

                    // ,
                    //                    {
                    //     data: 'qty_real',
                    //     name: 'qty_real',
                    //     className: 'text-center'
                    // }
                    //                   {
                    //     data: 'opname_item_id',
                    //     name: 'opname_item_id',
                    //     className: 'text-center'
                    // },



                    // {
                    //     data: 'opname.location.name',
                    //     name: 'opname.location.name',
                    //     className: 'text-center'
                    // },
                    // {
                    //     data: 'sublocation.name',
                    //     name: 'sublocation.name',
                    //     className: 'text-center'
                    // },
                    // {
                    //     data: 'qty_real',
                    //     name: 'qty_real',
                    //     className: 'text-center'
                    // },
                    // {
                    //     data: 'users.name',
                    //     name: 'users.name',
                    //     className: 'text-center'
                    // },
                    // {
                    //     data: 'form_number',
                    //     name: 'form_number',
                    //     className: 'text-center'
                    // },
                    // {
                    //     data: 'date',
                    //     name: 'date',
                    //     className: 'text-center'
                    // }

                ],
            });

            // Muat ulang tabel setiap 10 detik; tetap di halaman, pencarian, dan urutan yang sama.
            // Dilewati saat tab tidak terlihat supaya tidak membebani server.
            setInterval(function() {
                if (document.visibilityState === 'visible') {
                    table.ajax.reload(null, false);
                }
            }, 10000);
        });
    </script>
@endpush