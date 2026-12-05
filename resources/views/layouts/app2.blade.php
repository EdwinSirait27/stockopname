<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="theme-color" content="#222831">
    <title>@yield('title', 'Stock Opname') | Stock Opname</title>

    {{-- Bootstrap CSS (opsional) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"
          integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g=="
          crossorigin="anonymous"
          referrerpolicy="no-referrer" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap">

    {{-- Stack style dari child --}}
    @stack('style')

    {{-- Tema Stock Opname: palette 222831 / 393E46 / 948979 / DFD0B8 --}}
    <link rel="stylesheet" href="{{ asset('css/stockopname.css') }}">
    <style>
        body { -webkit-tap-highlight-color: transparent; }
    </style>
</head>
<body class="so-app2">

    {{-- Header: what this screen is, who is signed in, and the one way out --}}
    @auth
    <header class="so-mobile-bar">
        <div class="so-mobile-title">
            <strong>@yield('header', 'Stock Opname')</strong>
            <span>Masuk sebagai {{ Auth::user()->name }}</span>
        </div>
        @yield('mobile-actions')
    </header>
    @endauth

    {{-- Main Content --}}
    <main class="so-mobile-main">
        @yield('main')
    </main>

    {{-- Footer --}}
    <footer class="so-mobile-footer">
        &copy;it_cgt - Semangat SOnya
    </footer>

    {{-- Bootstrap JS (opsional) --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    {{-- Stack script dari child --}}
    @stack('scripts')
    <script src="{{ asset('js/so-ui.js') }}"></script>
</body>
</html>
