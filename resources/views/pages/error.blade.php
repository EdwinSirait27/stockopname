@extends('layouts.error')

@section('title', 'Ditutup')

@push('style')
    <!-- CSS Libraries -->
@endpush

@section('main')
    <div class="page-error">
        <div class="page-inner">
            {{-- <h1>MJM</h1> --}}
            <div class="login-brand">
    <img src="{{ asset('img/abc.png') }}"
        alt="Logo Mahendradata Jaya Mandiri"
        width="64"
        height="35"
        class="bg-dark">
    <div>
        <span class="so-brand-name">Stock Opname</span>
        <span class="so-brand-sub">Mahendradata Jaya Mandiri</span>
    </div>
</div>
            <h1>Stock opname sedang ditutup</h1>
            <div class="page-description">
                Halaman masuk hanya dibuka selama jadwal stock opname berjalan. Hubungi admin atau atasan Anda untuk menanyakan jadwal berikutnya.
            </div>
            



        </div>
    </div>
@endsection

@push('scripts')
    <!-- JS Libraies -->

    <!-- Page Specific JS File -->
@endpush
