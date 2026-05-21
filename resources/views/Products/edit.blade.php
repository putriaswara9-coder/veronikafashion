@extends('layouts.app')

@section('title', 'Edit Produk - VERONIKA Fashion')

@section('content')

<div class="page-header">
    <h1><i class="fas fa-edit"></i> Edit Produk</h1>
    <p>Perbarui informasi produk</p>
</div>

<div class="card" style="max-width: 800px;">
    <div class="card-header">
        <h3 style="margin: 0; color: #1f2937;">Edit Produk: {{ $product->nama_produk }}</h3>
    </div>
    <div class="card-body">
        <form action="/products/{{ $product->id }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1f2937;">Nama Produk <span style="color: var(--primary);">*</span></label>
                <input type="text" name="nama_produk" class="form-control" value="{{ $product->nama_produk }}"
                    style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 8px; font-size: 1rem;"
                    required>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1f2937;">Kategori <span style="color: var(--primary);">*</span></label>
                <select name="category_id" class="form-control" 
                    style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 8px; font-size: 1rem;"
                    required>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                            {{ $category->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1f2937;">Harga <span style="color: var(--primary);">*</span></label>
                    <input type="number" name="harga" class="form-control" value="{{ $product->harga }}"
                        style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 8px; font-size: 1rem;"
                        required min="0">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1f2937;">Stok <span style="color: var(--primary);">*</span></label>
                    <input type="number" name="stok" class="form-control" value="{{ $product->stok }}"
                        style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 8px; font-size: 1rem;"
                        required min="0">
                </div>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1f2937;">Deskripsi <span style="color: var(--primary);">*</span></label>
                <textarea name="deskripsi" class="form-control" 
                    style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 8px; font-size: 1rem; resize: vertical; min-height: 120px;"
                    required>{{ $product->deskripsi }}</textarea>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1f2937;">Gambar Produk</label>
                @if($product->gambar)
                    <div style="margin-bottom: 1rem;">
                        <p style="font-size: 0.85rem; color: var(--secondary); margin-bottom: 0.5rem;">Gambar saat ini:</p>
                        <div style="width: 150px; height: 150px; border-radius: 8px; overflow: hidden; border: 1px solid var(--border);">
                            <img src="{{ asset('gambar/' . $product->gambar) }}" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                    </div>
                @endif
                <div style="border: 2px dashed var(--border); border-radius: 8px; padding: 2rem; text-align: center; cursor: pointer; transition: all 0.3s;"
                    id="imageDropZone">
                    <i class="fas fa-cloud-upload-alt" style="font-size: 2rem; color: var(--secondary); margin-bottom: 0.5rem;"></i>
                    <p style="margin: 0.5rem 0; color: #1f2937; font-weight: 500;">Drag gambar ke sini atau</p>
                    <label style="color: var(--primary); cursor: pointer; text-decoration: underline;">
                        klik untuk memilih file baru
                        <input type="file" name="gambar" id="gambarInput" style="display: none;" accept="image/*">
                    </label>
                    <p style="margin: 0.5rem 0; font-size: 0.85rem; color: var(--secondary);">Format: JPG, PNG (Max: 5MB)</p>
                </div>
                <div id="imagePreview" style="margin-top: 1rem;"></div>
            </div>

            <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                <a href="/products" class="btn btn-outline">
                    <i class="fas fa-times"></i> Batal
                </a>
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save"></i> Perbarui Produk
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const imageDropZone = document.getElementById('imageDropZone');
    const gambarInput = document.getElementById('gambarInput');
    const imagePreview = document.getElementById('imagePreview');

    // Click to select file
    imageDropZone.addEventListener('click', () => gambarInput.click());

    // Drag and drop
    imageDropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        imageDropZone.style.backgroundColor = '#f0f0f0';
        imageDropZone.style.borderColor = 'var(--primary)';
    });

    imageDropZone.addEventListener('dragleave', () => {
        imageDropZone.style.backgroundColor = 'transparent';
        imageDropZone.style.borderColor = 'var(--border)';
    });

    imageDropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        imageDropZone.style.backgroundColor = 'transparent';
        imageDropZone.style.borderColor = 'var(--border)';
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            gambarInput.files = files;
            previewImage();
        }
    });

    // File input change
    gambarInput.addEventListener('change', previewImage);

    function previewImage() {
        const file = gambarInput.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = (e) => {
                imagePreview.innerHTML = `
                    <div style="position: relative; display: inline-block; width: 150px; height: 150px; border-radius: 8px; overflow: hidden; border: 1px solid var(--border);">
                        <img src="${e.target.result}" style="width: 100%; height: 100%; object-fit: cover;">
                        <button type="button" onclick="resetImage()" style="position: absolute; top: 5px; right: 5px; background: rgba(0,0,0,0.7); color: white; border: none; border-radius: 50%; width: 30px; height: 30px; cursor: pointer; font-size: 16px;">
                            ✕
                        </button>
                    </div>
                `;
            };
            reader.readAsDataURL(file);
        }
    }

    function resetImage() {
        gambarInput.value = '';
        imagePreview.innerHTML = '';
    }
</script>

@endsection