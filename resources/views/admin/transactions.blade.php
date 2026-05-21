@extends('layouts.app')

@section('title', 'Laporan Transaksi - VERONIKA Fashion')

@section('content')
<div class="page-header">
    <h1><i class="fas fa-receipt"></i> Laporan Transaksi</h1>
    <p>Pantau semua transaksi dan penjualan</p>
</div>

<!-- Filter Card -->
<div class="card" style="margin-bottom: 2rem;">
    <div class="card-body">
        <form action="/transactions" method="GET" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem; align-items: flex-end;">
            <div>
                <label style="color: var(--secondary); font-size: 0.85rem; display: block; margin-bottom: 0.5rem; font-weight: 500;">Cari (Nama/ID)</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama pelanggan atau ID transaksi" 
                    style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 8px; font-size: 0.9rem;">
            </div>
            <div>
                <label style="color: var(--secondary); font-size: 0.85rem; display: block; margin-bottom: 0.5rem; font-weight: 500;">Dari Tanggal</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" 
                    style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 8px; font-size: 0.9rem;">
            </div>
            <div>
                <label style="color: var(--secondary); font-size: 0.85rem; display: block; margin-bottom: 0.5rem; font-weight: 500;">Sampai Tanggal</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" 
                    style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 8px; font-size: 0.9rem;">
            </div>
            <div>
                <label style="color: var(--secondary); font-size: 0.85rem; display: block; margin-bottom: 0.5rem; font-weight: 500;">Status</label>
                <select name="status" style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 8px; font-size: 0.9rem;">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="processing" {{ request('status') === 'processing' ? 'selected' : '' }}>Processing</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            <div>
                <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 0.75rem;">
                    <i class="fas fa-search"></i> Cari
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Transactions Table -->
<div class="card">
    <div class="card-header">
        <h3 style="margin: 0; color: #1f2937;">Daftar Transaksi ({{ $transactions->total() }})</h3>
    </div>
    <div class="card-body">
        @if($transactions->count() > 0)
            <div style="overflow-x: auto;">
                <table class="table" style="width: 100%; border-collapse: collapse;">
                    <thead style="background: #f8fafc;">
                        <tr>
                            <th style="padding: 1rem; text-align: left; font-weight: 600; color: #1f2937; border-bottom: 2px solid var(--border);">ID Transaksi</th>
                            <th style="padding: 1rem; text-align: left; font-weight: 600; color: #1f2937; border-bottom: 2px solid var(--border);">Pelanggan</th>
                            <th style="padding: 1rem; text-align: left; font-weight: 600; color: #1f2937; border-bottom: 2px solid var(--border);">Tanggal</th>
                            <th style="padding: 1rem; text-align: right; font-weight: 600; color: #1f2937; border-bottom: 2px solid var(--border);">Total</th>
                            <th style="padding: 1rem; text-align: center; font-weight: 600; color: #1f2937; border-bottom: 2px solid var(--border);">Status</th>
                            <th style="padding: 1rem; text-align: center; font-weight: 600; color: #1f2937; border-bottom: 2px solid var(--border);">Pengiriman</th>
                            <th style="padding: 1rem; text-align: center; font-weight: 600; color: #1f2937; border-bottom: 2px solid var(--border);">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transactions as $transaction)
                            <tr style="border-bottom: 1px solid var(--border); transition: background 0.3s;">
                                <td style="padding: 1rem; color: #1f2937; font-weight: 600;">#{{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}</td>
                                <td style="padding: 1rem; color: #64748b;">{{ $transaction->user->name ?? '-' }}</td>
                                <td style="padding: 1rem; color: #64748b;">{{ $transaction->created_at->format('d M Y H:i') }}</td>
                                <td style="padding: 1rem; text-align: right; color: var(--primary); font-weight: 600;">Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                                <td style="padding: 1rem; text-align: center;">
                                    @php
                                        $statusColors = [
                                            'pending' => ['bg' => '#dbeafe', 'color' => '#0c4a6e'],
                                            'processing' => ['bg' => '#fef3c7', 'color' => '#92400e'],
                                            'completed' => ['bg' => '#d1fae5', 'color' => '#065f46'],
                                            'cancelled' => ['bg' => '#fee2e2', 'color' => '#991b1b']
                                        ];
                                        $statusMap = ['pending' => 'Pending', 'processing' => 'Processing', 'completed' => 'Completed', 'cancelled' => 'Cancelled'];
                                    @endphp
                                    <span class="badge" style="background: {{ $statusColors[$transaction->status]['bg'] ?? '#dbeafe' }}; color: {{ $statusColors[$transaction->status]['color'] ?? '#0c4a6e' }}; padding: 0.4rem 0.8rem; border-radius: 6px; font-weight: 500;">
                                        {{ $statusMap[$transaction->status] ?? $transaction->status }}
                                    </span>
                                </td>
                                <td style="padding: 1rem; text-align: center;">
                                    @php
                                        $shippingMap = ['pending' => 'Pending', 'in_transit' => 'Transit', 'delivered' => 'Delivered', 'returned' => 'Returned'];
                                    @endphp
                                    <small style="color: var(--secondary);">{{ $shippingMap[$transaction->shipping_status] ?? $transaction->shipping_status }}</small>
                                </td>
                                <td style="padding: 1rem; text-align: center;">
                                    <a href="/transactions/{{ $transaction->id }}" class="btn btn-primary" style="padding: 0.4rem 0.8rem; font-size: 0.85rem; display: inline-flex; align-items: center; gap: 0.3rem;">
                                        <i class="fas fa-eye"></i> Lihat
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div style="margin-top: 2rem; display: flex; justify-content: center;">
                {{ $transactions->links() }}
            </div>
        @else
            <div style="padding: 3rem; text-align: center; color: var(--secondary);">
                <i class="fas fa-inbox" style="font-size: 3rem; color: var(--border); margin-bottom: 1rem; display: block;"></i>
                <p style="margin: 0; font-size: 1.1rem;">Tidak ada transaksi ditemukan</p>
                @if(request()->filled(['search', 'date_from', 'date_to', 'status']))
                    <p style="margin: 0.5rem 0 0 0; font-size: 0.9rem;">Coba ubah filter pencarian Anda</p>
                @endif
            </div>
        @endif
    </div>
</div>

@endsection