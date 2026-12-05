{{-- @extends('layouts.app')

@section('title', 'Data stok')

@push('style')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Data stok per database
                    <small>Pilih sumber data untuk melihat saldo barang, lalu import saldo cabang yang dipilih ke database utama.</small></h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item"><a href="/dashboard">Daftar opname</a></div>
                    <div class="breadcrumb-item">Data stok</div>
                </div>
            </div>

            <div class="section-body">
                <div class="card">
                    <div class="card-header">
                        <h4><span class="fas fa-database" aria-hidden="true"></span> Sumber data</h4>
                    </div>
                    @if (session('success'))
                        <div class="alert alert-success" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="card-body">
                        <form action="{{ route('DB.index') }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label for="db">Database</label>
                                <select class="form-control" name="db" id="db">
                                    <option value="mysql"
                                        {{ old('db', request('db', $db_yang_dipakai)) == 'mysql' ? 'selected' : '' }}>
                                        Database utama</option>
                                    <option value="mysql2"
                                        {{ old('db', request('db', $db_yang_dipakai)) == 'mysql2' ? 'selected' : '' }}>
                                        se002</option>

                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary mt-2">Tampilkan Data</button>
                        </form>
                    </div>
                </div>
                @isset($koneksi)
                    <input type="hidden" id="db_koneksi" value="{{ $koneksi }}">
                    <div class="card mt-4">

                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4 class="mb-0"><span class="fas fa-boxes-stacked" aria-hidden="true"></span> Saldo dari database <strong>{{ $db_yang_dipakai }}</strong></h4>

                            <form action="{{ route('stock.import') }}" method="POST" class="mb-0 d-flex align-items-center">


                                @csrf

                                <div class="form-group mb-0 me-3">
                                    <label for="bo_id" class="me-2 mb-0">Choose Branch</label>
                                    <select name="bo_id" id="bo_id" class="form-control" required
                                        style="min-width: 200px;">
                                        <option value="" disabled selected>Pilih cabang</option>
                                        @foreach ($branch as $item)
                                            <option value="{{ $item->id }}">{{ $item->BO }}</option>
                                        @endforeach
                                    </select>
                                </div>


                        </div>

                        <div class="card-body table-responsive">
                            <table id="datatable-mstock" class="table table-bordered table-striped w-100">
                                <thead>
                                    <tr>
                                        <th>BARA</th>
                                        <th>BARA2</th>
                                        <th>NAMA</th>
                                        <th>AVER</th>
                                        <th>SATUAN</th>
                                        <th>AWAL</th>
                                        <th>MASUK</th>
                                        <th>KELUAR</th>
                                        <th>SALDO</th>
                                        <th>CABANG</th>

                                    </tr>
                                </thead>
                            </table>
                            <input type="hidden" name="db" value="{{ $koneksi }}">
                            <button type="submit" class="btn btn-primary">Import to DB Main (mysql)</button>
                            </form>
                        </div>
                    </div>
                @endisset
            </div>
        </section>
    </div>

@endsection

@push('scripts')
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            let db = $('#db_koneksi').val();
            if (db) {
                $('#datatable-mstock').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: {
                        url: '{{ route('DB.index') }}',
                        data: {
                            db: db
                        }
                    },

                    columns: [{
                            data: 'BARA',
                            name: 'BARA'
                        },
                        {
                            data: 'BARA2',
                            name: 'BARA2'
                        },
                        {
                            data: 'NAMA',
                            name: 'NAMA'
                        },
                        {
                            data: 'AVER',
                            name: 'AVER'
                        },
                        {
                            data: 'SATUAN',
                            name: 'SATUAN'
                        },
                        {
                            data: 'AWAL',
                            name: 'AWAL'
                        },
                        {
                            data: 'MASUK',
                            name: 'MASUK'
                        },
                        {
                            data: 'KELUAR',
                            name: 'KELUAR'
                        },
                        {
                            data: 'SALDO',
                            name: 'SALDO',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'CABANG',
                            name: 'CABANG',
                            orderable: false,
                            searchable: false
                        },

                    ]
                });
            }
        });
    </script>
