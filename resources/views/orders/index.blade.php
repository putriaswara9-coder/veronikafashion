@extends('layouts.app')

@section('title', 'Pesanan Saya - VERONIKA Fashion')

@section('content')
<div class="page-header">
    <h1><i class="fas fa-receipt"></i> Pesanan Saya</h1>
    <p>Lihat riwayat pesanan Anda</p>
</div>

@if($orders->isEmpty())
    <div class="card">
        <div class="card-body" style="text-align: center; padding: 3rem;">
            <i class="fas fa-inbox" style="font-size: 4rem; color: #ccc; margin-bottom: 1rem;"></i>
            <h2 style="color: #1f2937; margin-bottom: 1rem;">Belum Ada Pesanan</h2>
            <p style="color: var(--secondary); margin-bottom: 2rem;">Anda belum melakukan pemesanan apapun.</p>
            <a href="/shop" class="btn btn-primary">
                <i class="fas fa-shopping-bag"></i> Mulai Belanja
            </a>
        </div>
    </div>
@else
    <div class="grid grid-4">
        @foreach($orders as $order)
            <a href="/orders/{{ $order->id }}" style="text-decoration: none;">
                <div class="card" style="cursor: pointer; transition: all 0.3s; border: none; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                    <div class="card-body">
                        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                            <div>
                                <h3 style="margin: 0 0 0.5rem 0; color: #1f2937; font-size: 1rem;">
                                    #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}
                                </h3>
                                <small style="color: var(--secondary);">{{ $order->created_at->format('d M Y H:i') }}</small>
                            </div>
                            <div style="background: var(--primary); color: white; padding: 0.4rem 0.8rem; border-radius: 6px; font-size: 0.8rem;">
                                {{ ucfirst($order->status) }}
                            </div>
                        </div>

                        <div style="border-top: 1px solid var(--border); padding-top: 1rem;">
                            <p style="margin: 0.5rem 0; color: var(--secondary); font-size: 0.9rem;">
                                <strong>{{ $order->orderItems->count() }}</strong> produk
                            </p>
                            <p style="margin: 0.5rem 0; color: #1f2937; font-weight: 600;">
                                Total: <strong style="color: var(--primary); font-size: 1.1rem;">
                                    Rp {{ number_format($order->total, 0, ',', '.') }}
                                </strong>
                            </p>
                        </div>

                        <div style="margin-top: 1rem; display: flex; gap: 0.5rem;">
                            <span style="flex: 1; padding: 0.4rem 0.8rem; background: #f0f9ff; color: #0369a1; border-radius: 4px; font-size: 0.8rem; text-align: center;">
                                <i class="fas fa-{{ $order->shipping_status === 'pending' ? 'hourglass' : 'check' }}"></i>
                                {{ ucfirst($order->shipping_status) }}
                            </span>
                        </div>
                    </div>
                </div>
            </a>
        @endforeach
    </div>

    <div style="margin-top: 2rem;">
        {{ $orders->links() }}
    </div>
@endif

@endsection\n