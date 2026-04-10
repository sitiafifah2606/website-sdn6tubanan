
@extends('layouts.admin')

@section('title', 'Data Prestasi - Admin SDN 6 Tubanan')
@section('page-title', 'Data Prestasi')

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
    .btn-edit:hover { background: #218838; }
    .btn-delete:hover { background: #c82333; }

    .alert { padding: 1rem 1.5rem; border-radius: 8px; margin-bottom: 1.5rem; font-weight: 500; }
    .alert-success { background: #d4edda; color: #155724; }

    .table-container { overflow-x: auto; }

    table { width: 100%; border-collapse: collapse; }

    th, td {
        padding: 1rem;
        text-align: left;
        border-bottom: 1px solid var(--cream);
    }

    th {
        background: var(--cream);
        color: var(--primary);
        font-weight: 600;
    }

    tr:hover { background: rgba(111, 78, 55, 0.05); }

    .prestasi-foto {
        width: 70px;
        height: 70px;
        object-fit: cover;
        border-radius: 10px;
    }

    .badge {
        display: inline-block;
        padding: 0.3rem 0.8rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .badge-level-nasional { background: #fff3cd; color: #856404; }
    .badge-level-provinsi { background: #cce5ff; color: #004085; }
    .badge-level-kabupaten { background: #d4edda; color: #155724; }
    .badge-level-kecamatan { background: #e2e3e5; color: #383d41; }
    .badge-level-sekolah { background: #f8d7da; color: #721c24; }

    .badge-category { background: rgba(111, 78, 55, 0.1); color: var(--primary); }

    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        color: var(--secondary);
    }

    .empty-state i { font-size: 4rem; margin-bottom: 1rem; }

    .pagination {
        display: flex;
        justify-content: center;
        gap: 0.5rem;
        margin-top: 2rem;
    }

    .pagination a, .pagination span {
        padding: 0.6rem 1rem;
        background: var(--cream);
        color: var(--primary);
        text-decoration: none;
        border-radius: 5px;
        transition: all 0.3s ease;
    }

    .pagination a:hover { background: var(--primary); color: var(--white); }
    .pagination .active { background: var(--primary); color: var(--white); }
</style>
@endsection

@section('content')
<div class="action-buttons">
    <h2 style="color: var(--primary); font-size: 1.5rem;">Daftar Prestasi</h2>
    <a href="{{ route('admin.prestasi.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Prestasi
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
@endif

@if($prestasi->count() > 0)
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Tingkat</th>
                <th>Pemenang</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($prestasi as $item)
            <tr>
                <td>{{ ($prestasi->currentPage() - 1) * $prestasi->perPage() + $loop->iteration }}</td>
                <td>
                    <img src="{{ $item->photo_url }}" alt="{{ $item->title }}" class="prestasi-foto">
                </td>
                <td>{{ $item->title }}</td>
                <td>
                    <span class="badge badge-category">{{ $item->category }}</span>
                </td>
                <td>
                    @php
                        $levelClass = match(strtolower($item->level)) {
                            'nasional' => 'badge-level-nasional',
                            'provinsi' => 'badge-level-provinsi',
                            'kabupaten' => 'badge-level-kabupaten',
                            'kecamatan' => 'badge-level-kecamatan',
                            default => 'badge-level-sekolah'
                        };
                    @endphp
                    <span class="badge {{ $levelClass }}">{{ $item->level }}</span>
                </td>
                <td>{{ $item->winner }}</td>
                <td>{{ $item->achievement_date ? $item->achievement_date->format('d M Y') : '-' }}</td>
                <td>
                    <div style="display: flex; gap: 0.5rem;">
                        <a href="{{ route('admin.prestasi.edit', $item->id) }}" class="btn btn-edit">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('admin.prestasi.destroy', $item->id) }}" method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus prestasi ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-delete">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@if($prestasi->hasPages())
<div class="pagination">
    @if($prestasi->onFirstPage())
        <span style="opacity:0.5;">&laquo; Prev</span>
    @else
        <a href="{{ $prestasi->previousPageUrl() }}">&laquo; Prev</a>
    @endif

    @foreach($prestasi->getUrlRange(1, $prestasi->lastPage()) as $page => $url)
        @if($page == $prestasi->currentPage())
            <span class="active">{{ $page }}</span>
        @else
            <a href="{{ $url }}">{{ $page }}</a>
        @endif
    @endforeach

    @if($prestasi->hasMorePages())
        <a href="{{ $prestasi->nextPageUrl() }}">Next &raquo;</a>
    @else
        <span style="opacity:0.5;">Next &raquo;</span>
    @endif
</div>
@endif

@else
<div class="empty-state">
    <i class="fas fa-trophy"></i>
    <p style="font-size: 1.2rem; margin-bottom: 1rem;">Belum ada data prestasi</p>
    <a href="{{ route('admin.prestasi.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Prestasi Pertama
    </a>
</div>
@endif
@endsection