@endpush --}}
@extends('layouts.app')

@section('title', 'Pilih dan Tampilkan Database')

@push('style')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Data stok per database
                    <small>Pilih sumber data untuk melihat saldo barang, lalu import saldo cabang yang dipilih ke database utama.</small></h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item"><a href="/dashboard">Daftar opname</a></div>
                    <div class="breadcrumb-item">Data stok</div>
                </div>
            </div>

            <div class="section-body">
                <div class="card">
                    <div class="card-header">
                        <h4><span class="fas fa-database" aria-hidden="true"></span> Sumber data</h4>
                    </div>
                    @if (session('success'))
                        <div class="alert alert-success" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="card-body">
                        <form action="{{ route('DB.index') }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label for="db">Database</label>
                                <select class="form-control" name="db" id="db">
                                    <option value="mysql"
                                        {{ old('db', request('db', $db_yang_dipakai)) == 'mysql' ? 'selected' : '' }}>
                                        Database utama
                                    </option>
                                    <option value="mysql2"
                                        {{ old('db', request('db', $db_yang_dipakai)) == 'mysql2' ? 'selected' : '' }}>
                                        se002
                                    </option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary mt-3"><i class="fas fa-table" aria-hidden="true"></i> Tampilkan data</button>
                        </form>
                    </div>
                </div>
                @livewire('import-progress')
                @isset($koneksi)
                    <input type="hidden" id="db_koneksi" value="{{ $koneksi }}">

                    <div class="card mt-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4 class="mb-0">
                                <span class="fas fa-boxes-stacked" aria-hidden="true"></span> Saldo dari database <strong>{{ $db_yang_dipakai }}</strong>
                            </h4>
                            <form action="{{ route('stock.import') }}" method="POST" class="d-flex align-items-center mb-0">
                                @csrf
                                <div class="form-group mb-0 me-3" style="min-width: 250px;">
                                    <label for="bo_id" class="form-label mb-1">Cabang tujuan import</label>
                                    <select name="bo_id" id="bo_id" class="form-control" required>
                                        <option value="" disabled selected>Pilih cabang</option>
                                        @foreach ($branch as $item)
                                            <option value="{{ $item->id }}">{{ $item->BO }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <input type="hidden" name="db" value="{{ $koneksi }}">
                                <button type="submit" class="btn btn-primary align-self-end"><i class="fas fa-file-import" aria-hidden="true"></i> Import ke database utama</button>
                            </form>
                        </div>

                        <div class="card-body table-responsive">
                            <table id="datatable-mstock" class="table table-bordered table-striped w-100">
                                <thead>
                                    <tr>
                                        <th>BARA</th>
                                        <th>BARA2</th>
                                        <th>NAMA</th>
                                        <th>AVER</th>
                                        <th>SATUAN</th>
                                        <th>AWAL</th>
                                        <th>MASUK</th>
                                        <th>KELUAR</th>
                                        <th>SALDO</th>
                                        <th>CABANG</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                @endisset
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            let db = $('#db_koneksi').val();
            if (db) {
                $('#datatable-mstock').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: {
                        url: '{{ route('DB.index') }}',
                        data: {
                            db: db
                        }
                    },
                    columns: [{
                            data: 'BARA',
                            name: 'BARA'
                        },
                        {
                            data: 'BARA2',
                            name: 'BARA2'
                        },
                        {
                            data: 'NAMA',
                            name: 'NAMA'
                        },
                        {
                            data: 'AVER',
                            name: 'AVER'
                        },
                        {
                            data: 'SATUAN',
                            name: 'SATUAN'
                        },
                        {
                            data: 'AWAL',
                            name: 'AWAL'
                        },
                        {
                            data: 'MASUK',
                            name: 'MASUK'
                        },
                        {
                            data: 'KELUAR',
                            name: 'KELUAR'
                        },
                        {
                            data: 'SALDO',
                            name: 'SALDO',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'CABANG',
                            name: 'CABANG',
                            orderable: false,
                            searchable: false
                        }
                    ]
                });
            }
        });

     
    </script>
@endpush
