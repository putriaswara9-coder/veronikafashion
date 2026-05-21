@extends('layouts.app')

@section('title', 'Kelola Produk - VERONIKA Fashion')

@section('content')
<div class="page-header">
    <h1><i class="fas fa-box"></i> Kelola Produk</h1>
    <p>Tambah, edit, atau hapus produk dari katalog Anda</p>
</div>

<div style="margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
    <div style="flex: 1; min-width: 200px;">
        <input type="text" id="searchInput" placeholder="Cari produk..." 
            style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 8px;">
    </div>
    <a href="/products/create" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Produk Baru
    </a>
</div>

<div class="card">
    <div class="card-header">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0; color: #1f2937;">Daftar Produk</h3>
            <span style="background: #dbeafe; color: var(--primary); padding: 0.5rem 1rem; border-radius: 6px; font-weight: 500;">
                Total: {{ $products->count() }}
            </span>
        </div>
    </div>
    <div class="card-body">
        <div style="overflow-x: auto;">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 60px;">Gambar</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>
                                <div class="product-thumbnail">
                                    @if($product->gambar)
                                        <img src="{{ asset('gambar/' . $product->gambar) }}" alt="{{ $product->nama_produk }}">
                                    @else
                                        <i class="fas fa-image"></i>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <strong>{{ $product->nama_produk }}</strong>
                                <p style="font-size: 0.85rem; color: var(--secondary); margin: 0.25rem 0 0 0;">
                                    {{ Str::limit($product->deskripsi, 50) }}
                                </p>
                            </td>
                            <td>{{ $product->category->nama_kategori ?? 'N/A' }}</td>
                            <td><strong>Rp {{ number_format($product->harga, 0, ',', '.') }}</strong></td>
                            <td>
                                @if($product->stok > 10)
                                    <span class="badge badge-success">{{ $product->stok }} item</span>
                                @elseif($product->stok > 0)
                                    <span class="badge badge-warning">{{ $product->stok }} item</span>
                                @else
                                    <span class="badge badge-danger">Habis</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-info">Aktif</span>
                            </td>
                            <td>
                                <div style="display: flex; gap: 0.5rem;">
                                    <a href="/products/{{ $product->id }}/edit" class="btn btn-primary" 
                                        style="padding: 0.4rem 0.8rem; font-size: 0.8rem;">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="/products/{{ $product->id }}" class="btn btn-outline" 
                                        style="padding: 0.4rem 0.8rem; font-size: 0.8rem;">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <form method="POST" action="/products/{{ $product->id }}" style="display: inline;">
                                        @method('DELETE')
                                        @csrf
                                        <button type="submit" class="btn btn-danger" 
                                            style="padding: 0.4rem 0.8rem; font-size: 0.8rem;"
                                            onclick="return confirm('Yakin ingin menghapus produk ini?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; color: var(--secondary); padding: 2rem;">
                                Tidak ada produk. <a href="/products/create" style="color: var(--primary);">Tambah produk sekarang</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection