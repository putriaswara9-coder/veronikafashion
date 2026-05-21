@extends('layouts.app')

@section('title', 'Belanja - VERONIKA Fashion')

@section('content')
<style>
    .product-card-container {
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .product-card-container:hover {
        transform: translateY(-8px);
    }

    .product-card-image {
        width: 100%;
        height: 220px;
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        position: relative;
    }

    .product-card-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .product-card-container:hover .product-card-image img {
        transform: scale(1.08);
    }

    .product-card-container {
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
    }

    .price-gradient {
        background: linear-gradient(135deg, #6366f1, #ec4899);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-weight: 800;
        letter-spacing: -0.5px;
    }
</style>

<div class="page-header">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h1><i class="fas fa-shopping-bag"></i> Belanja Produk</h1>
            <p>Jelajahi koleksi produk kami yang berkualitas tinggi</p>
        </div>
        @if(auth()->check() && auth()->user()->role === 'admin')
            <a href="/products/create" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Produk Baru
            </a>
        @endif
    </div>
</div>

<div class="card" style="margin-bottom: 2rem;">
    <div class="card-body">
        <div style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: center;">
            <div style="flex: 1; min-width: 200px;">
                <input type="text" id="searchInput" placeholder="Cari produk..." 
                    style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 8px; transition: all 0.3s;">
            </div>
            <select id="categoryFilter" style="padding: 0.75rem; border: 1px solid var(--border); border-radius: 8px; transition: all 0.3s;">
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->nama_kategori }}</option>
                @endforeach
            </select>
            <select id="sortFilter" style="padding: 0.75rem; border: 1px solid var(--border); border-radius: 8px; transition: all 0.3s;">
                <option value="newest">Terbaru</option>
                <option value="price-asc">Harga (Terendah)</option>
                <option value="price-desc">Harga (Tertinggi)</option>
                <option value="popular">Paling Populer</option>
            </select>
        </div>
    </div>
</div>

<div class="grid">
    @foreach($products as $product)
        <div class="card product-card-container" style="overflow: hidden; display: flex; flex-direction: column;" 
            data-product-id="{{ $product->id }}"
            data-product-name="{{ $product->nama_produk }}"
            data-product-desc="{{ $product->deskripsi }}"
            data-product-price="{{ $product->harga }}"
            data-category-id="{{ $product->category_id }}">
            <div class="product-card-image">
                @if($product->gambar)
                    <img src="{{ asset('gambar/' . $product->gambar) }}" alt="{{ $product->nama_produk }}">
                @else
                    <i class="fas fa-image" style="font-size: 3rem; color: #cbd5e1;"></i>
                @endif
            </div>
            <div class="card-body" style="flex: 1; display: flex; flex-direction: column;">
                <h3 style="font-size: 1rem; margin: 0 0 0.5rem 0; color: #1f2937; font-weight: 700;">{{ $product->nama_produk }}</h3>
                <p style="color: var(--secondary); font-size: 0.85rem; margin: 0 0 1rem 0; flex: 1; line-height: 1.4;">
                    {{ Str::limit($product->deskripsi, 80) }}
                </p>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                    <span class="price-gradient" style="font-size: 1.3rem;">
                        Rp {{ number_format($product->harga, 0, ',', '.') }}
                    </span>
                    <span class="badge badge-success" style="background: var(--success); color: white; font-weight: 600;">{{ $product->stok }} stok</span>
                </div>
                <div style="display: flex; gap: 0.5rem;">
                    <a href="/shop/{{ $product->id }}" class="btn btn-primary" style="flex: 1; justify-content: center; font-weight: 600;">
                        <i class="fas fa-eye"></i> Lihat
                    </a>
                    <button onclick="addToCart({{ $product->id }})" class="btn btn-success" style="flex: 1; justify-content: center; font-weight: 600;">
                        <i class="fas fa-cart-plus"></i> Keranjang
                    </button>
                </div>
            </div>
        </div>
    @endforeach
</div>

@if($products->isEmpty())
    <div id="emptyMessage" style="text-align: center; padding: 3rem; color: var(--secondary);">
        <i class="fas fa-inbox" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>
        <p>Tidak ada produk ditemukan</p>
    </div>
@endif

<div style="margin-top: 2rem;">
    {{ $products->links() }}
</div>

<script>
    let allProducts = @json($products->items() ?? $products);
    
    // Search functionality
    document.getElementById('searchInput').addEventListener('keyup', filterProducts);
    document.getElementById('categoryFilter').addEventListener('change', filterProducts);

    function filterProducts() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();
        const categoryId = document.getElementById('categoryFilter').value;
        const sortType = document.getElementById('sortFilter').value;
        
        // Collect all product elements
        const productCards = document.querySelectorAll('[data-product-id]');
        let visibleCount = 0;

        productCards.forEach(card => {
            const productName = card.getAttribute('data-product-name').toLowerCase();
            const productDesc = card.getAttribute('data-product-desc').toLowerCase();
            const productCategory = card.getAttribute('data-category-id');
            const matchesSearch = productName.includes(searchTerm) || productDesc.includes(searchTerm);
            const matchesCategory = !categoryId || productCategory === categoryId;

            if (matchesSearch && matchesCategory) {
                card.style.display = 'block';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        // Show/hide empty message
        const emptyMessage = document.getElementById('emptyMessage');
        if (visibleCount === 0 && emptyMessage) {
            emptyMessage.style.display = 'block';
        } else if (emptyMessage) {
            emptyMessage.style.display = 'none';
        }
    }

    function addToCart(productId) {
        if (!{{ auth()->check() ? 'true' : 'false' }}) {
            window.location.href = '/login';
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
                quantity: 1
            })
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                alert('Produk ditambahkan ke keranjang!');
                updateCartCount();
            } else {
                alert(data.message || 'Gagal menambahkan produk');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat menambahkan ke keranjang');
        });
    }

    function updateCartCount() {
        // You can implement cart count update here
        console.log('Cart count updated');
    }
</script>
@endsection
