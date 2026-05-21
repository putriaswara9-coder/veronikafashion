@extends('layouts.app')

@section('title', 'Dashboard Admin - VERONIKA Fashion')

@section('content')
<div class="page-header">
    <h1><i class="fas fa-chart-line"></i> Dashboard Admin</h1>
    <p>Selamat datang di panel administrasi VERONIKA Fashion</p>
</div>

<!-- Stats Cards -->
<div class="grid-4" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
    <div class="card">
        <div class="card-body" style="text-align: center;">
            <div style="width: 50px; height: 50px; background: #dbeafe; border-radius: 8px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                <i class="fas fa-box" style="font-size: 1.5rem; color: var(--primary);"></i>
            </div>
            <h3 style="font-size: 1.5rem; color: #1f2937; margin-bottom: 0.5rem;">{{ $totalProducts }}</h3>
            <p style="color: var(--secondary); margin: 0;">Total Produk</p>
        </div>
    </div>

    <div class="card">
        <div class="card-body" style="text-align: center;">
            <div style="width: 50px; height: 50px; background: #dcfce7; border-radius: 8px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                <i class="fas fa-users" style="font-size: 1.5rem; color: var(--success);"></i>
            </div>
            <h3 style="font-size: 1.5rem; color: #1f2937; margin-bottom: 0.5rem;">{{ $totalCustomers }}</h3>
            <p style="color: var(--secondary); margin: 0;">Total Pelanggan</p>
        </div>
    </div>

    <div class="card">
        <div class="card-body" style="text-align: center;">
            <div style="width: 50px; height: 50px; background: #fef3c7; border-radius: 8px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                <i class="fas fa-receipt" style="font-size: 1.5rem; color: var(--warning);"></i>
            </div>
            <h3 style="font-size: 1.5rem; color: #1f2937; margin-bottom: 0.5rem;">{{ $totalTransactions }}</h3>
            <p style="color: var(--secondary); margin: 0;">Total Transaksi</p>
        </div>
    </div>

    <div class="card">
        <div class="card-body" style="text-align: center;">
            <div style="width: 50px; height: 50px; background: #fee2e2; border-radius: 8px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                <i class="fas fa-coins" style="font-size: 1.5rem; color: var(--danger);"></i>
            </div>
            <h3 style="font-size: 1.5rem; color: #1f2937; margin-bottom: 0.5rem;">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
            <p style="color: var(--secondary); margin: 0;">Total Penjualan</p>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
    <div class="card">
        <div class="card-header">
            <h3 style="margin: 0; color: #1f2937;">Aksi Cepat</h3>
        </div>
        <div class="card-body">
            <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                <a href="/products/create" class="btn btn-primary" style="justify-content: center;">
                    <i class="fas fa-plus"></i> Tambah Produk
                </a>
                <a href="/categories/create" class="btn btn-success" style="justify-content: center;">
                    <i class="fas fa-plus"></i> Tambah Kategori
                </a>
                <a href="/users" class="btn btn-outline" style="justify-content: center;">
                    <i class="fas fa-users"></i> Kelola Pelanggan
                </a>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 style="margin: 0; color: #1f2937;">Info Stok</h3>
        </div>
        <div class="card-body">
            <div style="display: flex; justify-content: space-between; padding: 1rem 0; border-bottom: 1px solid var(--border);">
                <span style="color: var(--secondary);">Produk Tersedia</span>
                <strong style="color: #1f2937;">{{ $productsInStock }}</strong>
            </div>
            <div style="display: flex; justify-content: space-between; padding: 1rem 0;">
                <span style="color: var(--secondary);">Produk Habis</span>
                <strong style="color: var(--danger);">{{ $productsOutOfStock }}</strong>
            </div>
        </div>
    </div>
</div>

<!-- Recent Products -->
<div class="card">
    <div class="card-header">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0; color: #1f2937;">Produk Terbaru</h3>
            <a href="/products" style="color: var(--primary); text-decoration: none; font-size: 0.9rem;">Lihat Semua</a>
        </div>
    </div>
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentProducts as $product)
                    <tr>
                        <td>{{ $product->nama_produk }}</td>
                        <td>{{ $product->category->name ?? '-' }}</td>
                        <td>Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                        <td>
                            @if($product->stock > 10)
                                <span class="badge badge-success">{{ $product->stock }}</span>
                            @elseif($product->stock > 0)
                                <span class="badge badge-warning">{{ $product->stock }}</span>
                            @else
                                <span class="badge badge-danger">Habis</span>
                            @endif
                        </td>
                        <td>
                            <div style="display: flex; gap: 0.5rem;">
                                <a href="/products/{{ $product->id }}/edit" class="btn btn-primary" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="/products/{{ $product->id }}" class="btn btn-outline" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: var(--secondary);">Tidak ada produk</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
