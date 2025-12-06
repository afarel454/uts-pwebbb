@extends('layouts.app')

@section('title', 'Dashboard - Mini Project')

@section('content')
<div class="mb-5">
    <h1 class="display-5 fw-bold mb-4">
        Dashboard
    </h1>
    
    <div class="alert alert-success" role="alert">
        <h4 class="alert-heading">Selamat datang, <strong>{{ $username }}!</strong></h4>
        <p>Anda telah berhasil login. Silahkan navigasi menggunakan menu di atas untuk mengakses fitur-fitur lainnya.</p>
    </div>
</div>

<div class="row g-4 mb-5">
    <div class="col-md-6">
        <div class="card border-primary">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0">Total Produk</h5>
            </div>
            <div class="card-body">
                <h2 class="display-4 text-primary fw-bold mb-0">{{ $totalProducts }}</h2>
                <p class="text-muted mt-2">Jumlah produk yang tersedia</p>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-success">
            <div class="card-header bg-success text-white">
                <h5 class="card-title mb-0">Total Stok</h5>
            </div>
            <div class="card-body">
                <h2 class="display-4 text-success fw-bold mb-0">{{ $totalStok }}</h2>
                <p class="text-muted mt-2">Total item yang tersimpan</p>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">🔗 Akses Cepat</h5>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                        <a href="{{ route('pengelolaan', ['username' => $username]) }}" class="text-decoration-none">
                            ➡️ Lihat Daftar Produk
                        </a>
                    </li>
                    <li class="list-group-item">
                        <a href="{{ route('profile', ['username' => $username]) }}" class="text-decoration-none">
                            ➡️ Lihat Profile
                        </a>
                    </li>
                    <li class="list-group-item">
                        <a href="{{ route('login') }}" class="text-decoration-none text-danger">
                            ➡️ Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">ℹ️ Informasi</h5>
            </div>
            <div class="card-body">
                <p><strong>Username:</strong> {{ $username }}</p>
                <p><strong>Tanggal Login:</strong> {{ date('d F Y H:i:s') }}</p>
                <p><strong>Status:</strong> <span class="badge bg-success">Online</span></p>
                <hr>
                <p class="text-muted small mb-0">Ini adalah halaman dashboard mini project Laravel. Gunakan navigasi untuk menjelajahi aplikasi.</p>
            </div>
        </div>
    </div>
</div>
@endsection
