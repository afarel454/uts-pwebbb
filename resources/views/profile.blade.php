@extends('layouts.app')

@section('title', 'Profile - Mini Project')

@section('content')
<div class="mb-5">
    <h1 class="display-5 fw-bold mb-4">
        Profile Pengguna
    </h1>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card shadow-sm text-center">
            <div class="card-body p-5">
                <div class="mb-4">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($username) }}&size=150&background=0D8ABC&color=fff" 
                         alt="Avatar" 
                         class="rounded-circle"
                         width="150" 
                         height="150">
                </div>
                <h2 class="card-title mb-2">{{ $username }}</h2>
                <p class="text-muted mb-3">
                    <span class="badge bg-primary">{{ $role }}</span>
                </p>
                <div class="d-grid gap-2">
                    <button class="btn btn-primary btn-sm">
                        Edit Profile
                    </button>
                    <button class="btn btn-warning btn-sm">
                        Ubah Password
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0">Informasi Akun</h5>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <p class="mb-3">
                            <strong>Username:</strong>
                            <br>
                            <span class="text-muted">{{ $username }}</span>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-3">
                            <strong>Email:</strong>
                            <br>
                            <span class="text-muted">{{ $email }}</span>
                        </p>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <p class="mb-3">
                            <strong>Tanggal Bergabung:</strong>
                            <br>
                            <span class="text-muted">{{ $joinDate }}</span>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-3">
                            <strong>Role:</strong>
                            <br>
                            <span class="badge bg-success">{{ $role }}</span>
                        </p>
                    </div>
                </div>

                <hr>

                <p class="text-muted small mb-0">
                    <strong>ℹStatus Akun:</strong> Aktif dan Terverifikasi ✓
                </p>
            </div>
        </div>

        <div class="card shadow-sm mt-4">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">Keamanan Akun</h5>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">Password</h6>
                                <small class="text-muted">Terakhir diubah 1 bulan lalu</small>
                            </div>
                            <button class="btn btn-sm btn-outline-primary">Ubah</button>
                        </div>
                    </div>
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">Verifikasi Email</h6>
                                <small class="text-muted">{{ $email }}</small>
                            </div>
                            <span class="badge bg-success">✓ Terverifikasi</span>
                        </div>
                    </div>
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">Two-Factor Authentication</h6>
                                <small class="text-muted">Tidak aktif</small>
                            </div>
                            <button class="btn btn-sm btn-outline-secondary">Aktifkan</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mt-5">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">Navigasi</h5>
            </div>
            <div class="card-body">
                <div class="btn-group" role="group">
                    <a href="{{ route('dashboard', ['username' => $username]) }}" class="btn btn-outline-primary">
                        Dashboard
                    </a>
                    <a href="{{ route('pengelolaan', ['username' => $username]) }}" class="btn btn-outline-primary">
                        Pengelolaan
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-outline-danger">
                        Logout
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
