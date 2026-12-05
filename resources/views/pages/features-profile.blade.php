@extends('layouts.app')
@section('title', 'Profil saya')
@push('style')
@endpush
@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Profil saya
                    <small>Ganti nama tampilan atau password akun Anda. Username dan peran hanya bisa diubah oleh Bos.</small></h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item">Profil saya</div>
                </div>
            </div>
            <div class="section-body">
                <h2 class="section-title">Hai, {{ Auth::user()->name }}</h2>
                <p class="section-lead">
                    Anda masuk sebagai {{ Auth::user()->getRoleNames()->first() ?? 'pengguna' }} dengan username {{ Auth::user()->username }}.
                </p>
                <div class="row mt-sm-4">
                    <div class="col-12 col-md-12 col-lg-12">
                        <div class="card">
                            <form action="{{ route('features-profile.update') }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="card-body">
                                    <h4 class="mb-3">Data akun</h4>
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
                                        <div class="form-group col-md-6 col-12">
                                            <label for="name">Nama tampilan</label>
                                            <input type="text" class="form-control" id="name" name="name"
                                                value="{{ Auth::user()->name }}">
                                            <div class="invalid-feedback">
                                                Nama wajib diisi.
                                            </div>
                                        </div>

                                        {{-- <div class="form-group col-md-6 col-12">
                                            <label>New Password</label>
                                            <input type="password" class="form-control pwstrength"
                                                data-indicator="pwindicator" name="new_password" autocomplete="new-password" aria-describedby="newPassword-help">
                                            <div class="invalid-feedback">
                                                Password baru tidak valid.
                                            </div>
                                            <small id="newPassword-help" class="form-text">Biarkan kosong jika tidak ingin mengganti password.</small>
                                                <div id="pwindicator" class="pwindicator">
                                                <div class="bar"></div>
                                                <div class="label"></div>
                                            </div>
                                        </div> --}}
                                        <div class="form-group col-md-6 col-12">
                                            <label for="newPassword">Password baru (opsional)</label>
                                            <div class="password-wrapper position-relative">
                                                <input type="password" class="form-control pwstrength" id="newPassword"
                                                    data-indicator="pwindicator" name="new_password" autocomplete="new-password" aria-describedby="newPassword-help">
                                                <button type="button" class="toggle-password" onclick="togglePassword()" aria-label="Tampilkan atau sembunyikan password">
                                                    <i id="eyeIcon" class="fa fa-eye" aria-hidden="true"></i>
                                                </button>
                                                <div class="invalid-feedback">
                                                    Password baru tidak valid.
                                                </div>
                                                <small id="newPassword-help" class="form-text">Biarkan kosong jika tidak ingin mengganti password.</small>
                                                <div id="pwindicator" class="pwindicator">
                                                    <div class="bar"></div>
                                                    <div class="label"></div>
                                                </div>
                                            </div>
                                        </div>

                                        <script>
                                            function togglePassword() {
                                                const passwordInput = document.getElementById("newPassword");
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
                                </div>
                                <div class="card-footer d-flex justify-content-between">
                                    {{-- <a href="{{ url('/dashboard') }}" class="btn btn-secondary"><i class="fas fa-arrow-left" aria-hidden="true"></i> Kembali</a> --}}
                                    @if(auth()->user()->hasRole('Bos'))
    <a href="{{ url('/dashboard') }}" class="btn btn-secondary"><i class="fas fa-arrow-left" aria-hidden="true"></i> Kembali</a>
@elseif(auth()->user()->hasRole('Admin'))
    <a href="{{ url('/dashboard') }}" class="btn btn-secondary"><i class="fas fa-arrow-left" aria-hidden="true"></i> Kembali</a>
@endif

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
    <!-- JS Libraies -->
    <script src="{{ asset('library/summernote/dist/summernote-bs4.js') }}"></script>
    <script src="{{ asset('library/jquery.pwstrength/jquery.pwstrength.min.js') }}"></script>
    <script src="{{ asset('js/page/features-profile.js') }}"></script>
    <!-- Page Specific JS File -->
@endpush
