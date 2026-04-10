@extends('layouts.admin')

@section('title', 'Galeri - Admin SDN 6 Tubanan')
@section('page-title', 'Galeri')

@section('styles')
<style>
    .action-buttons {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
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
    .btn-primary:hover { background: var(--secondary); transform: translateY(-2px); }

    .btn-edit { background: #28a745; color: white; padding: 0.5rem 1rem; font-size: 0.9rem; }
    .btn-delete { background: #dc3545; color: white; padding: 0.5rem 1rem; font-size: 0.9rem; }

    .galeri-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 1.5rem;
    }

    .galeri-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
    }

    .galeri-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }

    .galeri-foto {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }

    .galeri-info {
        padding: 1rem;
    }

    .galeri-judul {
        font-weight: 600;
        color: var(--primary);
        margin-bottom: 0.5rem;
    }

    .galeri-kategori {
        display: inline-block;
        background: var(--cream);
        color: var(--primary);
        padding: 0.2rem 0.8rem;
        border-radius: 20px;
        font-size: 0.8rem;
        margin-bottom: 0.5rem;
    }

    .galeri-tanggal {
        font-size: 0.85rem;
        color: #888;
        margin-bottom: 1rem;
    }

    .galeri-actions {
        display: flex;
        gap: 0.5rem;
    }

    .alert {
        padding: 1rem 1.5rem;
        border-radius: 8px;
        margin-bottom: 1.5rem;
        font-weight: 500;
    }

    .alert-success {
        background: #d4edda;
        color: #155724;
    }

    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        color: var(--secondary);
    }

    .pagination {
        display: flex;
        justify-content: center;
        gap: 0.5rem;
        margin-top: 2rem;
    }

    .pagination a,
    .pagination span {
        padding: 0.6rem 1rem;
        background: var(--cream);
        color: var(--primary);
        text-decoration: none;
        border-radius: 5px;
    }

    .pagination .active {
        background: var(--primary);
        color: white;
    }
</style>
@endsection


@section('content')

<div class="action-buttons">
    <h2 style="color: var(--primary); font-size: 1.5rem;">Daftar Galeri</h2>

    <a href="{{ route('admin.galeri.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Foto
    </a>
</div>

@if(session('success'))
<div class="alert alert-success">
    <i class="fas fa-check-circle"></i>
    {{ session('success') }}
</div>
@endif


@if($galeri->count() > 0)

<div class="galeri-grid">

@foreach($galeri as $item)
<div class="galeri-card">

    {{-- ✅ GAMBAR SUDAH FIX TOTAL --}}
    <img src="{{ $item->photo_url }}"
         alt="{{ $item->judul }}"
         class="galeri-foto">

    <div class="galeri-info">

        <div class="galeri-judul">
            {{ $item->judul }}
        </div>

        @if($item->kategori)
            <span class="galeri-kategori">
                {{ $item->kategori }}
            </span>
        @endif

        @if($item->tanggal)
            <div class="galeri-tanggal">
                <i class="fas fa-calendar"></i>
                {{ $item->tanggal ? $item->tanggal->format('d M Y') : '-' }}
            </div>
        @endif

        <div class="galeri-actions">

            <a href="{{ route('admin.galeri.edit', $item->id) }}"
               class="btn btn-edit">
                <i class="fas fa-edit"></i> Edit
            </a>

            <form action="{{ route('admin.galeri.destroy', $item->id) }}"
                  method="POST"
                  onsubmit="return confirm('Yakin ingin menghapus foto ini?')">

                @csrf
                @method('DELETE')

                <button type="submit" class="btn btn-delete">
                    <i class="fas fa-trash"></i> Hapus
                </button>
            </form>

        </div>
    </div>
</div>
@endforeach

</div>


<div class="pagination">
    {{ $galeri->links() }}
</div>

@else

<div class="empty-state">
    <i class="fas fa-images"></i>
    <p style="font-size: 1.2rem;">Belum ada foto galeri</p>

    <a href="{{ route('admin.galeri.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Foto Pertama
    </a>
</div>

@endif

@endsection