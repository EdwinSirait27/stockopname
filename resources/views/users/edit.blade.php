@extends('layouts.app')
@section('title', 'Ubah pengguna')
@push('style')
    <!-- CSS Libraries -->
    <link rel="stylesheet" href="{{ asset('library/summernote/dist/summernote-bs4.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <style>
        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: var(--space-2xl);
            /* beri ruang untuk ikon */
        }

        .toggle-password {
            cursor: pointer;
        }



        .pwindicator {
            margin-top: var(--space-2xs);
        }


    </style>
@endpush
@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Ubah pengguna: {{ $user->name }}
                    <small>Ganti nama, username, peran, atau lokasi. Kosongkan password jika tidak ingin menggantinya.</small></h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item"><a href="{{ url('/users') }}">Pengguna</a></div>
                    <div class="breadcrumb-item">Ubah</div>
                </div>
            </div>
            <div class="section-body">
                <div class="row mt-sm-4">
                    <div class="col-12 col-md-12 col-lg-12">
                        <div class="card">
                            <form action="{{ route('users.update', $hashedId) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="card-body">
                                    <h4 class="mb-3">Data pengguna</h4>
                                    @if (session('status'))
                                        <div class="alert alert-success" role="alert">
                                            {{ session('status') }}
                                        </div>
                                    @endif
                                    @if ($errors->any())
                                        <div class="alert alert-danger" role="alert">
                                            <ul>
                                                @foreach ($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif

                                    <div class="row">
                                        <!-- Name Field -->
                                        <div class="form-group col-md-6 col-12">
                                            <label for="name">Nama lengkap</label>
                                            <input type="text" class="form-control" id="name" name="name"
                                                value="{{ old('name', $user->name) }}">
                                            <div class="invalid-feedback">
                                                Nama wajib diisi.
                                            </div>
                                        </div>

                                        <!-- Roles Field -->
                                        {{-- <div class="form-group col-md-6 col-12">
                                            <label for="role">Peran</label>
                                            <div class="@error('role') border border-danger rounded-3 @enderror">
                                                <select class="form-select @error('role') is-invalid @enderror"
                                                    name="role" id="role" required>
                                                    <option value="">Pilih peran</option>
                                                    @foreach ($roles as $name => $displayName)
                                                        <option value="{{ $name }}"
                                                            {{ $selectedRole == $name ? 'selected' : '' }}>
                                                            {{ $displayName ?? ucfirst($name) }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('role')
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div> --}}
                                        <div class="form-group col-md-6 col-12">
                                            <label for="role">Peran</label>
                                            <div class="@error('role') border border-danger rounded-3 @enderror">
                                                <select class="form-select select2 @error('role') is-invalid @enderror"
                                                    name="role" id="role" required>
                                                    <option value="">Pilih peran</option>
                                                    @foreach ($roles as $name => $displayName)
                                                        <option value="{{ $name }}"
                                                            {{ $selectedRole == $name ? 'selected' : '' }}>
                                                            {{ $displayName ?? ucfirst($name) }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('role')
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>





                                        <!-- New Password Field -->
                                        <div class="form-group col-md-6 col-12">
                                            <label for="password">Password baru (opsional)</label>
                                            <div class="password-wrapper position-relative">
                                                <input type="password" class="form-control pwstrength" id="password"
                                                    data-indicator="pwindicator" name="password" autocomplete="new-password" aria-describedby="password-help">
                                                <button type="button"
                                                    class="toggle-password"
                                                    onclick="togglePassword()" aria-label="Tampilkan atau sembunyikan password">
                                                    <i id="eyeIcon" class="fa fa-eye" aria-hidden="true"></i>
                                                </button>
                                                <div class="invalid-feedback">
                                                    Password baru minimal 3 karakter tanpa spasi.
                                                </div>
                                                <small id="password-help" class="form-text">Biarkan kosong untuk tetap memakai password lama.</small>
                                                <div id="pwindicator" class="pwindicator mt-2">
                                                    <div class="bar"></div>
                                                    <div class="label"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group col-md-6 col-12">
                                            <label for="location_id">Lokasi kerja</label>
                                            <select name="location_id" id="location_id"
                                                class="form-select select2 @error('location_id') is-invalid @enderror"
                                                required>
                                                <option value="">Pilih lokasi</option>
                                                @foreach ($locations as $id => $name)
                                                    <option value="{{ $id }}"
                                                        {{ old('location_id', $user->location_id) == $id ? 'selected' : '' }}>
                                                        {{ $name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('location_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>




                                        <div class="form-group col-md-6 col-12">
                                            <label for="username">Username</label>
                                            <input type="text" class="form-control" id="username" name="username"
                                                value="{{ old('username', $user->username) }}">
                                            <div class="invalid-feedback">
                                                Username wajib diisi.
                                            </div>
                                        </div>
                                    </div>

                                    <script>
                                        function togglePassword() {
                                            const passwordInput = document.getElementById("password");
                                            const eyeIcon = document.getElementById("eyeIcon");

                                            if (passwordInput.type === "password") {
                                                passwordInput.type = "text";
                                                eyeIcon.classList.remove("fa-eye");
                                                eyeIcon.classList.add("fa-eye-slash");
                                            } else {
                                                passwordInput.type = "password";
                                                eyeIcon.classList.remove("fa-eye-slash");
                                                eyeIcon.classList.add("fa-eye");
                                            }
                                        }
                                    </script>

                                </div>
                                <div class="card-footer d-flex justify-content-between">
                                    <a href="{{ url('/users') }}" class="btn btn-secondary"><i class="fas fa-arrow-left" aria-hidden="true"></i> Kembali</a>
                                    <button type="submit" class="btn btn-primary"><i class="fas fa-floppy-disk" aria-hidden="true"></i> Simpan perubahan</button>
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
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="{{ asset('library/summernote/dist/summernote-bs4.js') }}"></script>
    <script src="{{ asset('library/jquery.pwstrength/jquery.pwstrength.min.js') }}"></script>
    <script src="{{ asset('js/page/features-profile.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('#role').select2({
                placeholder: "Pilih peran",
                allowClear: true
            });
        });
    </script>
@endpush
