@extends('layouts.app')

@section('title', 'Pengelolaan Produk - Mini Project')

@section('content')
<div class="mb-5">
    <h1 class="display-5 fw-bold mb-4">
        Pengelolaan Produk
    </h1>
    
    <div class="alert alert-info" role="alert">
        <p class="mb-0"><strong>User:</strong> {{ $username }}</p>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        <h5 class="card-title mb-0">Daftar Produk</h5>
    </div>
    <div class="card-body p-0">
        @if(count($products) > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col" class="text-center">#</th>
                            <th scope="col">Nama Produk</th>
                            <th scope="col" class="text-center">Kategori</th>
                            <th scope="col" class="text-end">Harga</th>
                            <th scope="col" class="text-center">Stok</th>
                            <th scope="col" class="text-center">Status</th>
                            <th scope="col" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                            <tr>
                                <td class="text-center fw-bold">{{ $product['id'] }}</td>
                                <td>
                                    <strong>{{ $product['nama'] }}</strong>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-secondary">{{ $product['kategori'] }}</span>
                                </td>
                                <td class="text-end">
                                    <strong>{{ $product['harga'] }}</strong>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-info">{{ $product['stok'] }} pcs</span>
                                </td>
                                <td class="text-center">
                                    @if($product['stok'] > 10)
                                        <span class="badge bg-success">✓ Tersedia</span>
                                    @elseif($product['stok'] > 0)
                                        <span class="badge bg-warning text-dark">⚠️ Terbatas</span>
                                    @else
                                        <span class="badge bg-danger">✗ Habis</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-primary" title="Edit">
                                        ✏️
                                    </button>
                                    <button class="btn btn-sm btn-danger" title="Hapus">
                                        🗑️
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-5 text-center text-muted">
                <p class="mb-0">Tidak ada data produk</p>
            </div>
        @endif
    </div>
</div>

<div class="row g-4 mt-5">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">Statistik</h5>
            </div>
            <div class="card-body">
                <p><strong>Total Produk:</strong> {{ count($products) }}</p>
                <p><strong>Total Stok:</strong> {{ array_sum(array_column($products, 'stok')) }} pcs</p>
                <p><strong>Kategori:</strong> {{ count(array_unique(array_column($products, 'kategori'))) }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">Aksi Cepat</h5>
            </div>
            <div class="card-body">
                <a href="{{ route('dashboard', ['username' => $username]) }}" class="btn btn-secondary btn-sm mb-2 w-100">
                    Kembali ke Dashboard
                </a>
                <a href="{{ route('profile', ['username' => $username]) }}" class="btn btn-info btn-sm mb-2 w-100">
                    Lihat Profile
                </a>
                <a href="{{ route('login') }}" class="btn btn-danger btn-sm w-100">
                    Logout
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    table tr:hover {
        background-color: #f8f9fa;
    }
</style>
@endsection
