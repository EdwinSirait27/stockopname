@extends('layouts.app')
@section('title', 'Ubah data toko')
@push('style')
    <!-- CSS Libraries -->
    <link rel="stylesheet" href="{{ asset('library/summernote/dist/summernote-bs4.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
@endpush
@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Ubah data toko</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="/dashboard">Dashboard</a></div>
                    <div class="breadcrumb-item">Edit</div>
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
                            <form action="{{ route('pages.editdashboard.update', $kdtoko) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="card-body">
                                    <h4 class="mb-3">Data toko</h4>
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
                                            <label for="kdtoko">Kode toko</label>
                                            <input type="text" class="form-control" id="kdtoko" name="kdtoko"
                                                value="{{$mtokosoglo->kdtoko}}" required>
                                            <div class="invalid-feedback">
                                                Kode toko wajib diisi.
                                            </div>
                                        </div>
                                        <div class="form-group col-md-6 col-12">

                                          <label for="kettoko">Nama toko</label>
                                            <input type="text" class="form-control" id="kettoko" name="kettoko"
                                                value="{{$mtokosoglo->kettoko}}" required>
                                            <div class="invalid-feedback">
                                                Nama toko wajib diisi.
                                            </div>
                                        </div>
                                        <div class="form-group col-md-6 col-12">

                                          <label for="personil">Personil</label>
                                            <input type="text" class="form-control" id="personil" name="personil"
                                                value="{{$mtokosoglo->personil}}" required>
                                            <div class="invalid-feedback">
                                                Personil wajib diisi.
                                            </div>
                                        </div>
                                        <div class="form-group col-md-6 col-12">

                                          <label for="inpmasuk">Diinput oleh</label>
                                            <input type="text" class="form-control" id="inpmasuk" name="inpmasuk"
                                                value="{{ $userName }}" readonly>
                                            <div class="invalid-feedback">
                                                Penginput wajib diisi.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                {{-- <div class="card-footer text-right">
                                    <button type="submit" class="btn btn-primary"><i class="fas fa-floppy-disk" aria-hidden="true"></i> Simpan perubahan</button>
                                </div> --}}
                                <div class="card-footer d-flex justify-content-between">
    <a href="{{ url()->previous() }}" class="btn btn-secondary"><i class="fas fa-arrow-left" aria-hidden="true"></i> Kembali</a>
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
