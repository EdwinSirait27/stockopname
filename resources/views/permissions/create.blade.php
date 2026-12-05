@extends('layouts.app')

@section('title', 'Tambah hak akses')

@push('style')
  <link rel="stylesheet" href="{{ asset('library/summernote/dist/summernote-bs4.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
@endpush
@section('main')
<div class="main-content">
    <section class="section">
        <!-- Section Header -->
        <div class="section-header">
            <h1>Tambah hak akses
                <small>Nama hak akses harus sama persis dengan yang diperiksa di kode aplikasi.</small></h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item"><a href="{{ route('permissions.index') }}">Hak akses</a></div>
                <div class="breadcrumb-item">Tambah</div>
            </div>
        </div>

        <!-- Section Body -->
        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4><span class="fas fa-key" aria-hidden="true"></span> Hak akses baru</h4>
                        </div>
                        <div class="card-body pt-4 p-3">
                            @if(session('error'))
                            <div class="alert alert-danger" role="alert">
                                <strong>Hak akses belum tersimpan.</strong><br>
                                {{ session('error') }}
                        
                                @if(session('error_details'))
                                    <br><small>{{ session('error_details') }}</small>
                                @endif
                            </div>
                        @endif
                        
                        <div class="card-body">
                            <form  method="POST" action="{{ route('permissions.store') }}">
                                @csrf
                                
                                <!-- Role Name Input -->
                                <div class="form-group row mb-3">
                                    <label for="name" class="col-md-2 col-form-label">Nama hak akses</label>
                                    <div class="col-md-10">
                                        <input id="name" type="text" 
                                               class="form-control @error('name') is-invalid @enderror" 
                                               name="name" value="{{ old('name') }}" 
                                               required autofocus
                                               placeholder="Contoh: approve-opname">
                                        
                                        @error('name')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>  
                                <!-- Form Buttons -->
                                <div class="form-group row mb-0">
                                    <div class="col-md-10 offset-md-2">
                                        <button id="create-btn" type="submit" class="btn btn-primary">
                                            <i class="fas fa-floppy-disk" aria-hidden="true"></i> Simpan hak akses
                                        </button>
                                        <a href="{{ route('permissions.index') }}" class="btn btn-secondary">
                                            <i class="fas fa-xmark" aria-hidden="true"></i> Batal
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
@push('scripts')
    <!-- JS Libraies -->
    <script src="{{ asset('node_modules/bootstrap-tagsinput/dist/bootstrap-tagsinput.min.js') }}"></script>
@endpush