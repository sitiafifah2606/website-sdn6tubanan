@extends('layouts.admin')

@section('title', 'Tambah Guru - Admin SDN 6 Tubanan')
@section('page-title', 'Tambah Guru')

@section('styles')
<style>
    .form-container {
        max-width: 800px;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        color: var(--primary);
        font-weight: 600;
    }

    .form-group label .required {
        color: #dc3545;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 0.8rem;
        border: 2px solid var(--cream);
        border-radius: 8px;
        font-family: 'Poppins', sans-serif;
        transition: all 0.3s ease;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: var(--secondary);
    }

    .form-group textarea {
        min-height: 120px;
        resize: vertical;
    }

    .form-group small {
        display: block;
        margin-top: 0.3rem;
        color: var(--secondary);
        font-size: 0.85rem;
    }

    .error-message {
        color: #dc3545;
        font-size: 0.85rem;
        margin-top: 0.3rem;
    }

    .form-actions {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
    }

    .btn {
        padding: 0.8rem 2rem;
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

    .btn-primary {
        background: var(--primary);
        color: var(--white);
    }

    .btn-secondary {
        background: var(--cream);
        color: var(--primary);
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px var(--shadow);
    }

    .foto-preview {
        margin-top: 1rem;
        display: none;
    }

    .foto-preview img {
        max-width: 200px;
        border-radius: 10px;
        box-shadow: 0 5px 15px var(--shadow);
    }
</style>
@endsection

@section('content')
<div class="form-container">
    @if($errors->any())
    <div class="alert alert-error" style="margin-bottom: 2rem;">
        <i class="fas fa-exclamation-circle"></i>
        <div>
            <strong>Terjadi kesalahan:</strong>
            <ul style="margin-top: 0.5rem; padding-left: 1.5rem;">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif

    <form action="{{ route('admin.guru.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label for="nip">NIP <span class="required">*</span></label>
            <input type="text" id="nip" name="nip" value="{{ old('nip') }}" required>
            <small>Nomor Induk Pegawai</small>
            @error('nip')
            <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="name">Nama Lengkap <span class="required">*</span></label>
            <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required>
            @error('nama')
            <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="jabatan">Jabatan <span class="required">*</span></label>
            <select id="jabatan" name="jabatan" required>
                <option value="">-- Pilih Jabatan --</option>
                <option value="Kepala Sekolah" {{ old('jabatan') == 'Kepala Sekolah' ? 'selected' : '' }}>Kepala Sekolah</option>
                <option value="Guru Kelas" {{ old('jabatan') == 'Guru Kelas' ? 'selected' : '' }}>Guru Kelas</option>
                <option value="Guru Mata Pelajaran" {{ old('jabatan') == 'Guru Mata Pelajaran' ? 'selected' : '' }}>Guru Mata Pelajaran</option>
                <option value="Guru Olahraga" {{ old('jabatan') == 'Guru Olahraga' ? 'selected' : '' }}>Guru Olahraga</option>
                <option value="Guru Agama" {{ old('jabatan') == 'Guru Agama' ? 'selected' : '' }}>Guru Agama</option>
                <option value="Tenaga Administrasi" {{ old('jabatan') == 'Tenaga Administrasi' ? 'selected' : '' }}>Tenaga Administrasi</option>
                <option value="Penjaga Sekolah" {{ old('jabatan') == 'Penjaga Sekolah' ? 'selected' : '' }}>Penjaga Sekolah</option>
            </select>
            @error('jabatan')
            <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="mata_pelajaran">Mata Pelajaran</label>
            <input type="text" id="mata_pelajaran" name="mata_pelajaran" value="{{ old('mata_pelajaran') }}">
            <small>Kosongkan jika tidak mengajar mata pelajaran tertentu</small>
            @error('mata_pelajaran')
            <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="pendidikan">Pendidikan Terakhir <span class="required">*</span></label>
            <select id="pendidikan" name="pendidikan" required>
                <option value="">-- Pilih Pendidikan --</option>
                <option value="S2" {{ old('pendidikan') == 'S2' ? 'selected' : '' }}>S2 (Magister)</option>
                <option value="S1" {{ old('pendidikan') == 'S1' ? 'selected' : '' }}>S1 (Sarjana)</option>
                <option value="D3" {{ old('pendidikan') == 'D3' ? 'selected' : '' }}>D3 (Diploma)</option>
                <option value="SMA/SMK" {{ old('pendidikan') == 'SMA/SMK' ? 'selected' : '' }}>SMA/SMK</option>
            </select>
            @error('pendidikan')
            <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="foto">Foto</label>
            <input type="file" id="foto" name="foto" accept="image/*" onchange="previewFoto(event)">
            <small>Format: JPG, JPEG, PNG, WEBP, GIF. Maksimal 5MB</small>
            @error('foto')
            <span class="error-message">{{ $message }}</span>
            @enderror
            <div class="foto-preview" id="fotoPreview">
                <img src="" alt="Preview" id="previewFoto">
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan
            </button>
            <a href="{{ route('admin.guru.index') }}" class="btn btn-secondary">
                <i class="fas fa-times"></i> Batal
            </a>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
    function previewFoto(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('previewFoto').src = e.target.result;
                document.getElementById('fotoPreview').style.display = 'block';
            }
            reader.readAsDataURL(file);
        }
    }
</script>
@endsection