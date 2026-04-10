@extends('layouts.admin')

@section('title', 'Edit Prestasi - Admin SDN 6 Tubanan')
@section('page-title', 'Edit Prestasi')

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
        background: white;
    }

    .form-control:focus { outline: none; border-color: var(--primary); }
    .is-invalid { border-color: #dc3545; }
    .invalid-feedback { color: #dc3545; font-size: 0.85rem; margin-top: 0.3rem; }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }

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

    @media (max-width: 600px) {
        .form-row { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')
<div class="form-container">
    <div style="margin-bottom: 1.5rem;">
        <a href="{{ route('admin.prestasi.index') }}" class="btn btn-secondary">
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

    <form action="{{ route('admin.prestasi.update', $prestasi->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Judul Prestasi <span style="color:red">*</span></label>
            <input type="text" name="title" 
                   class="form-control @error('title') is-invalid @enderror"
                   value="{{ old('title', $prestasi->title) }}" 
                   placeholder="Contoh: Juara 1 Lomba Matematika">
            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Kategori <span style="color:red">*</span></label>
                <select name="category" class="form-control @error('category') is-invalid @enderror">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach(['Akademik', 'Olahraga', 'Seni', 'Agama', 'Lainnya'] as $cat)
                        <option value="{{ $cat }}" {{ old('category', $prestasi->category) == $cat ? 'selected' : '' }}>
                            {{ $cat }}
                        </option>
                    @endforeach
                </select>
                @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Tingkat <span style="color:red">*</span></label>
                <select name="level" class="form-control @error('level') is-invalid @enderror">
                    <option value="">-- Pilih Tingkat --</option>
                    @foreach(['Sekolah', 'Kecamatan', 'Kabupaten', 'Provinsi', 'Nasional'] as $lvl)
                        <option value="{{ $lvl }}" {{ old('level', $prestasi->level) == $lvl ? 'selected' : '' }}>
                            {{ $lvl }}
                        </option>
                    @endforeach
                </select>
                @error('level') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Nama Pemenang <span style="color:red">*</span></label>
                <input type="text" name="winner" 
                       class="form-control @error('winner') is-invalid @enderror"
                       value="{{ old('winner', $prestasi->winner) }}" 
                       placeholder="Nama siswa/tim">
                @error('winner') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Tanggal Prestasi</label>
                <input type="date" name="achievement_date" 
                       class="form-control @error('achievement_date') is-invalid @enderror"
                       value="{{ old('achievement_date', $prestasi->achievement_date ? $prestasi->achievement_date->format('Y-m-d') : '') }}">
                @error('achievement_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-group">
            <label>Foto</label>
            @if($prestasi->photo)
                <div>
                    <img src="{{ $prestasi->photo_url }}" 
                         alt="{{ $prestasi->title }}" 
                         class="foto-preview" id="preview">
                    <p style="font-size:0.85rem; color:#888;">Foto saat ini. Upload baru untuk mengganti.</p>
                </div>
            @else
                <img id="preview" style="display:none;" class="foto-preview">
            @endif
            <input type="file" name="photo" 
                   class="form-control @error('photo') is-invalid @enderror"
                   accept="image/*" onchange="previewFoto(this)">
            @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="description" 
                      class="form-control @error('description') is-invalid @enderror"
                      rows="4" 
                      placeholder="Deskripsi prestasi (opsional)">{{ old('description', $prestasi->description) }}</textarea>
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div style="display: flex; gap: 1rem;">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Update
            </button>
            <a href="{{ route('admin.prestasi.index') }}" class="btn btn-secondary">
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