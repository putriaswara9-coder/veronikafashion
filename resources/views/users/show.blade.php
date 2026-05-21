@extends('layouts.app')

@section('title', 'Detail Pelanggan - VERONIKA Fashion')

@section('content')
<div style="margin-bottom: 1rem;">
    <a href="/users" style="color: var(--primary); text-decoration: none;">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem;">
    <div class="card">
        <div class="card-header">
            <h3 style="margin: 0; color: #1f2937;">Informasi Pelanggan</h3>
        </div>
        <div class="card-body">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div>
                    <p style="color: var(--secondary); font-size: 0.85rem; margin: 0 0 0.25rem 0;">Nama</p>
                    <p style="color: #1f2937; font-weight: 500; margin: 0;">{{ $customer->name }}</p>
                </div>
                <div>
                    <p style="color: var(--secondary); font-size: 0.85rem; margin: 0 0 0.25rem 0;">Email</p>
                    <p style="color: #1f2937; font-weight: 500; margin: 0;">{{ $customer->email }}</p>
                </div>
                <div>
                    <p style="color: var(--secondary); font-size: 0.85rem; margin: 0 0 0.25rem 0;">No. Telepon</p>
                    <p style="color: #1f2937; font-weight: 500; margin: 0;">{{ $customer->phone ?? '-' }}</p>
                </div>
                <div>
                    <p style="color: var(--secondary); font-size: 0.85rem; margin: 0 0 0.25rem 0;">Bergabung</p>
                    <p style="color: #1f2937; font-weight: 500; margin: 0;">{{ $customer->created_at->format('d M Y H:i') }}</p>
                </div>
                <div style="grid-column: 1 / -1;">
                    <p style="color: var(--secondary); font-size: 0.85rem; margin: 0 0 0.25rem 0;">Alamat</p>
                    <p style="color: #1f2937; font-weight: 500; margin: 0;">{{ $customer->address ?? '-' }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 style="margin: 0; color: #1f2937;">Aksi</h3>
        </div>
        <div class="card-body">
            <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                <a href="/users/{{ $customer->id }}/edit" class="btn btn-primary" style="justify-content: center;">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <button onclick="resetPassword({{ $customer->id }})" class="btn btn-outline" style="justify-content: center;">
                    <i class="fas fa-key"></i> Reset Password
                </button>
                <form method="POST" action="/users/{{ $customer->id }}" style="display: flex; gap: 0.5rem;">
                    @method('DELETE')
                    @csrf
                    <button type="submit" class="btn btn-danger" style="justify-content: center; flex: 1;" 
                        onclick="return confirm('Yakin ingin menghapus pelanggan ini?')">
                        <i class="fas fa-trash"></i> Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function resetPassword(customerId) {
        alert('Fitur reset password akan segera tersedia');
    }
</script>

<style>
    @media (max-width: 768px) {
        [style*="grid-template-columns: 2fr 1fr"] {
            grid-template-columns: 1fr !important;
        }
    }
</style>

@endsection
