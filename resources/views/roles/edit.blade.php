@extends('layouts.app')

@section('title', 'Ubah peran')
@push('style')
    <link rel="stylesheet" href="{{ asset('library/summernote/dist/summernote-bs4.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Ubah hak akses peran
                    <small>Centang hak akses yang boleh dipakai peran ini. Nama peran tidak bisa diubah karena dipakai oleh aplikasi.</small></h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item"><a href="{{ route('roles.index') }}">Peran</a></div>
                    <div class="breadcrumb-item">Ubah</div>
                </div>
            </div>

            <div class="section-body">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4><span class="fas fa-user-shield" aria-hidden="true"></span> Peran {{ $role->name }}</h4>
                            </div>
                            <form id="roles-edit" action="{{ route('roles.update', $id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="role-name">Nama peran</label>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                                            name="name" id="role-name" value="{{ old('name', $role->name) }}" readonly>
                                        @error('name')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Hak akses: {{ count($rolePermissions) }} dari {{ count($permissions) }} aktif</label>
                                        @error('permissions')
                                            <div class="alert alert-danger mb-3">{{ $message }}</div>
                                        @enderror

                                        <div class="permissions-grid">
                                            @foreach ($permissions as $permission)
                                                <div class="permission-item {{ in_array($permission->id, $rolePermissions) ? 'checked' : '' }}">
                                                    <div class="form-check">
                                                        <input class="form-check-input permission-checkbox" 
                                                               type="checkbox"
                                                               id="permission-{{ $permission->id }}" 
                                                               name="permissions[]"
                                                               value="{{ $permission->id }}"
                                                               {{ in_array($permission->id, $rolePermissions) ? 'checked' : '' }}>
                                                        <label class="form-check-label"
                                                               for="permission-{{ $permission->id }}">
                                                            {{ $permission->name }}
                                                        </label>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="card-footer">
                                    <div class="btn-group-mobile d-md-block">
                                        <div class="d-md-flex justify-content-end">
                                            <a href="{{ route('roles.index') }}" class="btn btn-secondary mr-md-2">
                                                <i class="fas fa-arrow-left"></i> 
                                                <span>Batal</span>
                                            </a>
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-save"></i> 
                                                <span>Simpan hak akses</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <!-- JS Libraries -->
    <script src="{{ asset('node_modules/bootstrap-tagsinput/dist/bootstrap-tagsinput.min.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Enhanced checkbox interaction for mobile
            const checkboxes = document.querySelectorAll('.permission-checkbox');
            
            checkboxes.forEach(function(checkbox) {
                checkbox.addEventListener('change', function() {
                    const permissionItem = this.closest('.permission-item');
                    if (this.checked) {
                        permissionItem.classList.add('checked');
                    } else {
                        permissionItem.classList.remove('checked');
                    }
                });
                
                // Allow clicking on the entire permission item to toggle checkbox
                const permissionItem = checkbox.closest('.permission-item');
                permissionItem.addEventListener('click', function(e) {
                    if (e.target.type !== 'checkbox' && e.target.tagName !== 'LABEL') {
                        checkbox.click();
                    }
                });
            });
        });
    </script>
@endpush