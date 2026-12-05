@extends('layouts.app')
@section('title', 'Saldo stok')
{{-- @push('style')
    <style>
        .text-center {
            text-align: center;
        }
    </style>
@endpush --}}
@push('style')
@endpush
@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Saldo stok saat ini
                    <small>Saldo barang yang sudah diimport ke database utama, per cabang. Saldo merah berarti minus.</small></h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item"><a href="/dashboard">Daftar opname</a></div>
                    <div class="breadcrumb-item">Saldo stok</div>
                </div>

            </div>
            <div class="section-body">
                <div class="row">
                    <div class="col-12 col-md-12 col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h4><span class="fas fa-boxes-stacked" aria-hidden="true"></span> Saldo per barang</h4>

                              <label for="filter-cabang" class="visually-hidden">Saring cabang</label>
                              <select id="filter-cabang" class="form-control" style="width: 220px;">
    <option value="">Semua cabang</option>
    @foreach ($listCabang as $CABANG)
        <option value="{{ $CABANG->CABANG }}">{{ $CABANG->CABANG }}</option>
    @endforeach
</select>


                            </div>
                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show d-flex justify-content-between align-items-center"
                                    role="alert">
                                    <div>{{ session('success') }}</div>
                                    <button type="button" class="btn btn-sm btn-light border-0 ms-2" data-bs-dismiss="alert" data-dismiss="alert" aria-label="Tutup pesan"><i class="fas fa-xmark" aria-hidden="true"></i></button>
                                </div>
                            @endif




                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table-sm table" id="users-table">
                                        <thead>
                                            <tr>
                                                <th scope="col">No</th>
                                                <th scope="col" class="text-center">BARA</th>
                                                <th scope="col" class="text-center">BARA2</th>
                                                <th scope="col" class="text-center">NAMA</th>
                                                <th scope="col" class="text-center">AVER</th>
                                                <th scope="col" class="text-center">AWAL</th>
                                                <th scope="col" class="text-center">MASUK</th>
                                                <th scope="col" class="text-center">KELUAR</th>
                                                <th scope="col" class="text-center">SATUAN</th>
                                                <th scope="col" class="text-center">SALDO</th>
                                                <th scope="col" class="text-center">CABANG</th>
                                                
                                            </tr>
                                        </thead>
                                        <tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
{{-- 
@push('scripts')
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        jQuery(document).ready(function($) {
            var table = $('#users-table').DataTable({
                processing: true,
                serverSide: true,
                // scrollX: true,
                ajax: {
                    url: '{{ route('currentdb.currentdb') }}',
                data: function(d) {
                    d.CABANG = $('#filter-cabang').val(); // kirim nama CABANG ke backend
                }
            },
                responsive: true,
                lengthMenu: [
                    [10, 25, 50, 100, -1],
                    [10, 25, 50, 100, "All"]
                ],

                columns: [{
                        data: null,
                        name: 'rownum',
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        },
                        orderable: false,
                        searchable: false
                    },

                   {
                            data: 'BARA',
                            name: 'BARA',
                            className: 'text-center'
                        },
                        {
                            data: 'BARA2',
                            name: 'BARA2',
                            className: 'text-center'

                        },
                        {
                            data: 'NAMA',
                            name: 'NAMA',
                            className: 'text-center'

                        },
                        {
                            data: 'AVER',
                            name: 'AVER',
                            className: 'text-center'

                        },
                        {
                            data: 'SATUAN',
                            name: 'SATUAN',
                            className: 'text-center'

                        },
                        {
                            data: 'AWAL',
                            name: 'AWAL',
                            className: 'text-center'

                        },
                        {
                            data: 'MASUK',
                            name: 'MASUK',
                            className: 'text-center'

                        },
                        {
                            data: 'KELUAR',
                            name: 'KELUAR',
                            className: 'text-center'

                        },
                        {
                            data: 'SALDO',
                            name: 'SALDO',
                            className: 'text-center',

                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'CABANG',
                            name: 'CABANG',
                            className: 'text-center'

                         
                        }


                ],
            });
              $('#filter-cabang').on('change', function() {
            table.draw();
        });
        });
    </script>
@endpush --}}
{{-- @push('scripts')
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/scroller/2.2.0/js/dataTables.scroller.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        jQuery(document).ready(function($) {
            var table = $('#users-table').DataTable({
                processing: true,
                serverSide: true,
                
                // Optimasi untuk data besar
                deferRender: true,      // Render hanya baris yang terlihat
                scroller: true,         // Virtual scrolling
                scrollY: '60vh',        // Tinggi scroll area
                scrollCollapse: true,   // Collapse jika data sedikit
                
                // Paging configuration
                pageLength: 50,         // Kurangi default page length
                lengthMenu: [
                    [25, 50, 100, 200],
                    [25, 50, 100, 200]
                ],
                
                // AJAX configuration
                ajax: {
                    url: '{{ route('currentdb.currentdb') }}',
                    data: function(d) {
                        d.CABANG = $('#filter-cabang').val();
                    },
                    // Tambahkan error handling
                    error: function(xhr, error, code) {
                        console.log('Error:', error);
                        $('#users-table_processing').hide();
                        $('#users-table tbody').html('<tr><td colspan="11" class="dataTables_empty so-table-error">Data gagal dimuat. Muat ulang halaman, atau hubungi admin jika terus terjadi.</td></tr>');
                    }
                },
                
                // UI Optimizations
                dom: '<"row"<"col-sm-6"l><"col-sm-6"f>>' +
                     '<"row"<"col-sm-12"tr>>' +
                     '<"row"<"col-sm-5"i><"col-sm-7"p>>',
                
                // Search dengan debounce
                searchDelay: 500,       // Delay 500ms sebelum search
                
                // Column definitions
                columns: [
                    {
                        data: null,
                        name: 'rownum',
                        title: 'No',
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        },
                        orderable: false,
                        searchable: false,
                        width: '50px',
                        className: 'text-center'
                    },
                    {
                        data: 'BARA',
                        name: 'BARA',
                        className: 'text-center',
                        width: '100px'
                    },
                    {
                        data: 'BARA2',
                        name: 'BARA2',
                        className: 'text-center',
                        width: '100px'
                    },
                    {
                        data: 'NAMA',
                        name: 'NAMA',
                        className: 'text-center',
                        width: '200px'
                    },
                    {
                        data: 'AVER',
                        name: 'AVER',
                        className: 'text-center',
                        render: function(data) {
                            return data ? parseFloat(data).toLocaleString('id-ID', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            }) : '0.00';
                        }
                    },
                    {
                        data: 'SATUAN',
                        name: 'SATUAN',
                        className: 'text-center',
                        width: '80px'
                    },
                    {
                        data: 'AWAL',
                        name: 'AWAL',
                        className: 'text-center',
                        render: function(data) {
                            return data ? parseFloat(data).toLocaleString('id-ID') : '0';
                        }
                    },
                    {
                        data: 'MASUK',
                        name: 'MASUK',
                        className: 'text-center',
                        render: function(data) {
                            return data ? parseFloat(data).toLocaleString('id-ID') : '0';
                        }
                    },
                    {
                        data: 'KELUAR',
                        name: 'KELUAR',
                        className: 'text-center',
                        render: function(data) {
                            return data ? parseFloat(data).toLocaleString('id-ID') : '0';
                        }
                    },
                    {
                        data: 'SALDO',
                        name: 'SALDO',
                        className: 'text-center font-weight-bold',
                        orderable: false,
                        searchable: false,
                        render: function(data) {
                            var saldo = parseFloat(data) || 0;
                            var formatted = saldo.toLocaleString('id-ID');
                            var color = saldo < 0 ? 'text-danger' : 'text-success';
                            return '<span class="' + color + '">' + formatted + '</span>';
                        }
                    },
                    {
                        data: 'CABANG',
                        name: 'CABANG',
                        className: 'text-center',
                        width: '100px'
                    }
                ],
                
                // Language settings
                language: {
                    processing: '<div class="d-flex justify-content-center">' +
                               '<div class="spinner-border" role="status">' +
                               '<span class="sr-only">Loading...</span>' +
                               '</div>' +
                               '</div>',
                    lengthMenu: "Tampilkan _MENU_ data per halaman",
                    zeroRecords: "Data tidak ditemukan",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
                    infoFiltered: "(difilter dari _MAX_ total data)",
                    search: "Search:",
                    // paginate: {
                    //     first: "Pertama",
                    //     last: "Terakhir",
                    //     next: "Selanjutnya",
                    //     previous: "Sebelumnya"
                    // }
                },
                
                // Event handlers
                initComplete: function() {
                    console.log('DataTable initialized successfully');
                },
                
                drawCallback: function(settings) {
                    // Optional: Add any custom styling after each draw
                    console.log('Table redrawn with', settings.fnRecordsDisplay(), 'records');
                }
            });

            // Filter handler dengan debounce
            var filterTimeout;
            $('#filter-cabang').on('change', function() {
                clearTimeout(filterTimeout);
                filterTimeout = setTimeout(function() {
                    table.draw();
                }, 300);
            });
            
            // Optional: Export functionality
            
            // Optional: Refresh data
            $('#refresh-data').on('click', function() {
                table.ajax.reload(null, false); // false = stay on current page
            });
        });
    </script>
@endpush --}}
@push('scripts')
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/scroller/2.2.0/js/dataTables.scroller.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


    <script>
        jQuery(document).ready(function($) {
            var table = $('#users-table').DataTable({
                processing: true,
                serverSide: true,
                
                // Optimasi untuk data besar
                deferRender: true,
                scroller: false,        // Disable virtual scrolling untuk pagination
                scrollY: false,         // Disable scroll untuk pagination
                scrollCollapse: true,
                
                // Enhanced Paging configuration
                paging: true,           // Enable pagination
                pageLength: 25,         // Default page length
                lengthMenu: [
                    [10, 25, 50, 100, 200, 500],
                    [10, 25, 50, 100, 200, 500]
                ],
                
                // Pagination type - dapat diubah sesuai kebutuhan
                pagingType: "full_numbers", // Options: simple, simple_numbers, full, full_numbers
                
                // AJAX configuration
                ajax: {
                    url: '{{ route('currentdb.currentdb') }}',
                    data: function(d) {
                        d.CABANG = $('#filter-cabang').val();
                    },
                    error: function(xhr, error, code) {
                        console.log('Error:', error);
                        $('#users-table_processing').hide();
                        $('#users-table tbody').html('<tr><td colspan="11" class="dataTables_empty so-table-error">Data gagal dimuat. Muat ulang halaman, atau hubungi admin jika terus terjadi.</td></tr>');
                    }
                },
                
                // Enhanced UI configuration
                dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
                     '<"row"<"col-sm-12"tr>>' +
                     '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>' +
                     '<"row"<"col-sm-12"<"pagination-controls">>>',
                
                // Search dengan debounce
                searchDelay: 500,
                
                // Column definitions
                columns: [
                    {
                        data: null,
                        name: 'rownum',
                        title: 'No',
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        },
                        orderable: false,
                        searchable: false,
                        width: '50px',
                        className: 'text-center'
                    },
                    {
                        data: 'BARA',
                        name: 'BARA',
                        className: 'text-center',
                        width: '100px'
                    },
                    {
                        data: 'BARA2',
                        name: 'BARA2',
                        className: 'text-center',
                        width: '100px'
                    },
                    {
                        data: 'NAMA',
                        name: 'NAMA',
                        className: 'text-center',
                        width: '200px'
                    },
                    {
                        data: 'AVER',
                        name: 'AVER',
                        className: 'text-center',
                        render: function(data) {
                            return data ? parseFloat(data).toLocaleString('id-ID', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            }) : '0.00';
                        }
                    },
                    {
                        data: 'SATUAN',
                        name: 'SATUAN',
                        className: 'text-center',
                        width: '80px'
                    },
                    {
                        data: 'AWAL',
                        name: 'AWAL',
                        className: 'text-center',
                        render: function(data) {
                            return data ? parseFloat(data).toLocaleString('id-ID') : '0';
                        }
                    },
                    {
                        data: 'MASUK',
                        name: 'MASUK',
                        className: 'text-center',
                        render: function(data) {
                            return data ? parseFloat(data).toLocaleString('id-ID') : '0';
                        }
                    },
                    {
                        data: 'KELUAR',
                        name: 'KELUAR',
                        className: 'text-center',
                        render: function(data) {
                            return data ? parseFloat(data).toLocaleString('id-ID') : '0';
                        }
                    },
                    {
                        data: 'SALDO',
                        name: 'SALDO',
                        className: 'text-center font-weight-bold',
                        orderable: false,
                        searchable: false,
                        render: function(data) {
                            var saldo = parseFloat(data) || 0;
                            var formatted = saldo.toLocaleString('id-ID');
                            var color = saldo < 0 ? 'text-danger' : 'text-success';
                            return '<span class="' + color + '">' + formatted + '</span>';
                        }
                    },
                    {
                        data: 'CABANG',
                        name: 'CABANG',
                        className: 'text-center',
                        width: '100px'
                    }
                ],
                
                // Enhanced Language settings
                language: {
                    zeroRecords: "Tidak ada barang yang cocok dengan pencarian atau cabang ini.",
                    paginate: {
                        first: "Awal",
                        last: "Akhir",
                        next: "Berikutnya",
                        previous: "Sebelumnya"
                    }
                },
                
                // Event handlers
                initComplete: function() {
                    console.log('DataTable initialized successfully');
                    
                    // Add custom pagination controls
                    addCustomPaginationControls(this);
                },
                
                drawCallback: function(settings) {
                    console.log('Table redrawn with', settings.fnRecordsDisplay(), 'records');
                    
                    // Update custom controls
                    updateCustomControls(this);
                }
            });

            // Filter handler dengan debounce
            var filterTimeout;
            $('#filter-cabang').on('change', function() {
                clearTimeout(filterTimeout);
                filterTimeout = setTimeout(function() {
                    table.draw();
                }, 300);
            });
            
            // Refresh data
            $('#refresh-data').on('click', function() {
                table.ajax.reload(null, false);
            });
            
            // Function to add custom pagination controls
            function addCustomPaginationControls(tableApi) {
                var paginationControls = $('.pagination-controls');
                
                // Quick page size buttons
                // var pageSizeControls = $('<div class="page-size-controls">' +
                //     '<span style="margin-right: 10px;">Quick:</span>' +
                //     '<button class="page-size-btn" data-size="25">25</button>' +
                //     '<button class="page-size-btn" data-size="50">50</button>' +
                //     '<button class="page-size-btn" data-size="100">100</button>' +
                //     '<button class="page-size-btn" data-size="200">200</button>' +
                //     '</div>');
                
                // // Page jump controls
                // var pageJumpControls = $('<div class="page-jump">' +
                //     '<span>To the page:</span>' +
                //     '<input type="number" id="page-jump-input" min="1" placeholder="1">' +
                //     '<button id="page-jump-btn">Go</button>' +
                //     '</div>');
                
                // paginationControls.append(pageSizeControls).append(pageJumpControls);
                
                // Page size button handlers
                $('.page-size-btn').on('click', function() {
                    var size = $(this).data('size');
                    table.page.len(size).draw();
                    
                    $('.page-size-btn').removeClass('active');
                    $(this).addClass('active');
                });
                
                // Page jump handler
                $('#page-jump-btn').on('click', function() {
                    var pageNum = parseInt($('#page-jump-input').val());
                    var maxPage = table.page.info().pages;
                    
                    if (pageNum && pageNum >= 1 && pageNum <= maxPage) {
                        table.page(pageNum - 1).draw('page');
                    } else {
                        alert('Halaman tidak valid. Masukkan nomor halaman antara 1 dan ' + maxPage);
                    }
                });
                
                // Enter key handler for page jump
                $('#page-jump-input').on('keypress', function(e) {
                    if (e.which == 13) {
                        $('#page-jump-btn').click();
                    }
                });
            }
            
            // Function to update custom controls
            function updateCustomControls(tableApi) {
                var info = table.page.info();
                var currentLength = table.page.len();
                
                // Update active page size button
                $('.page-size-btn').removeClass('active');
                $('.page-size-btn[data-size="' + currentLength + '"]').addClass('active');
                
                // Update page jump input max attribute
                $('#page-jump-input').attr('max', info.pages);
                $('#page-jump-input').attr('placeholder', (info.page + 1));
            }
            
            // Keyboard shortcuts for pagination
            $(document).on('keydown', function(e) {
                // Only if no input is focused
                if (!$('input, textarea, select').is(':focus')) {
                    switch(e.which) {
                        case 37: // Left arrow - Previous page
                            if (e.ctrlKey) {
                                e.preventDefault();
                                table.page('previous').draw('page');
                            }
                            break;
                        case 39: // Right arrow - Next page
                            if (e.ctrlKey) {
                                e.preventDefault();
                                table.page('next').draw('page');
                            }
                            break;
                        case 36: // Home - First page
                            if (e.ctrlKey) {
                                e.preventDefault();
                                table.page('first').draw('page');
                            }
                            break;
                        case 35: // End - Last page
                            if (e.ctrlKey) {
                                e.preventDefault();
                                table.page('last').draw('page');
                            }
                            break;
                    }
                }
            });
        });
    </script>
@endpush