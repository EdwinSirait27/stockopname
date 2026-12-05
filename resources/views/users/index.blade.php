@extends('layouts.app')
@section('title', 'Pengguna')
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
                <h1>Pengguna
                    <small>Siapa saja yang bisa masuk, perannya, dan lokasi yang mereka tangani. Penginput hanya melihat rak di lokasinya sendiri.</small></h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item"><a href="/dashboard">Daftar opname</a></div>
                    <div class="breadcrumb-item">Pengguna</div>
                </div>

            </div>
            <div class="section-body">
                <div class="row">
                    <div class="col-12 col-md-12 col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h4><span class="fas fa-users" aria-hidden="true"></span> Semua pengguna</h4>
                                <div class="card-header-action">
                                    <a href="{{ route('auth-register.auth-register') }}" class="btn btn-primary"><i class="fas fa-user-plus" aria-hidden="true"></i> Tambah pengguna</a>
                                </div>

                            </div>
                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show d-flex justify-content-between align-items-center"
                                    role="alert">
                                    <div>{{ session('success') }}</div>
                                    <button type="button" class="btn btn-sm btn-light border-0 ms-2" data-bs-dismiss="alert" data-dismiss="alert" aria-label="Tutup pesan"><i class="fas fa-xmark" aria-hidden="true"></i></button>
                                </div>
                            @endif
                            @if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show d-flex justify-content-between align-items-center" role="alert">
        <div>{{ session('error') }}</div>
        <button type="button" class="btn btn-sm btn-light border-0 ms-2" data-bs-dismiss="alert" data-dismiss="alert" aria-label="Tutup pesan"><i class="fas fa-xmark" aria-hidden="true"></i></button>
    </div>
@endif






                            <div class="card-body">
                                <p class="so-scroll-hint"><i class="fas fa-arrows-left-right" aria-hidden="true"></i> Geser tabel ke samping untuk melihat semua kolom.</p>
                                <div class="table-responsive">
                                    <table class="table-sm table so-table-sticky-action" id="users-table">
                                        <thead>
                                            <tr>
                                                <th scope="col">No</th>
                                                <th scope="col" class="text-center">ID</th>
                                                <th scope="col" class="text-center">Username</th>
                                                <th scope="col" class="text-center">Nama</th>
                                                <th scope="col" class="text-center">Lokasi</th>
                                                <th scope="col" class="text-center">Peran</th>
                                                <th scope="col" class="text-center">Aksi</th>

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
                    url: '{{ route('users.users') }}',
                    type: 'GET'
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
                        data: 'id',
                        name: 'id',
                        className: 'text-center'

                    },
                    {
                        data: 'username',
                        name: 'username',
                        className: 'text-center'

                    },
                    {
                        data: 'name',
                        name: 'name',
                        className: 'text-center'
                    },
                    {
                        data: 'location_name',
                        name: 'location_name',
                        className: 'text-center'
                    },

                  
                    {
                        data: 'roles',
                        name: 'roles',
                        className: 'text-center'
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
        });
    </script>
@endpush
