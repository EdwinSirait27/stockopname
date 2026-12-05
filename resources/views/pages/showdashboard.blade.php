@extends('layouts.app')
@section('title', 'Rak opname')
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
                    <h1>Rak opname di {{ $posopname->first()->ambildarisublocation->location->name ?? 'lokasi tidak diketahui' }}
                        @role('Bos')
                        <small>Pantau hitungan setiap rak, cetak lembar rak yang sudah selesai, lalu setujui hasilnya.</small>
                        @else
                        <small>Pantau hitungan setiap rak dan lihat item yang sudah di-scan penginput.</small>
                        @endrole
                    </h1>
                @endif


                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item"><a href="{{ route('dashboard') }}">Daftar opname</a></div>
                    <div class="breadcrumb-item">Rak opname</div>
                </div>
            </div>
            <div class="section-body">
                <div class="row">
                    <div class="col-12 col-md-12 col-lg-12">
                        <div class="card">
                            <div class="card-header">

                                @if ($posopname->isNotEmpty())
                                    <h4><span class="fas fa-warehouse" aria-hidden="true"></span> Sub-lokasi: {{ $posopname->first()->ambildarisublocation->name ?? 'tidak diketahui' }}</h4>
                                @endif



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
                                    <table class="table-sm table so-table-sticky-action" id="users-table">
                                        <thead>
                                            <tr>
                                                <th scope="col" class="text-center">Kode rak</th>
                                                <th scope="col" class="text-center">Lokasi</th>
                                                <th scope="col" class="text-center">Sub-lokasi</th>
                                                <th scope="col" class="text-center">Status</th>
                                                <th scope="col" class="text-center">Penginput</th>
                                                <th scope="col" class="text-center">Tanggal</th>
                                                <th scope="col" class="text-center">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                    </table>
                                </div>
                                <div class="so-note">
                                    <i class="fas fa-circle-info" aria-hidden="true"></i>
                                    <p>Urutan status rak: <strong>Draft</strong>, <strong>Sedang dihitung</strong>, <strong>Minta cetak</strong>, <strong>Sudah dicetak</strong>, lalu <strong>Disetujui</strong>. @role('Bos')Tombol <strong>Cetak</strong> aktif setelah penginput menekan Minta cetak. @endrole Tabel ini memuat ulang sendiri setiap 5 detik.</p>
                                </div>
                                <div class="action-buttons so-actions">
    <button 
        type="button" 
        onclick="window.location='{{ route('dashboard') }}'" 
        class="btn btn-secondary"
    >
        <i class="fas fa-arrow-left" aria-hidden="true"></i> Kembali ke daftar
    </button>

    {{-- Import dan approve hanya untuk Bos --}}
    @role('Bos')
    <a 
        href="{{ route('importso.use', $opname_id) }}" 
        class="btn btn-secondary"
    >
        <i class="fas fa-file-import" aria-hidden="true"></i> Import hasil dari Excel
    </a>
    <form id="approved"
        action="{{ route('opname.approveAll', $opname_id) }}" 
        method="POST">
        @csrf
        <button type="submit" id="approved-button" class="btn btn-primary">
            <i class="fas fa-check-double" aria-hidden="true"></i> Setujui semua rak yang sudah dicetak
        </button>
    </form>
    @endrole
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        jQuery(document).ready(function($) {
            var table = $('#users-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{ route('posopnamesublocations.posopnamesublocations') }}',
                    type: 'GET',
                    data: function(d) {
                        d.opname_id = '{{ $opname_id }}';
                    }
                },
                responsive: true,
                lengthMenu: [
                    [10, 25, 50, 100, -1],
                    [10, 25, 50, 100, "All"]
                ],

                columns: [
                    // {
                    //     data: 'opname_sub_location_id',
                    //     name: 'opname_sub_location_id',
                    //       orderable: false,
                    //     searchable: false,
                    //     className: 'text-center'
                    // },
                    {
                        data: 'form_number',
                        name: 'form_number',

                        className: 'text-center'
                    },
                    {
                        data: 'opname.location.name',
                        name: 'opname.location.name',
                        orderable: false,
                        searchable: false,
                        className: 'text-center'
                    },
                    {
                        data: 'sublocation.name',
                        name: 'sublocation.name',
                        orderable: false,
                        searchable: false,
                        className: 'text-center'
                    },
                    {
                        data: 'status',
                        name: 'status',
                        render: SO.statusRender,
                        className: 'text-center'
                    },
                    // {
                    //     data: 'users.name',
                    //     name: 'users.name',
                    //     orderable: false,
                    //     searchable: false,

                    //     className: 'text-center'
                    // },
                    {
                        data: null, // ambil semua supaya bisa cek relasi
                        name: 'oxy.full_name', // tetap set name untuk sorting/search server-side
                        orderable: false,
                        searchable: false,
                        className: 'text-center',
                        render: function(data, type, row) {
                            if (row.oxy && row.oxy.full_name) {
                                return row.oxy.full_name;
                            } else if (row.users && row.users.name) {
                                return row.users.name;
                            } else {
                                return '-';
                            }
                        }
                    },
                    {
                        data: 'date',
                        name: 'date',
                        className: 'text-center text-nowrap'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        className: 'text-center'
                    }
                ],
            });
            setInterval(function() {
                table.ajax.reload(null, false); // false = biar tetap di halaman yang sama
            }, 5000);
        });
    </script>
    <script>
         document.getElementById('approved-button')?.addEventListener('click', function(e) {
            e.preventDefault(); // Mencegah pengiriman form langsung
            Swal.fire({
                title: 'Setujui semua rak yang sudah dicetak?',
                text: "Setiap rak berstatus Sudah dicetak akan berubah menjadi Disetujui. Rak dengan status lain tidak berubah.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, setujui',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Jika pengguna mengkonfirmasi, submit form
                    document.getElementById('approved').submit();
                }
            });
        });
          @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: @json(session('success')),
            });
        @endif
    </script>
@endpush
