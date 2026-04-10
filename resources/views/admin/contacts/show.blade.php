@extends('layouts.admin')

@section('title', 'Detail Pesan - Admin SDN 6 Tubanan')
@section('page-title', 'Detail Pesan')

@section('styles')
<style>
    .back-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.8rem 1.5rem;
        background: #6c757d;
        color: white;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        margin-bottom: 2rem;
        transition: all 0.3s ease;
    }

    .back-btn:hover { background: #5a6268; transform: translateY(-2px); }

    .message-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        overflow: hidden;
        max-width: 750px;
    }

    .message-card-header {
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        padding: 2rem;
        color: white;
    }

    .message-card-header h3 {
        font-size: 1.4rem;
        margin-bottom: 0.5rem;
    }

    .message-card-header .meta {
        font-size: 0.9rem;
        opacity: 0.85;
    }

    .message-card-body { padding: 2rem; }

    .info-row {
        display: flex;
        gap: 1rem;
        padding: 0.8rem 0;
        border-bottom: 1px solid var(--cream);
        align-items: flex-start;
    }

    .info-row:last-child { border-bottom: none; }

    .info-label {
        font-weight: 600;
        color: var(--primary);
        min-width: 120px;
        font-size: 0.95rem;
    }

    .info-value {
        color: #444;
        flex: 1;
    }

    .message-content {
        background: var(--cream);
        padding: 1.5rem;
        border-radius: 10px;
        line-height: 1.8;
        color: #333;
        margin-top: 0.5rem;
        white-space: pre-wrap;
    }

    .status-badge {
        display: inline-block;
        padding: 0.3rem 0.8rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .status-read { background: #d4edda; color: #155724; }
    .status-unread { background: #f8d7da; color: #721c24; }

    .action-bar {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 1px solid var(--cream);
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

    .btn-back { background: #6c757d; color: white; }
    .btn-back:hover { background: #5a6268; }
    .btn-delete { background: #dc3545; color: white; }
    .btn-delete:hover { background: #c82333; }
    .btn-reply { background: #17a2b8; color: white; }
    .btn-reply:hover { background: #138496; }
</style>
@endsection

@section('content')
<a href="{{ route('admin.contacts.index') }}" class="back-btn">
    <i class="fas fa-arrow-left"></i> Kembali ke Daftar Pesan
</a>

<div class="message-card">
    <div class="message-card-header">
        <h3>{{ $contact->subject }}</h3>
        <div class="meta">
            <i class="fas fa-clock"></i> {{ $contact->created_at->format('d M Y, H:i') }} WIB
            &nbsp;·&nbsp;
            @if($contact->is_read)
                <span class="status-badge status-read"><i class="fas fa-check"></i> Sudah Dibaca</span>
            @else
                <span class="status-badge status-unread"><i class="fas fa-circle"></i> Belum Dibaca</span>
            @endif
        </div>
    </div>

    <div class="message-card-body">
        <div class="info-row">
            <div class="info-label"><i class="fas fa-user"></i> Nama</div>
            <div class="info-value">{{ $contact->nama }}</div>
        </div>
        <div class="info-row">
            <div class="info-label"><i class="fas fa-envelope"></i> Email</div>
            <div class="info-value">
                <a href="mailto:{{ $contact->email }}" style="color: var(--primary);">
                    {{ $contact->email }}
                </a>
            </div>
        </div>
        <div class="info-row">
            <div class="info-label"><i class="fas fa-tag"></i> Subjek</div>
            <div class="info-value">{{ $contact->subject }}</div>
        </div>
        <div class="info-row" style="flex-direction: column;">
            <div class="info-label"><i class="fas fa-comment"></i> Pesan</div>
            <div class="message-content">{{ $contact->message }}</div>
        </div>

        <div class="action-bar">
            <a href="mailto:{{ $contact->email }}" class="btn btn-reply">
                <i class="fas fa-reply"></i> Balas via Email
            </a>
            <form action="{{ route('admin.contacts.destroy', $contact->id) }}" method="POST"
                  onsubmit="return confirm('Yakin ingin menghapus pesan ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-delete">
                    <i class="fas fa-trash"></i> Hapus Pesan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection