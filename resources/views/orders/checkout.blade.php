@extends('layouts.app')

@section('title', 'Checkout - VERONIKA Fashion')

@section('content')
<div class="page-header">
    <h1><i class="fas fa-credit-card"></i> Checkout</h1>
    <p>Selesaikan pembelian Anda</p>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem; max-width: 1200px;">
    <!-- Form Checkout -->
    <div class="card">
        <div class="card-body">
            <h3 style="margin-bottom: 1.5rem; color: #1f2937;">
                <i class="fas fa-map-marker-alt" style="color: var(--primary); margin-right: 0.5rem;"></i>
                Alamat Pengiriman
            </h3>
            <form action="/orders/store" method="POST">
                @csrf
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; font-weight: 500; margin-bottom: 0.5rem; color: #1f2937;">
                        Nama Penerima
                    </label>
                    <input type="text" name="name" value="{{ auth()->user()->name }}" 
                        style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 8px; font-size: 1rem;">
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; font-weight: 500; margin-bottom: 0.5rem; color: #1f2937;">
                        Nomor Telepon
                    </label>
                    <input type="tel" name="phone" placeholder="08xx-xxxx-xxxx" required
                        style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 8px; font-size: 1rem;">
                    @error('phone')
                        <span style="color: var(--danger); font-size: 0.85rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; font-weight: 500; margin-bottom: 0.5rem; color: #1f2937;">
                        Alamat Lengkap
                    </label>
                    <textarea name="shipping_address" required placeholder="Jalan, Nomor, Kelurahan, Kecamatan, Kota, Provinsi, Kode Pos"
                        style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 8px; font-size: 1rem; min-height: 120px;"></textarea>
                    @error('shipping_address')
                        <span style="color: var(--danger); font-size: 0.85rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; font-weight: 500; margin-bottom: 0.5rem; color: #1f2937;">
                        Catatan (Opsional)
                    </label>
                    <textarea name="notes" placeholder="Catatan khusus untuk pesanan Anda"
                        style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 8px; font-size: 1rem; min-height: 80px;"></textarea>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem; font-size: 1.1rem;">
                    <i class="fas fa-check-circle"></i> Pesan Sekarang
                </button>
                <a href="/cart" class="btn btn-outline" style="width: 100%; padding: 1rem; margin-top: 1rem; text-align: center;">
                    Kembali ke Keranjang
                </a>
            </form>
        </div>
    </div>

    <!-- Ringkasan Pesanan -->
    <div>
        <div class="card" style="position: sticky; top: 100px;">
            <div class="card-body">
                <h3 style="margin-bottom: 1.5rem; color: #1f2937;">Ringkasan Pesanan</h3>

                <div style="max-height: 400px; overflow-y: auto; margin-bottom: 1.5rem; padding-bottom: 1.5rem; border-bottom: 1px solid var(--border);">
                    @foreach($cart as $item)
                        <div style="display: flex; justify-content: space-between; margin-bottom: 1rem; align-items: center;">
                            <div>
                                <p style="font-weight: 500; margin: 0; color: #1f2937;">
                                    {{ Str::limit($item['nama_produk'], 20) }}
                                </p>
                                <small style="color: var(--secondary);">x {{ $item['quantity'] }}</small>
                            </div>
                            <strong style="color: var(--primary);">
                                Rp {{ number_format($item['harga'] * $item['quantity'], 0, ',', '.') }}
                            </strong>
                        </div>
                    @endforeach
                </div>

                <div style="space: 1rem;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid var(--border);">
                        <span style="color: var(--secondary);">Subtotal:</span>
                        <strong style="color: #1f2937;">Rp {{ number_format($total, 0, ',', '.') }}</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid var(--border);">
                        <span style="color: var(--secondary);">Ongkir:</span>
                        <strong style="color: #1f2937;">Rp 0</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 1.5rem;">
                        <span style="font-weight: 600; color: #1f2937;">Total:</span>
                        <strong style="font-size: 1.5rem; color: var(--primary);">
                            Rp {{ number_format($total, 0, ',', '.') }}
                        </strong>
                    </div>
                </div>

                <div style="background: #f0f9ff; padding: 1rem; border-radius: 8px; border-left: 4px solid var(--primary);">
                    <p style="margin: 0; font-size: 0.9rem; color: #0369a1;">
                        <i class="fas fa-info-circle"></i>
                        Kami akan mengirimkan produk Anda dalam waktu 1-2 hari kerja setelah pembayaran dikonfirmasi.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
