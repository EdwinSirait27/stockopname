@extends('layouts.auth')

@section('title', 'Masuk')

@push('style')
    <!-- CSS Libraries -->
    <link rel="stylesheet" href="{{ asset('library/bootstrap-social/bootstrap-social.css') }}">
@endpush

@section('main')
    <div class="card card-primary">
        <div class="card-header">
            <h4>Masuk ke Stock Opname</h4>
            <p class="so-card-sub">Pakai username dan password dari admin. Setelah masuk, Anda langsung dibawa ke halaman sesuai peran Anda.</p>
        </div>
        @if ($errors->has('throttle'))
            <div class="alert alert-danger" role="alert">
                {{ $errors->first('throttle') }}
            </div>
        @endif
        @if(session('error'))
    <div class="alert alert-danger" role="alert">
        {{ session('error') }}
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

        <div class="card-body">
            <form action="{{ route('auth-login.login') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="username">Username</label>
                    <input id="username" type="text" class="form-control" name="username" placeholder="Username Anda"
                        value="{{ old('username') }}" autocomplete="username" autocapitalize="none" spellcheck="false"
                        tabindex="1" required autofocus>
                    <div class="invalid-feedback">
                        Username wajib diisi.
                    </div>
                </div>
                <div class="form-group">
                    <div class="d-block">
                        <label for="password" class="control-label">Password</label>
                    </div>
                    <div class="input-group">
                        <input id="password" type="password" placeholder="Password Anda" class="form-control"
                            name="password" autocomplete="current-password" tabindex="2" required>
                        <div class="input-group-append">
                            <button class="btn btn-outline-secondary btn-icon" type="button" id="togglePassword" aria-label="Tampilkan atau sembunyikan password">
                                <i class="fa fa-eye" id="eyeIcon" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                    <div class="invalid-feedback">
                        Password wajib diisi.
                    </div>
                </div>

                <!-- Script -->
                <script>
                    document.getElementById('togglePassword').addEventListener('click', function() {
                        const passwordInput = document.getElementById('password');
                        const eyeIcon = document.getElementById('eyeIcon');

                        const isPassword = passwordInput.type === 'password';
                        passwordInput.type = isPassword ? 'text' : 'password';
                        eyeIcon.classList.toggle('fa-eye');
                        eyeIcon.classList.toggle('fa-eye-slash');
                    });
                </script>


                <div class="form-group">
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" name="remember" class="custom-control-input" tabindex="3" id="remember-me">

                    </div>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary btn-lg btn-block" tabindex="4">
                        <i class="fas fa-right-to-bracket" aria-hidden="true"></i> Masuk
                    </button>
                </div>
            </form>
        </div>
    </div>
    {{-- <div class="text-muted mt-5 text-center">
        Don't have an account? <a href="/auth-register">Create One</a>
    </div> --}}
@endsection
@push('scripts')
    <!-- JS Libraies -->

    <!-- Page Specific JS File -->
@endpush
