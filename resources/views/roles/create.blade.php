@extends('layouts.app')
@section('title', 'Tambah peran')
@push('style')
  <link rel="stylesheet" href="{{ asset('library/summernote/dist/summernote-bs4.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <!-- Section Header -->
            <div class="section-header">
                <h1>Tambah peran
                    <small>Beri nama peran lalu centang hak akses yang boleh dipakai pemegang peran ini.</small></h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item"><a href="{{ route('roles.index') }}">Peran</a></div>
                    <div class="breadcrumb-item">Tambah</div>
                </div>
            </div>

            <!-- Section Body -->
            <div class="section-body">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4><span class="fas fa-user-shield" aria-hidden="true"></span> Peran baru</h4>
                            </div>

                            <div class="card-body">
                                <form  method="POST" action="{{ route('roles.store') }}">
                                    @csrf

                                    <!-- Role Name Input -->
                                    <div class="form-group row mb-3">
                                        <label for="name" class="col-md-2 col-form-label">Nama peran</label>
                                        <div class="col-md-10">
                                            <input id="name" type="text"
                                                class="form-control @error('name') is-invalid @enderror" name="name"
                                                value="{{ old('name') }}" required autofocus
                                                placeholder="Contoh: Supervisor" aria-describedby="role-name-help">
                                            <small id="role-name-help" class="form-text">Huruf, angka, garis bawah, dan tanda hubung saja.</small>

                                            @error('name')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>


                                    {{-- <div class="form-group row mb-3">
                                        <label class="col-md-2 col-form-label">Permissions</label>
                                        <div class="col-md-10">
                                            @foreach ($permissions as $permission)
                                                <div class="col-md-3">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            name="permissions[]" id="permission-{{ $permission->id }}"
                                                            value="{{ $permission->id }}" 
                                                            {{ in_array($permission->id, old('permissions', [])) ? 'checked' : '' }}>
                                                        <label class="form-check-label"
                                                            for="permission-{{ $permission->id }}">
                                                            {{ $permission->name }}
                                                        </label>
                                                    </div>
                                                </div>
                                            @endforeach

                                            @error('permissions')
                                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div> --}}
                                    <p class="col-form-label mb-2">Hak akses untuk peran ini</p>
                                    <div class="row">
    @foreach ($permissions as $permission)
        <div class="col-md-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox"
                    name="permissions[]" id="permission-{{ $permission->id }}"
                    value="{{ $permission->id }}"
                    {{ in_array($permission->id, old('permissions', [])) ? 'checked' : '' }}>
                <label class="form-check-label" for="permission-{{ $permission->id }}">
                    {{ $permission->name }}
                </label>
            </div>
        </div>
    @endforeach
</div>

                                    <!-- Form Buttons -->
                                    <div class="form-group row mb-0">
                                        <div class="col-md-10 offset-md-2">
                                            <button type="submit"  class="btn btn-primary">
                                                <i class="fas fa-floppy-disk" aria-hidden="true"></i> Simpan peran
                                            </button>
                                            <a href="{{ route('roles.index') }}" class="btn btn-secondary">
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