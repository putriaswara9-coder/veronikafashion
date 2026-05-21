@extends('layouts.app')

@section('title', 'Edit Tim - VERONIKA Fashion')

@section('content')
<div class="page-header">
    <h1><i class="fas fa-user-edit"></i> Edit Anggota Tim</h1>
    <p>Perbarui informasi anggota tim produksi</p>
</div>

<div class="card" style="max-width: 700px;">
    <div class="card-body">
        <form action="/admin/team/{{ $member->id }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-weight: 500; margin-bottom: 0.5rem; color: #1f2937;">
                    Nama <span style="color: var(--danger);">*</span>
                </label>
                <input type="text" name="name" value="{{ $member->name }}" required
                    style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 8px; font-size: 1rem;">
                @error('name')
                    <span style="color: var(--danger); font-size: 0.85rem;">{{ $message }}</span>
                @enderror
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-weight: 500; margin-bottom: 0.5rem; color: #1f2937;">
                    Posisi <span style="color: var(--danger);">*</span>
                </label>
                <input type="text" name="position" value="{{ $member->position }}" required
                    style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 8px; font-size: 1rem;">
                @error('position')
                    <span style="color: var(--danger); font-size: 0.85rem;">{{ $message }}</span>
                @enderror
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-weight: 500; margin-bottom: 0.5rem; color: #1f2937;">
                    Icon Font Awesome <span style="color: var(--danger);">*</span>
                </label>
                <input type="text" name="icon" value="{{ $member->icon }}" required
                    style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 8px; font-size: 1rem;">
                <small style="color: var(--secondary); display: block; margin-top: 0.5rem;">
                    Lihat di <a href="https://fontawesome.com/icons" target="_blank" style="color: var(--primary);">FontAwesome Icons</a>
                </small>
                @error('icon')
                    <span style="color: var(--danger); font-size: 0.85rem;">{{ $message }}</span>
                @enderror
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-weight: 500; margin-bottom: 0.5rem; color: #1f2937;">
                    Deskripsi
                </label>
                <textarea name="description" rows="3"
                    style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 8px; font-size: 1rem; resize: vertical;">{{ $member->description }}</textarea>
                @error('description')
                    <span style="color: var(--danger); font-size: 0.85rem;">{{ $message }}</span>
                @enderror
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-weight: 500; margin-bottom: 0.5rem; color: #1f2937;">
                    Email
                </label>
                <input type="email" name="email" value="{{ $member->email }}"
                    style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 8px; font-size: 1rem;">
                @error('email')
                    <span style="color: var(--danger); font-size: 0.85rem;">{{ $message }}</span>
                @enderror
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-weight: 500; margin-bottom: 0.5rem; color: #1f2937;">
                    Nomor Telepon
                </label>
                <input type="text" name="phone" value="{{ $member->phone }}"
                    style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 8px; font-size: 1rem;">
                @error('phone')
                    <span style="color: var(--danger); font-size: 0.85rem;">{{ $message }}</span>
                @enderror
            </div>

            <div style="margin-bottom: 2rem;">
                <label style="display: block; font-weight: 500; margin-bottom: 0.5rem; color: #1f2937;">
                    Foto Profil
                </label>

                @if($member->image && file_exists(public_path('gambar/' . $member->image)))
                    <div style="margin-bottom: 1rem; text-align: center;">
                        <p style="color: var(--secondary); font-size: 0.9rem; margin: 0 0 0.5rem 0;">Foto Saat Ini:</p>
                        <img src="/gambar/{{ $member->image }}" alt="{{ $member->name }}" 
                            style="max-width: 150px; max-height: 150px; border-radius: 8px; border: 2px solid var(--primary);">
                    </div>
                @endif

                <div style="border: 2px dashed var(--border); border-radius: 8px; padding: 2rem; text-align: center; cursor: pointer;" id="imageDropZone">
                    <i class="fas fa-cloud-upload-alt" style="font-size: 2rem; color: var(--primary); margin-bottom: 1rem; display: block;"></i>
                    <p style="margin: 0.5rem 0; color: #1f2937;">Drag dan drop foto baru atau klik untuk memilih</p>
                    <small style="color: var(--secondary);">JPG, PNG, GIF (Max 2MB)</small>
                    <input type="file" name="image" accept="image/*" style="display: none;" id="imageInput">
                </div>
                <div id="imagePreview" style="margin-top: 1rem; display: none; text-align: center;">
                    <p style="color: var(--secondary); font-size: 0.9rem; margin: 0 0 0.5rem 0;">Preview Foto Baru:</p>
                    <img id="previewImg" src="" alt="Preview" style="max-width: 150px; max-height: 150px; border-radius: 8px; border: 2px solid var(--primary);">
                    <p id="fileName" style="margin: 0.5rem 0; color: var(--secondary); font-size: 0.9rem;"></p>
                </div>
                @error('image')
                    <span style="color: var(--danger); font-size: 0.85rem;">{{ $message }}</span>
                @enderror
            </div>

            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary" style="flex: 1; padding: 0.75rem; justify-content: center;">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
                <a href="/admin/team" class="btn btn-outline" style="flex: 1; padding: 0.75rem; text-align: center; justify-content: center;">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    const imageDropZone = document.getElementById('imageDropZone');
    const imageInput = document.getElementById('imageInput');
    const imagePreview = document.getElementById('imagePreview');
    const previewImg = document.getElementById('previewImg');
    const fileName = document.getElementById('fileName');

    imageDropZone.addEventListener('click', () => imageInput.click());

    imageDropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        imageDropZone.style.backgroundColor = '#f0f0f0';
    });

    imageDropZone.addEventListener('dragleave', () => {
        imageDropZone.style.backgroundColor = 'transparent';
    });

    imageDropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        imageDropZone.style.backgroundColor = 'transparent';
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            imageInput.files = files;
            showPreview();
        }
    });

    imageInput.addEventListener('change', showPreview);

    function showPreview() {
        const file = imageInput.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = (e) => {
                previewImg.src = e.target.result;
                fileName.textContent = file.name;
                imagePreview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    }
</script>

@endsection
