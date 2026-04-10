@extends('layouts.admin')

@section('title', 'Pesan Masuk - Admin SDN 6 Tubanan')
@section('page-title', 'Pesan Masuk')

@section('styles')
<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }

    .badge-unread {
        background: #dc3545;
        color: white;
        padding: 0.2rem 0.7rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        margin-left: 0.5rem;
    }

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

    tr.unread { background: rgba(111, 78, 55, 0.05); font-weight: 500; }
    tr:hover { background: rgba(111, 78, 55, 0.08); }

    .status-badge {
        display: inline-block;
        padding: 0.3rem 0.8rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .status-unread { background: #f8d7da; color: #721c24; }
    .status-read { background: #d4edda; color: #155724; }

    .btn {
        padding: 0.5rem 1rem;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        transition: all 0.3s ease;
        font-size: 0.9rem;
    }

    .btn-detail { background: var(--primary); color: white; }
    .btn-detail:hover { background: var(--secondary); }
    .btn-delete { background: #dc3545; color: white; }
    .btn-delete:hover { background: #c82333; }

    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        color: var(--secondary);
    }

    .empty-state i { font-size: 4rem; margin-bottom: 1rem; display: block; }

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

    .message-preview {
        max-width: 250px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        color: #666;
        font-size: 0.9rem;
    }
</style>
@endsection

@section('content')
<div class="page-header">
    <h2 style="color: var(--primary); font-size: 1.5rem;">
        Daftar Pesan
        @php $unreadCount = $contacts->where('is_read', false)->count(); @endphp
        @if($unreadCount > 0)
            <span class="badge-unread">{{ $unreadCount }} belum dibaca</span>
        @endif
    </h2>
</div>

@if(session('success'))
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
@endif

@if($contacts->count() > 0)
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Subjek</th>
                <th>Pesan</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($contacts as $item)
            <tr class="{{ !$item->is_read ? 'unread' : '' }}">
                <td>{{ ($contacts->currentPage() - 1) * $contacts->perPage() + $loop->iteration }}</td>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->email }}</td>
                <td>{{ $item->subject }}</td>
                <td>
                    <div class="message-preview">{{ $item->message }}</div>
                </td>
                <td>{{ $item->created_at->format('d M Y') }}</td>
                <td>
                    @if($item->is_read)
                        <span class="status-badge status-read"><i class="fas fa-check"></i> Dibaca</span>
                    @else
                        <span class="status-badge status-unread"><i class="fas fa-circle"></i> Baru</span>
                    @endif
                </td>
                <td>
                    <div style="display: flex; gap: 0.5rem;">
                        <a href="{{ route('admin.contacts.show', $item->id) }}" class="btn btn-detail">
                            <i class="fas fa-eye"></i> Lihat
                        </a>
                        <form action="{{ route('admin.contacts.destroy', $item->id) }}" method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus pesan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@if($contacts->hasPages())
<div class="pagination">
    @if($contacts->onFirstPage())
        <span style="opacity:0.5;">&laquo; Prev</span>
    @else
        <a href="{{ $contacts->previousPageUrl() }}">&laquo; Prev</a>
    @endif

    @foreach($contacts->getUrlRange(1, $contacts->lastPage()) as $page => $url)
        @if($page == $contacts->currentPage())
            <span class="active">{{ $page }}</span>
        @else
            <a href="{{ $url }}">{{ $page }}</a>
        @endif
    @endforeach

    @if($contacts->hasMorePages())
        <a href="{{ $contacts->nextPageUrl() }}">Next &raquo;</a>
    @else
        <span style="opacity:0.5;">Next &raquo;</span>
    @endif
</div>
@endif

@else
<div class="empty-state">
    <i class="fas fa-inbox"></i>
    <p style="font-size: 1.2rem;">Belum ada pesan masuk</p>
</div>
@endif
@endsection