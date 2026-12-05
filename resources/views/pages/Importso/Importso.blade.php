@extends('layouts.app')
@section('title', 'Import hasil opname')
@push('style')
    <link rel="stylesheet" href="{{ asset('library/jqvmap/dist/jqvmap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('library/summernote/dist/summernote-bs4.min.css') }}">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush

{{-- Laravel Excel Failures --}}
@section('main')<div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Import hasil opname dari Excel
                    <small>Lokasi {{ $posopname->location->name }}, sub-lokasi {{ $posopname->ambildarisublocation->name }}. Unggah file hasil hitung untuk mengisi item opname ini sekaligus.</small></h1>
            </div>
            
            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <strong>Import gagal. Perbaiki baris berikut di file Excel lalu unggah lagi:</strong>
                    <ul>
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="section-body">
                <div class="form-container">
                    {{-- <form id="import-create" action="{{ route('Importso.Importso') }}" method="POST" --}}
                    <form id="import-create" action="{{ route('Importso.use', $posopname->opname_id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="file">File Excel (.xlsx)</label>
                            <input type="file" name="file" id="file" accept=".xlsx,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" aria-describedby="file-help" required>
                            <small id="file-help" class="form-text">Pakai format .xlsx dari template di bawah. File .csv bisa gagal dibaca.</small>
                        </div>

                        <div class="form-actions"
                            style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px;">
                            {{-- <a href="javascript:history.back()" class="btn btn-secondary">
    <i class="fas fa-arrow-left" aria-hidden="true"></i> Kembali ke rak opname
</a> --}}
                            <a href="{{ route('pages.showdashboard', ['opname_id' => $posopname->opname_id]) }}"
                                class="btn btn-secondary">
                                <i class="fas fa-arrow-left" aria-hidden="true"></i> Kembali ke rak opname
                            </a>


                            <button id="create-btn" type="submit" class="btn btn-primary">
                                <i class="fas fa-file-import" aria-hidden="true"></i> Import sekarang
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </section>
        <div class="card mt-4">
            <div class="card-header"><h4><span class="fas fa-file-excel" aria-hidden="true"></span> Template Excel</h4><p class="so-card-sub">Unduh template, isi kolomnya, lalu unggah lewat form di atas.</p></div>
            <div class="card-body">
        <ul class="so-file-list">
            @forelse($files as $file)
                <li>
                    <span><i class=\"fas fa-file-excel\" aria-hidden=\"true\"></i> {{ basename($file) }}</span>
                    <a href=\"{{ route('Importso.downloadso', ['filename' => basename($file)]) }}\" class=\"btn btn-sm btn-secondary\"><i class=\"fas fa-download\" aria-hidden=\"true\"></i> Unduh</a>
                </li>
            @empty
                <li><span>Belum ada template di server. Minta file template ke admin sistem.</span></li>
            @endforelse
        </ul>

            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.getElementById('create-btn').addEventListener('click', function(e) {
            e.preventDefault(); // Mencegah pengiriman form langsung
            Swal.fire({
                title: 'Import file ini?',
                text: @json('Isi file akan dimasukkan ke opname ' . $posopname->location->name . '. Pastikan file yang dipilih sudah benar.'),
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, import',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Jika pengguna mengkonfirmasi, submit form
                    document.getElementById('import-create').submit();
                }
            });
        });
    </script>
    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Import berhasil',
                text: @json(session('success')),
            });
        </script>
    @endif

    @if (session('errorr'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Import gagal',
                text: @json(session('errorr')),
            });
        </script>
    @endif
@endpush
