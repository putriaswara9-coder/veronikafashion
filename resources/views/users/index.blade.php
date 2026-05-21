@extends('layouts.app')

@section('title', 'Kelola Pelanggan - VERONIKA Fashion')

@section('content')
<div class="page-header">
    <h1><i class="fas fa-users"></i> Kelola Pelanggan</h1>
    <p>Mengelola data pelanggan terdaftar</p>
</div>

<div class="card" style="margin-bottom: 2rem;">
    <div class="card-body">
        <div style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: center;">
            <input type="text" id="searchInput" placeholder="Cari pelanggan..." 
                style="flex: 1; min-width: 200px; padding: 0.75rem; border: 1px solid var(--border); border-radius: 8px;">
            <select style="padding: 0.75rem; border: 1px solid var(--border); border-radius: 8px;">
                <option>Semua Status</option>
                <option>Aktif</option>
                <option>Nonaktif</option>
            </select>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0; color: #1f2937;">Daftar Pelanggan</h3>
            <span style="background: #dbeafe; color: var(--primary); padding: 0.5rem 1rem; border-radius: 6px; font-weight: 500;">
                Total: {{ $customers->count() }}
            </span>
        </div>
    </div>
    <div class="card-body">
        <div style="overflow-x: auto;">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No. Telepon</th>
                        <th>Alamat</th>
                        <th>Bergabung</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $customer)
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 0.75rem;">
                                    <div style="width: 36px; height: 36px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: 600;">
                                        {{ substr($customer->name, 0, 1) }}
                                    </div>
                                    <span>{{ $customer->name }}</span>
                                </div>
                            </td>
                            <td>{{ $customer->email }}</td>
                            <td>{{ $customer->phone ?? '-' }}</td>
                            <td>{{ Str::limit($customer->address ?? '-', 30) }}</td>
                            <td>{{ $customer->created_at->format('d M Y') }}</td>
                            <td>
                                <span class="badge badge-success">Aktif</span>
                            </td>
                            <td>
                                <div style="display: flex; gap: 0.5rem;">
                                    <a href="/users/{{ $customer->id }}" class="btn btn-primary" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;">
                                        <i class="fas fa-eye"></i> Lihat
                                    </a>
                                    <a href="/users/{{ $customer->id }}/edit" class="btn btn-outline" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; color: var(--secondary); padding: 2rem;">
                                Tidak ada pelanggan ditemukan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
