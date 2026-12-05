<div class="navbar-bg"></div>
<nav class="navbar navbar-expand-lg main-navbar">
    <form class="form-inline mr-auto">
        <ul class="navbar-nav mr-3">
            <li><a href="#"
                    data-toggle="sidebar"
                    class="nav-link nav-link-lg"
                    aria-label="Buka atau tutup menu"><i class="fas fa-bars" aria-hidden="true"></i></a></li>
            {{-- <li><a href="#"
                    data-toggle="search"
                    class="nav-link nav-link-lg d-sm-none"><i class="fas fa-search"></i></a></li> --}}
        </ul>

    </form>
    @php
        $soUser = Auth::user();
        $soRole = $soUser?->getRoleNames()->first() ?? 'Pengguna';
    @endphp
    <ul class="navbar-nav navbar-right">

        <li class="dropdown"><a href="#"
                data-toggle="dropdown"
                class="nav-link dropdown-toggle nav-link-lg nav-link-user"
                aria-label="Menu akun {{ $soUser->name }}">
                <span class="so-user-initial" aria-hidden="true">{{ mb_strtoupper(mb_substr($soUser->name, 0, 1)) }}</span>
                <span class="so-user-meta">
                    <strong>{{ $soUser->name }}</strong>
                    <span>{{ $soRole }}</span>
                </span>
            </a>
            <div class="dropdown-menu dropdown-menu-right">
                <div class="dropdown-title">
                    Masuk sebagai
                    <strong>{{ $soUser->name }} ({{ $soRole }})</strong>
                </div>
                <a href="{{ route('features-profile') }}" class="dropdown-item has-icon">
                    <i class="fas fa-user-pen" aria-hidden="true"></i> Ubah profil dan password
                </a>

                <div class="dropdown-divider"></div>
                {{-- <form method="POST" action="{{ route('logout') }}">
    @csrf
                <a href="#"
                    class="dropdown-item has-icon text-danger">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a> --}}
                <form id="logout-form" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                       class="dropdown-item has-icon text-danger">
                        <i class="fas fa-right-from-bracket" aria-hidden="true"></i> Keluar
                    </a>
                </form>

            </div>
        </li>
    </ul>
</nav>
