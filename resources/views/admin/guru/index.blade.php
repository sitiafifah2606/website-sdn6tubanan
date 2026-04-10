@extends('layouts.admin')

@section('title', 'Data Guru - Admin SDN 6 Tubanan')
@section('page-title', 'Data Guru')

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

    .btn-primary {
        background: var(--primary);
        color: var(--white);
    }

    .btn-primary:hover {
        background: var(--secondary);
        transform: translateY(-2px);
    }

    .btn-edit {
        background: #28a745;
        color: white;
        padding: 0.5rem 1rem;
        font-size: 0.9rem;
    }

    .btn-delete {
        background: #dc3545;
        color: white;
        padding: 0.5rem 1rem;
        font-size: 0.9rem;
    }

    .btn-edit:hover {
        background: #218838;
    }

    .btn-delete:hover {
        background: #c82333;
    }

    .table-container {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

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

    tr:hover {
        background: rgba(111, 78, 55, 0.05);
    }

    .guru-foto-small {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 10px;
    }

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

    .pagination a:hover {
        background: var(--primary);
        color: var(--white);
    }

    .pagination .active {
        background: var(--primary);
        color: var(--white);
    }

    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        color: var(--secondary);
    }

    .empty-state i {
        font-size: 4rem;
        margin-bottom: 1rem;
    }
</style>
@endsection

@section('content')
<div class="action-buttons">
    <h2 style="color: var(--primary); font-size: 1.5rem;">Daftar Guru</h2>
    <a href="{{ route('admin.guru.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Guru
    </a>
</div>

@if($guru->count() > 0)
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>NIP</th>
                <th>Nama</th>
                <th>Jabatan</th>
                <th>Mata Pelajaran</th>
                <th>Pendidikan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($guru as $index => $item)
            <tr>
                <td>{{ ($guru->currentPage() - 1) * $guru->perPage() + $loop->iteration }}</td>
               <td>
    {{ asset('storage/guru/' . $item->foto) }}
    <img src="{{ asset('storage/guru/' . $item->foto) }}" width="60">
</td>
                <td>{{ $item->nip }}</td>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->jabatan }}</td>
                <td>{{ $item->mata_pelajaran ?? '-' }}</td>
                <td>{{ $item->pendidikan }}</td>
                <td>
                    <div style="display: flex; gap: 0.5rem;">
                        <a href="{{ route('admin.guru.edit', $item->id) }}" class="btn btn-edit">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('admin.guru.destroy', $item->id) }}" method="POST" 
                              onsubmit="return confirm('Yakin ingin menghapus data guru ini?')">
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

<!-- Pagination -->
@if($guru->hasPages())
<div class="pagination">
    @if($guru->onFirstPage())
        <span style="opacity: 0.5;">&laquo; Prev</span>
    @else
        <a href="{{ $guru->previousPageUrl() }}">&laquo; Prev</a>
    @endif

    @foreach($guru->getUrlRange(1, $guru->lastPage()) as $page => $url)
        @if($page == $guru->currentPage())
            <span class="active">{{ $page }}</span>
        @else
            <a href="{{ $url }}">{{ $page }}</a>
        @endif
    @endforeach

    @if($guru->hasMorePages())
        <a href="{{ $guru->nextPageUrl() }}">Next &raquo;</a>
    @else
        <span style="opacity: 0.5;">Next &raquo;</span>
    @endif
</div>
@endif

@else
<div class="empty-state">
    <i class="fas fa-users"></i>
    <p style="font-size: 1.2rem; margin-bottom: 1rem;">Belum ada data guru</p>
    <a href="{{ route('admin.guru.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Guru Pertama
    </a>
</div>
@endif
@endsection