@extends('layouts.app')

@section('title', 'Profil Saya - VERONIKA Fashion')

@section('content')
<div class="page-header">
    <h1><i class="fas fa-user-circle"></i> Profil Saya</h1>
    <p>Kelola informasi akun dan preferensi Anda</p>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem;">
    <div class="card">
        <div class="card-header">
            <h3 style="margin: 0; color: #1f2937;">Informasi Pribadi</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="/profile/update">
                @csrf

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                    <div class="form-group">
                        <label style="color: var(--secondary); font-size: 0.85rem; margin: 0 0 0.5rem 0;">Nama Depan</label>
                        <input type="text" name="first_name" value="{{ auth()->user()->name }}" required
                            style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 8px;">
                    </div>

                    <div class="form-group">
                        <label style="color: var(--secondary); font-size: 0.85rem; margin: 0 0 0.5rem 0;">Email</label>
                        <input type="email" name="email" value="{{ auth()->user()->email }}" required
                            style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 8px;">
                    </div>

                    <div class="form-group">
                        <label style="color: var(--secondary); font-size: 0.85rem; margin: 0 0 0.5rem 0;">No. Telepon</label>
                        <input type="tel" name="phone" value="{{ auth()->user()->phone ?? '' }}"
                            style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 8px;">
                    </div>

                    <div class="form-group">
                        <label style="color: var(--secondary); font-size: 0.85rem; margin: 0 0 0.5rem 0;">Kota</label>
                        <input type="text" name="city" value="{{ auth()->user()->city ?? '' }}"
                            style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 8px;">
                    </div>
                </div>

                <div class="form-group" style="margin-top: 1.5rem;">
                    <label style="color: var(--secondary); font-size: 0.85rem; margin: 0 0 0.5rem 0;">Alamat Lengkap</label>
                    <textarea name="address" rows="3"
                        style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 8px;">{{ auth()->user()->address ?? '' }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary" style="margin-top: 1.5rem;">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
            </form>
        </div>
    </div>

    <div>
        <div class="card" style="margin-bottom: 1.5rem;">
            <div class="card-header">
                <h3 style="margin: 0; color: #1f2937;">Avatar</h3>
            </div>
            <div class="card-body" style="text-align: center;">
                <div style="width: 100px; height: 100px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 2rem; margin: 0 auto 1rem;">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </div>
                <p style="color: var(--secondary); margin: 0;">{{ auth()->user()->name }}</p>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 style="margin: 0; color: #1f2937;">Keamanan</h3>
            </div>
            <div class="card-body">
                <a href="/profile/change-password" class="btn btn-primary" style="width: 100%; justify-content: center;">
                    <i class="fas fa-key"></i> Ubah Password
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    @media (max-width: 768px) {
        [style*="grid-template-columns: 2fr 1fr"] {
            grid-template-columns: 1fr !important;
        }
    }
</style>

@endsection
