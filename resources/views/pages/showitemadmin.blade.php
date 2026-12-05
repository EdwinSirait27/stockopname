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
                    <div class="breadcrumb-item"><a href="{{ route('dashboardadmin') }}">Daftar opname</a></div>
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
                                <h4><span class="fas fa-box" aria-hidden="true"></span> Item di lokasi Anda</h4>
                                <p class="so-card-sub">Lokasi
                                    {{-- {{ $posopname->first()->ambildarisublocation->name ?? 'Tidak diketahui' }}</h4> --}}
                                    {{ Auth::user()->location->name ?? '-' }}</p>
                                {{-- <h4>Detail Item - Form Number: {{ $form_number }}</h4> --}}
 {{-- <p><strong>Lokasi User:</strong> {{ Auth::user()->location->name ?? '-' }}</p> --}}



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
                                </div>
                                <div class="so-note">
                                    <i class="fas fa-magnifying-glass" aria-hidden="true"></i>
                                    <p>Kolom pencarian hanya mencari berdasarkan <strong>SKU</strong>. Untuk mencari nama barang, urutkan kolom Nama barang lalu telusuri per halaman.</p>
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
                    url: '{{ route('getshowitemadmin') }}',
                    type: 'GET',
                    data: {
                       opname_id: "{{ $opname_id }}",
                form_number: "{{ $form_number }}"
                    }
                },
                responsive: true,
                lengthMenu: [
                    [10, 25, 50, 100, -1],
                    [10, 25, 50, 100, "All"]
                ],

                columns: [
                    //                    {
                    //     data: 'opname_item_id',
                    //     name: 'opname_item_id',
                    //     className: 'text-center'
                    // },
                    {
                        data: 'item.code',
                        name: 'item.code',
                        className: 'text-center'
                    },
                    //                    {
                    //     data: 'item.barcode',
                    //     name: 'item.barcode',
                    //     className: 'text-center'
                    // },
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
        });
    </script>
@endpush
