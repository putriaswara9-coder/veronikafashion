@extends('layouts.app')

@section('title', 'Keranjang - VERONIKA Fashion')

@section('content')

<div class="page-header">
    <h1><i class="fas fa-shopping-cart"></i> Keranjang Belanja</h1>
    <p>Periksa dan selesaikan pembelian Anda</p>
</div>

@if($errors->any())
    <div style="background: #fee; border: 1px solid #fcc; color: #c33; padding: 1rem; border-radius: 8px; margin-bottom: 2rem;">
        <ul style="margin: 0; padding-left: 1.5rem;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if(session('success'))
    <div style="background: #efe; border: 1px solid #cfc; color: #3c3; padding: 1rem; border-radius: 8px; margin-bottom: 2rem;">
        {{ session('success') }}
    </div>
@endif

@if(empty($cart))
    <div class="card">
        <div class="card-body" style="text-align: center; padding: 3rem;">
            <i class="fas fa-shopping-cart" style="font-size: 4rem; color: #ccc; margin-bottom: 1rem;"></i>
            <h2 style="color: #1f2937; margin-bottom: 1rem;">Keranjang Kosong</h2>
            <p style="color: var(--secondary); margin-bottom: 2rem;">Belum ada produk di keranjang Anda.</p>
            <a href="/shop" class="btn btn-primary">
                <i class="fas fa-shopping-bag"></i> Mulai Belanja
            </a>
        </div>
    </div>
@else
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
        <div>
            <div class="card">
                <div class="card-header">
                    <h3 style="margin: 0; color: #1f2937;">Produk di Keranjang</h3>
                </div>
                <div class="card-body">
                    <div style="overflow-x: auto;">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th style="text-align: center;">Kuantitas</th>
                                    <th style="text-align: right;">Harga</th>
                                    <th style="text-align: right;">Subtotal</th>
                                    <th style="text-align: center;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cart as $itemId => $item)
                                    <tr>
                                        <td>
                                            <div style="display: flex; gap: 1rem; align-items: center;">
                                                <div class="product-thumbnail">
                                                    @if($item['gambar'])
                                                        <img src="{{ asset('gambar/' . $item['gambar']) }}" alt="{{ $item['nama_produk'] }}">
                                                    @else
                                                        <i class="fas fa-image"></i>
                                                    @endif
                                                </div>
                                                <div>
                                                    <strong>{{ $item['nama_produk'] }}</strong>
                                                </div>
                                            </div>
                                        </td>
                                        <td style="text-align: center;">
                                            <form method="POST" action="{{ route('cart.update', $itemId) }}" style="display: inline;">
                                                @csrf
                                                <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" 
                                                    style="width: 60px; padding: 0.5rem; border: 1px solid var(--border); border-radius: 6px;" 
                                                    onchange="this.form.submit()">
                                            </form>
                                        </td>
                                        <td style="text-align: right;">
                                            Rp {{ number_format($item['harga'], 0, ',', '.') }}
                                        </td>
                                        <td style="text-align: right; font-weight: 700;">
                                            Rp {{ number_format($item['harga'] * $item['quantity'], 0, ',', '.') }}
                                        </td>
                                        <td style="text-align: center;">
                                            <form method="POST" action="{{ route('cart.remove', $itemId) }}" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div>
            <div class="card">
                <div class="card-header">
                    <h3 style="margin: 0; color: #1f2937;">Ringkasan Pesanan</h3>
                </div>
                <div class="card-body">
                    <div style="margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 1px solid var(--border);">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.75rem;">
                            <span style="color: var(--secondary);">Subtotal:</span>
                            <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.75rem;">
                            <span style="color: var(--secondary);">Ongkir:</span>
                            <strong>Rp 0</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: var(--secondary);">Diskon:</span>
                            <strong style="color: var(--success);">Rp 0</strong>
                        </div>
                    </div>

                    <div style="margin-bottom: 2rem;">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-size: 1.125rem; color: #1f2937; font-weight: 600;">Total:</span>
                            <strong style="font-size: 1.5rem; color: var(--primary);">Rp {{ number_format($total, 0, ',', '.') }}</strong>
                        </div>
                    </div>

                    <button class="btn btn-success" style="width: 100%; justify-content: center; margin-bottom: 1rem;">
                        <a href="/orders/checkout" style="color: white; text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 0.5rem; width: 100%;">
                            <i class="fas fa-credit-card"></i> Lanjutkan Pembayaran
                        </a>
                    </button>

                    <a href="/shop" class="btn btn-outline" style="width: 100%; justify-content: center; text-align: center;">
                        <i class="fas fa-arrow-left"></i> Lanjut Belanja
                    </a>

                    <form method="POST" action="{{ route('cart.clear') }}" style="margin-top: 1rem;">
                        @csrf
                        <button type="submit" class="btn btn-outline" style="width: 100%; justify-content: center; color: var(--danger); border-color: var(--danger);"
                            onclick="return confirm('Yakin ingin mengosongkan keranjang?')">
                            <i class="fas fa-times"></i> Kosongkan Keranjang
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endif

@endsection
