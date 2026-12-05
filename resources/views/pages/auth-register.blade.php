@extends('layouts.auth')

@section('title', 'Tambah pengguna')

@push('style')
    <!-- CSS Libraries -->
    <link rel="stylesheet" href="{{ asset('library/selectric/public/selectric.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

@endpush
@section('main')
    <div class="card card-primary">
        <div class="card-header">
            <h4>Tambah pengguna</h4>
            <p class="so-card-sub">Buat akun untuk Bos, Admin, atau Penginput. Lokasi kerja diatur setelah akun dibuat, lewat menu Pengguna.</p>
        </div>
     
        <div class="card-body">
            <form id="departments-create" action="{{ route('auth-register.register') }}" method="POST">
                @csrf
                @if ($errors->any())
    <div class="alert alert-danger" role="alert">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

                <div class="row">
                    <div class="form-group col-6">
                        <label for="name">Nama lengkap</label>
                        <input id="name" type="text" placeholder="Nama sesuai identitas"
                            class="form-control text-capitalize" name="name" value="{{ old('name') }}" autofocus>

                    </div>
                    <div class="form-group col-6">
                        <label for="username">Username</label>
                        <input id="username" placeholder="Contoh: 08123456789" type="number" inputmode="numeric" aria-describedby="username-help"
                            class="form-control"value="{{ old('username') }}" name="username" autofocus>
                        <small id="username-help" class="form-text text-muted">Angka saja, minimal 3 digit. Biasanya nomor HP.</small>
                    </div>

                    <script>
                        document.getElementById('name').addEventListener('blur', function() {
                            this.value = this.value.replace(/\b\w/g, c => c.toUpperCase());
                        });
                    </script>
                    <div class="form-group col-6">
                        <label for="password">Password</label>
                        <div class="input-group">
                            <input id="password" placeholder="Password awal" type="password"
                                class="form-control pwstrength" data-indicator="pwindicator" name="password" autocomplete="new-password" aria-describedby="password-help">
                                
                                <div class="input-group-append">
                                    <button type="button" class="btn btn-outline-secondary btn-icon" onclick="togglePassword()" aria-label="Tampilkan atau sembunyikan password">
                                        <i class="fa fa-eye" id="eyeIcon" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </div>
                            <small id="password-help" class="form-text text-muted">Minimal 3 karakter, tanpa spasi. Minta pengguna menggantinya lewat Profil saya.</small>
                        <div id="pwindicator" class="pwindicator">
                            <div class="bar"></div>
                            <div class="label"></div>
                        </div>
                    </div>
                       {{-- <div class="form-group col-6">
                        <label for="role">Peran</label>
                        <select name="role" onchange="this.form.submit()">
        <option value="">-- All Role --</option>
        @foreach ($roles as $r)
            <option value="{{ $r->name }}" {{ request('role') === $r->name ? 'selected' : '' }}>
                {{ ucfirst($r->name) }}
            </option>
        @endforeach
    </select>
                    </div> --}}
                    <div class="form-group col-6">
    <label for="role">Peran</label>
    <select name="role" id="role" class="form-control select2" required>
        <option value="">Pilih peran</option>
        @foreach ($roles as $r)
            <option value="{{ $r->name }}" {{ old('role') === $r->name ? 'selected' : '' }}>
                {{ ucfirst($r->name) }}
            </option>
        @endforeach
    </select>
</div>


                    <script>
                        function togglePassword() {
                            const passwordInput = document.getElementById('password');
                            const eyeIcon = document.getElementById('eyeIcon');
                            const isPassword = passwordInput.type === 'password';

                            passwordInput.type = isPassword ? 'text' : 'password';
                            eyeIcon.classList.toggle('fa-eye');
                            eyeIcon.classList.toggle('fa-eye-slash');
                        }
                    </script>

                </div>
                {{-- <div class="form-group">
                    <label for="password2" class="d-block">Password Confirmation</label>
                    <input id="password2" type="password" class="form-control" name="password_confirmation">
                    
                </div> --}}
                {{-- <div class="form-group">
                    <button type="submit" class="btn btn-success btn-lg btn-block">
                        Register
                    </button>
                </div> --}}
                <div class="form-group d-flex justify-content-between">
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-lg">
                        <i class="fas fa-arrow-left" aria-hidden="true"></i> Kembali
                    </a>
                    <button type="submit" id="create-btn" class="btn btn-primary btn-lg">
                        <i class="fas fa-user-plus" aria-hidden="true"></i> Buat akun
                    </button>
                </div>

            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <!-- JS Libraies -->
    <script src="{{ asset('library/selectric/public/jquery.selectric.min.js') }}"></script>
    <script src="{{ asset('library/jquery.pwstrength/jquery.pwstrength.min.js') }}"></script>

    <!-- Page Specific JS File -->
    <script src="{{ asset('js/page/auth-register.js') }}"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<!-- Select2 JS (CDN) -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
       @if (session('success'))
            Swal.fire({
                title: 'Akun dibuat',
                text: @json(session('success')),
                icon: 'success',
                confirmButtonText: 'OK'
            });
        @endif

        @if (session('error'))
            Swal.fire({
                title: 'Akun belum dibuat',
                text: @json(session('error')),
                icon: 'error',
                confirmButtonText: 'OK'
            });
        @endif
      document.getElementById('create-btn').addEventListener('click', function(e) {
            e.preventDefault(); // Mencegah pengiriman form langsung
            Swal.fire({
                title: 'Buat akun ini?',
                text: "Periksa lagi nama, username, dan peran sebelum menyimpan.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, buat akun',
                cancelButtonText: 'Periksa lagi'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Jika pengguna mengkonfirmasi, submit form
                    document.getElementById('departments-create').submit();
                }
            });
        });
    $(document).ready(function() {
        $('#role').select2({
            placeholder: 'Pilih peran',
            allowClear: false
        });
    });
</script>
@endpush
