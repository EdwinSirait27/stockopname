@extends('layouts.app')
@section('title', 'Ubah jadwal')
@push('style')
    <!-- CSS Libraries -->
    <link rel="stylesheet" href="{{ asset('library/summernote/dist/summernote-bs4.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
@endpush
@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Ubah jadwal buka stock opname
                    <small>Pengguna hanya bisa masuk di antara waktu mulai dan waktu selesai. Atur ulang setiap kali periode opname baru dimulai.</small></h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item"><a href="{{ url('buttons') }}">Jadwal buka SO</a></div>
                    <div class="breadcrumb-item">Ubah</div>
                </div>
            </div>
            <div class="section-body">
                {{-- <h2 class="section-title">Hai, {{ Auth::user()->name }}</h2> --}}
                <p class="section-lead">
                    {{-- Bring out your morning spirit --}}
                </p>
                <div class="row mt-sm-4">
                    <div class="col-12 col-md-12 col-lg-12">
                        <div class="card">
                            <form action="{{ route('buttons.update', $id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="card-body">
                                    <h4 class="mb-3">Periode login</h4>
                                    {{-- @if (session('status'))
                                        <div class="alert alert-success" role="alert">
                                            {{ session('status') }}
                                        </div>
                                    @endif --}}
                                    @if (isset($success))
                                        <div class="alert alert-success" role="alert">
                                            {{ $success }}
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

                                            <label for="start_date">Dibuka mulai</label>
                                           <input type="datetime-local" class="form-control" id="start_date" name="start_date"
                                        value="{{ old('start_date', $button->start_date) }}" required>
                                            <div class="invalid-feedback">
                                                Isi waktu mulai.
                                            </div>
                                        </div>
                                        <div class="form-group col-md-6 col-12">

                                            <label for="end_date">Ditutup pada</label>
                                           <input type="datetime-local" class="form-control" id="end_date" name="end_date"
                                        value="{{ old('end_date', $button->end_date) }}" required>
                                            <div class="invalid-feedback">
                                                Isi waktu selesai.
                                            </div>
                                        </div>
                                        <div class="form-group col-md-6 col-12">

                                            <label for="ket">Keterangan</label>
                                            <input type="text" class="form-control" id="ket" name="ket"
                                                value="{{ old('ket', $button->ket) }}" placeholder="Contoh: SO akhir bulan gudang DC">
                                        </div>
                                    </div>
                                </div>
                                {{-- <div class="card-footer text-right">
                                    <button type="submit" class="btn btn-primary">Save Changes</button>
                                </div> --}}
                                <div class="card-footer d-flex justify-content-between">
                                    <a href="{{ url()->previous() }}" class="btn btn-secondary"><i class="fas fa-arrow-left" aria-hidden="true"></i> Kembali</a>
                                    <button type="submit" class="btn btn-primary"><i class="fas fa-floppy-disk" aria-hidden="true"></i> Simpan jadwal</button>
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
