@extends('layouts.app')

@section('title', 'Tim Produksi - VERONIKA Fashion')

@section('content')
<div class="page-header">
    <h1><i class="fas fa-users"></i> Tim Produksi</h1>
    <p>Kelola informasi tim perusahaan</p>
</div>

<!-- Add Team Button -->
<div style="margin-bottom: 2rem;">
    <a href="/admin/team/create" class="btn btn-primary" style="padding: 0.75rem 1.5rem; display: inline-flex; align-items: center; gap: 0.5rem;">
        <i class="fas fa-plus"></i> Tambah Anggota Tim
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success" style="background: #d1fae5; color: #065f46; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; border-left: 4px solid #10b981;">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
@endif

<div style="max-width: 1200px;">
    <div style="text-align: center; margin-bottom: 3rem;">
        <h2 style="font-size: 2rem; color: #1f2937; margin-bottom: 1rem;">Anggota Tim Produksi</h2>
        <p style="color: var(--secondary); font-size: 1.05rem;">
            Tim profesional yang berkomitmen memberikan layanan terbaik
        </p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 2rem;">
        @foreach($team as $member)
            <div class="card" style="border: none; box-shadow: 0 4px 12px rgba(0,0,0,0.08); transition: all 0.3s; overflow: hidden;">
                <div class="card-body">
                    <div style="display: flex; gap: 1.5rem; margin-bottom: 1.5rem;">
                        @if($member->image && file_exists(public_path('gambar/' . $member->image)))
                            <img src="/gambar/{{ $member->image }}" alt="{{ $member->name }}" 
                                style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; flex-shrink: 0; border: 3px solid var(--primary);">
                        @else
                            <div style="width: 100px; height: 100px; background: linear-gradient(135deg, var(--primary) 0%, #ec4899 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2rem; color: white; flex-shrink: 0;">
                                <i class="fas {{ $member->icon }}"></i>
                            </div>
                        @endif
                        <div style="flex: 1;">
                            <h3 style="color: #1f2937; margin: 0 0 0.5rem 0;">{{ $member->name }}</h3>
                            <div style="background: linear-gradient(135deg, var(--primary) 0%, #ec4899 100%); color: white; padding: 0.4rem 0.8rem; border-radius: 20px; font-size: 0.85rem; display: inline-block; margin-bottom: 0.5rem;">
                                {{ $member->position }}
                            </div>
                        </div>
                    </div>

                    <p style="color: var(--secondary); margin: 1rem 0; font-size: 0.9rem; line-height: 1.5;">
                        {{ $member->description }}
                    </p>

                    <div style="border-top: 1px solid var(--border); padding-top: 1rem; margin-top: 1rem;">
                        @if($member->email)
                            <p style="margin: 0.5rem 0; color: var(--secondary); font-size: 0.9rem;">
                                <i class="fas fa-envelope" style="color: var(--primary); margin-right: 0.5rem; width: 16px;"></i>
                                <a href="mailto:{{ $member->email }}" style="color: var(--primary); text-decoration: none;">
                                    {{ $member->email }}
                                </a>
                            </p>
                        @endif
                        @if($member->phone)
                            <p style="margin: 0.5rem 0; color: var(--secondary); font-size: 0.9rem;">
                                <i class="fas fa-phone" style="color: var(--primary); margin-right: 0.5rem; width: 16px;"></i>
                                <a href="tel:{{ $member->phone }}" style="color: var(--primary); text-decoration: none;">
                                    {{ $member->phone }}
                                </a>
                            </p>
                        @endif
                    </div>

                    <!-- Action Buttons -->
                    <div style="display: flex; gap: 0.75rem; margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid var(--border);">
                        <a href="/admin/team/{{ $member->id }}/edit" class="btn btn-primary" style="flex: 1; padding: 0.6rem; text-align: center; font-size: 0.9rem; justify-content: center;">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="/admin/team/{{ $member->id }}" method="POST" style="flex: 1;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" style="width: 100%; padding: 0.6rem; font-size: 0.9rem; display: flex; align-items: center; justify-content: center; gap: 0.5rem;" onclick="return confirm('Yakin ingin menghapus?');">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

@endsection
