@extends('layouts.app')

@section('title', 'Pesanan - VERONIKA Fashion')

@section('content')
<div class="page-header">
    <h1><i class="fas fa-check-circle" style="color: var(--success);"></i> Pesanan Berhasil</h1>
    <p>Terima kasih telah berbelanja di VERONIKA Fashion</p>
</div>

<!-- Success Message -->
<div style="max-width: 900px; margin: 0 auto;">
    <div style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 2rem; border-radius: 12px; text-align: center; margin-bottom: 2rem;">
        <div style="font-size: 3rem; margin-bottom: 1rem;">
            <i class="fas fa-check-circle"></i>
        </div>
        <h2 style="margin: 0 0 1rem 0;">Pesanan Berhasil Dibuat!</h2>
        <p style="margin: 0; opacity: 0.9;">Nomor Pesanan: <strong>#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</strong></p>
    </div>

    <!-- Order Details -->
    <div class="card">
        <div class="card-body">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
                <div>
                    <h3 style="color: #1f2937; margin-bottom: 1rem;">Informasi Pengiriman</h3>
                    <div style="background: #f8fafc; padding: 1rem; border-radius: 8px;">
                        <p style="margin: 0.5rem 0; color: var(--secondary);"><strong style="color: #1f2937;">Alamat:</strong></p>
                        <p style="margin: 0 0 1rem 0; color: #1f2937;">{{ $order->shipping_address }}</p>
                        <p style="margin: 0.5rem 0; color: var(--secondary);"><strong style="color: #1f2937;">Status Pengiriman:</strong></p>
                        <div style="display: inline-block; background: var(--warning); color: white; padding: 0.5rem 1rem; border-radius: 6px; font-size: 0.9rem;">
                            {{ ucfirst($order->shipping_status) }}
                        </div>
                    </div>
                </div>

                <div>
                    <h3 style="color: #1f2937; margin-bottom: 1rem;">Detail Pesanan</h3>
                    <div style="background: #f8fafc; padding: 1rem; border-radius: 8px;">
                        <p style="margin: 0.5rem 0;">
                            <span style="color: var(--secondary);">Tanggal Pesanan:</span>
                            <strong style="color: #1f2937; float: right;">{{ $order->created_at->format('d M Y H:i') }}</strong>
                        </p>
                        <p style="margin: 0.5rem 0;">
                            <span style="color: var(--secondary);">Total Harga:</span>
                            <strong style="color: var(--primary); float: right; font-size: 1.2rem;">Rp {{ number_format($order->total, 0, ',', '.') }}</strong>
                        </p>
                        <p style="margin-top: 1rem;">
                            <span style="color: var(--secondary);">Status Pesanan:</span>
                            <strong style="color: #1f2937; float: right; background: #fef3c7; padding: 0.5rem 1rem; border-radius: 6px;">
                                {{ ucfirst($order->status) }}
                            </strong>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Order Items -->
            <h3 style="color: #1f2937; margin-bottom: 1rem;">Produk yang Dipesan</h3>
            <div style="border: 1px solid var(--border); border-radius: 8px; overflow: hidden;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #f8fafc; border-bottom: 1px solid var(--border);">
                            <th style="padding: 1rem; text-align: left; color: #1f2937; font-weight: 600;">Produk</th>
                            <th style="padding: 1rem; text-align: center; color: #1f2937; font-weight: 600;">Jumlah</th>
                            <th style="padding: 1rem; text-align: right; color: #1f2937; font-weight: 600;">Harga Satuan</th>
                            <th style="padding: 1rem; text-align: right; color: #1f2937; font-weight: 600;">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->orderItems as $item)
                            <tr style="border-bottom: 1px solid var(--border);">
                                <td style="padding: 1rem; color: #1f2937;">{{ $item->product->nama_produk }}</td>
                                <td style="padding: 1rem; text-align: center; color: var(--secondary);">{{ $item->quantity }}</td>
                                <td style="padding: 1rem; text-align: right; color: var(--secondary);">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td style="padding: 1rem; text-align: right; color: var(--primary); font-weight: 600;">
                                    Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Action Buttons -->
            <div style="margin-top: 2rem; display: flex; gap: 1rem;">
                <a href="/orders" class="btn btn-primary">
                    <i class="fas fa-list"></i> Lihat Pesanan Saya
                </a>
                <a href="/shop" class="btn btn-outline">
                    <i class="fas fa-shopping-bag"></i> Lanjut Belanja
                </a>
            </div>

            <!-- Info Box -->
            <div style="background: #dbeafe; padding: 1.5rem; border-radius: 8px; margin-top: 2rem; border-left: 4px solid var(--primary);">
                <h4 style="color: #1e40af; margin-top: 0;">
                    <i class="fas fa-envelope"></i> Kami Telah Mengirim Email Konfirmasi
                </h4>
                <p style="color: #1e40af; margin-bottom: 0;">
                    Email konfirmasi pesanan telah dikirim ke {{ auth()->user()->email }}. Silakan cek email Anda untuk detail lengkap.
                </p>
            </div>
        </div>
    </div>
</div>

@endsection
