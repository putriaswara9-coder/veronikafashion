@extends('layouts.app')

@section('title', 'Kelola Kategori - VERONIKA Fashion')

@section('content')
<div class="page-header">
    <h1><i class="fas fa-folder"></i> Kelola Kategori</h1>
    <p>Atur kategori produk untuk organisasi yang lebih baik</p>
</div>

<div style="margin-bottom: 2rem; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
    <input type="text" id="searchInput" placeholder="Cari kategori..." 
        style="flex: 1; min-width: 200px; padding: 0.75rem; border: 1px solid var(--border); border-radius: 8px;">
    <a href="/categories/create" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Kategori
    </a>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.5rem;">
    @forelse($categories as $category)
        <div class="card">
            <div class="card-body">
                <h3 style="color: #1f2937; margin-bottom: 0.5rem;">{{ $category->nama_kategori }}</h3>
                <p style="color: var(--secondary); font-size: 0.9rem; margin-bottom: 1rem; line-height: 1.5;">
                    {{ Str::limit($category->deskripsi, 100) }}
                </p>
                <div style="display: flex; gap: 0.5rem;">
                    <a href="/categories/{{ $category->id }}/edit" class="btn btn-primary" style="flex: 1; justify-content: center;">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <form method="POST" action="/categories/{{ $category->id }}" style="flex: 1;">
                        @method('DELETE')
                        @csrf
                        <button type="submit" class="btn btn-danger" style="width: 100%; justify-content: center;"
                            onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="card" style="grid-column: 1 / -1;">
            <div class="card-body" style="text-align: center; padding: 3rem;">
                <i class="fas fa-folder-open" style="font-size: 3rem; color: #ccc; margin-bottom: 1rem; display: block;"></i>
                <p style="color: var(--secondary); margin: 0;">Tidak ada kategori</p>
            </div>
        </div>
    @endforelse
</div>

@endsection