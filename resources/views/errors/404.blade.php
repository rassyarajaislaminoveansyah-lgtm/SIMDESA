@extends('layouts.app')

@section('title', 'Halaman Tidak Ditemukan')

@section('content')
<div class="container py-5 text-center">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="display-1 text-muted fw-bold">404</div>
            <h2 class="mb-4">Halaman Tidak Ditemukan</h2>
            <p class="lead text-muted mb-5">Maaf, halaman yang Anda cari tidak dapat ditemukan atau telah dipindahkan.</p>
            <a href="{{ route('dashboard') }}" class="btn btn-success btn-lg">
                <i class="fas fa-home me-2"></i>Kembali ke Beranda
            </a>
        </div>
    </div>
</div>
@endsection
