@extends('layouts.app')

@section('title', 'Detail Produk - VERONIKA Fashion')

@section('content')
<div style="margin-bottom: 1rem;">
    <a href="/shop" style="color: var(--primary); text-decoration: none;">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <div>
                <div class="product-detail-image">
                    @if($product->gambar)
                        <img src="{{ asset('gambar/' . $product->gambar) }}" alt="{{ $product->nama_produk }}">
                    @else
                        <i class="fas fa-image" style="font-size: 5rem;"></i>
                    @endif
                </div>
            </div>
            <div>
                <h1 style="color: #1f2937; margin-bottom: 1rem;">{{ $product->nama_produk }}</h1>
                
                <div style="margin-bottom: 1.5rem;">
                    <span class="badge badge-info">{{ $product->category->nama_kategori ?? 'Uncategorized' }}</span>
                </div>

                <div style="font-size: 2rem; font-weight: 700; color: var(--primary); margin-bottom: 1rem;">
                    Rp {{ number_format($product->harga, 0, ',', '.') }}
                </div>

                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                        @if($product->stok > 0)
                            <span class="badge badge-success">Tersedia</span>
                            <span style="color: var(--secondary);">{{ $product->stok }} item</span>
                        @else
                            <span class="badge badge-danger">Habis</span>
                        @endif
                    </div>
                </div>

                <div style="background: #f8fafc; padding: 1.5rem; border-radius: 8px; margin-bottom: 1.5rem;">
                    <h3 style="margin-bottom: 0.5rem; color: #1f2937;">Deskripsi</h3>
                    <p style="color: var(--secondary); line-height: 1.6;">
                        {{ $product->deskripsi }}
                    </p>
                </div>

                @if($product->stok > 0)
                    <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                        <input type="number" id="quantity" value="1" min="1" max="{{ $product->stok }}" 
                            style="width: 80px; padding: 0.75rem; border: 1px solid var(--border); border-radius: 8px;">
                        <button onclick="addToCart({{ $product->id }})" class="btn btn-primary" style="flex: 1; min-width: 200px; justify-content: center;">
                            <i class="fas fa-cart-plus"></i> Tambah ke Keranjang
                        </button>
                    </div>
                @else
                    <button class="btn" style="background: #d1d5db; color: white; cursor: not-allowed; justify-content: center;">
                        Produk Habis
                    </button>
                @endif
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

<script>
    function addToCart(productId) {
        const quantity = parseInt(document.getElementById('quantity').value);
        
        if(quantity < 1) {
            alert('Jumlah tidak valid');
            return;
        }

        fetch(`/cart/add`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                product_id: productId,
                quantity: quantity
            })
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                alert('Produk ditambahkan ke keranjang!');
                // Redirect to cart or update count
            }
        });
    }
</script>
@endsection
