@extends('layouts.app')

@section('title', 'Detail Produk - VERONIKA Fashion')

@section('content')

<div style="margin-bottom: 1rem;">
    <a href="/products" style="color: var(--primary); text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem;">
        <i class="fas fa-arrow-left"></i> Kembali ke Daftar Produk
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h3 style="margin: 0; color: #1f2937;">Detail Produk: {{ $product->nama_produk }}</h3>
    </div>
    <div class="card-body">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <div>
                <div class="product-detail-image" style="margin-bottom: 1rem;">
                    @if($product->gambar)
                        <img src="{{ asset('gambar/' . $product->gambar) }}" alt="{{ $product->nama_produk }}">
                    @else
                        <i class="fas fa-image" style="font-size: 5rem;"></i>
                    @endif
                </div>
            </div>
            <div>
                <div style="margin-bottom: 1.5rem;">
                    <label style="font-weight: 600; color: #666; display: block;">Nama Produk</label>
                    <p style="font-size: 1.25rem; color: #1f2937; margin: 0.5rem 0 0 0;">{{ $product->nama_produk }}</p>
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label style="font-weight: 600; color: #666; display: block;">Kategori</label>
                    <p style="color: #1f2937; margin: 0.5rem 0 0 0;">
                        <span class="badge badge-info">{{ $product->category->nama_kategori ?? 'Uncategorized' }}</span>
                    </p>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                    <div>
                        <label style="font-weight: 600; color: #666; display: block;">Harga</label>
                        <p style="font-size: 1.5rem; font-weight: 700; color: var(--primary); margin: 0.5rem 0 0 0;">
                            Rp {{ number_format($product->harga, 0, ',', '.') }}
                        </p>
                    </div>
                    <div>
                        <label style="font-weight: 600; color: #666; display: block;">Stok</label>
                        <p style="margin: 0.5rem 0 0 0;">
                            @if($product->stok > 10)
                                <span class="badge badge-success">{{ $product->stok }} item</span>
                            @elseif($product->stok > 0)
                                <span class="badge badge-warning">{{ $product->stok }} item</span>
                            @else
                                <span class="badge badge-danger">Habis</span>
                            @endif
                        </p>
                    </div>
                </div>

                <div style="background: #f8fafc; padding: 1.5rem; border-radius: 8px; margin-bottom: 1.5rem;">
                    <h3 style="margin: 0 0 0.5rem 0; color: #1f2937; font-size: 1rem;">Deskripsi</h3>
                    <p style="color: var(--secondary); line-height: 1.6; margin: 0;">
                        {{ $product->deskripsi }}
                    </p>
                </div>

                <div style="display: flex; gap: 1rem;">
                    <a href="/products/{{ $product->id }}/edit" class="btn btn-primary" style="flex: 1; justify-content: center;">
                        <i class="fas fa-edit"></i> Edit Produk
                    </a>
                    <form method="POST" action="/products/{{ $product->id }}" style="flex: 1;">
                        @method('DELETE')
                        @csrf
                        <button type="submit" class="btn btn-danger" style="width: 100%; justify-content: center;"
                            onclick="return confirm('Yakin ingin menghapus produk ini?')">
                            <i class="fas fa-trash"></i> Hapus Produk
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @media (max-width: 768px) {
        [style*="grid-template-columns: 1fr 1fr"] {
            grid-template-columns: 1fr !important;
        }
    }
</style>

@endsection
