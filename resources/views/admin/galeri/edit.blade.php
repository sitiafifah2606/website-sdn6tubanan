@extends('layouts.admin')

@section('title', 'Edit Foto - Admin SDN 6 Tubanan')
@section('page-title', 'Edit Foto Galeri')

@section('styles')
<style>
    .form-container { max-width: 700px; }

    .form-group { margin-bottom: 1.5rem; }

    .form-group label {
        display: block;
        font-weight: 600;
        color: var(--primary);
        margin-bottom: 0.5rem;
    }

    .form-control {
        width: 100%;
        padding: 0.8rem 1rem;
        border: 2px solid var(--cream);
        border-radius: 8px;
        font-size: 1rem;
        transition: border-color 0.3s ease;
        box-sizing: border-box;
    }

    .form-control:focus { outline: none; border-color: var(--primary); }
    .is-invalid { border-color: #dc3545; }
    .invalid-feedback { color: #dc3545; font-size: 0.85rem; margin-top: 0.3rem; }

    .btn {
        padding: 0.8rem 1.5rem;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.3s ease;
    }

    .btn-primary { background: var(--primary); color: var(--white); }
    .btn-primary:hover { background: var(--secondary); }
    .btn-secondary { background: #6c757d; color: white; }
    .btn-secondary:hover { background: #5a6268; }

    .foto-preview {
        width: 200px;
        height: 150px;
        object-fit: cover;
        border-radius: 8px;
        margin-bottom: 0.5rem;
    }
</style>
@endsection

@section('content')
<div class="form-container">
    <div style="margin-bottom: 1.5rem;">
        <a href="{{ route('admin.galeri.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    @if($errors->any())
        <div style="background:#f8d7da; color:#721c24; padding:1rem; border-radius:8px; margin-bottom:1.5rem;">
            <ul style="margin:0; padding-left:1.5rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.galeri.update', $galeri->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Judul Foto <span style="color:red">*</span></label>
            <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror"
                   value="{{ old('judul', $galeri->judul) }}" placeholder="Masukkan judul foto">
            @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Kategori</label>
            <input type="text" name="kategori" class="form-control @error('kategori') is-invalid @enderror"
                   value="{{ old('kategori', $galeri->kategori) }}" placeholder="Contoh: Kegiatan, Prestasi, dll">
            @error('kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Foto</label>
            @if($galeri->foto)
                <div>
                    <img src="{{ asset('storage/galeri/' . $galeri->foto) }}" 
                         alt="{{ $galeri->judul }}" class="foto-preview" id="preview">
                    <p style="font-size:0.85rem; color:#888;">Foto saat ini. Upload baru untuk mengganti.</p>
                </div>
            @else
                <img id="preview" style="display:none;" class="foto-preview">
            @endif
            <input type="file" name="foto" class="form-control @error('foto') is-invalid @enderror"
                   accept="image/*" onchange="previewFoto(this)">
            @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Tanggal</label>
            <input type="date" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror"
                   value="{{ old('tanggal', $galeri->tanggal ? $galeri->tanggal->format('Y-m-d') : '') }}">
            @error('tanggal') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror"
                      rows="4" placeholder="Deskripsi foto (opsional)">{{ old('deskripsi', $galeri->deskripsi) }}</textarea>
            @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div style="display: flex; gap: 1rem;">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Update
            </button>
            <a href="{{ route('admin.galeri.index') }}" class="btn btn-secondary">
                <i class="fas fa-times"></i> Batal
            </a>
        </div>
    </form>
</div>

<script>
function previewFoto(input) {
    const preview = document.getElementById('preview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = (e) => {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection