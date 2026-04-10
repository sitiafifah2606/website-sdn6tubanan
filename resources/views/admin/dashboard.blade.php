@extends('layouts.admin')

@section('title', 'Dashboard - Admin SDN 6 Tubanan')
@section('page-title', 'Dashboard')

@section('styles')
<style>
    /* Stats */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: white;
        border-radius: 14px;
        padding: 1.5rem;
        display: flex;
        align-items: center;
        gap: 1.2rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        text-decoration: none;
        transition: all 0.3s ease;
        border-left: 4px solid transparent;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }

    .stat-card-guru     { border-left-color: #6F4E37; }
    .stat-card-prestasi { border-left-color: #ffc107; }
    .stat-card-galeri   { border-left-color: #17a2b8; }
    .stat-card-pesan    { border-left-color: #28a745; }

    .stat-icon-wrap {
        width: 54px;
        height: 54px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        flex-shrink: 0;
    }

    .stat-icon-guru     { background: rgba(111,78,55,0.12); color: #6F4E37; }
    .stat-icon-prestasi { background: rgba(255,193,7,0.15); color: #856404; }
    .stat-icon-galeri   { background: rgba(23,162,184,0.12); color: #0c5460; }
    .stat-icon-pesan    { background: rgba(40,167,69,0.12); color: #155724; }

    .stat-info {}

    .stat-value {
        font-size: 2rem;
        font-weight: 800;
        color: #222;
        line-height: 1;
        margin-bottom: 0.3rem;
    }

    .stat-label {
        font-size: 0.85rem;
        color: #888;
        font-weight: 500;
    }

    /* Bottom Grid */
    .bottom-grid {
        display: grid;
        grid-template-columns: 1fr 320px;
        gap: 1.5rem;
        margin-top: 2rem;
    }

    /* Section Card */
    .section-card {
        background: white;
        border-radius: 14px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        overflow: hidden;
    }

    .section-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.2rem 1.5rem;
        border-bottom: 1px solid #f0f0f0;
    }

    .section-card-header h3 {
        font-size: 1rem;
        font-weight: 700;
        color: #333;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .section-card-header h3 i {
        color: var(--primary);
    }

    .link-all {
        font-size: 0.82rem;
        color: var(--primary);
        text-decoration: none;
        font-weight: 600;
    }

    .link-all:hover { text-decoration: underline; }

    /* Message List */
    .message-list { padding: 0; }

    .message-item {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #f8f8f8;
        transition: background 0.2s ease;
        text-decoration: none;
        color: inherit;
    }

    .message-item:last-child { border-bottom: none; }
    .message-item:hover { background: #fafafa; }

    .message-avatar {
        width: 38px;
        height: 38px;
        background: var(--cream);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        color: var(--primary);
        font-size: 0.9rem;
        flex-shrink: 0;
    }

    .message-body { flex: 1; min-width: 0; }

    .message-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.2rem;
    }

    .message-name {
        font-weight: 600;
        font-size: 0.9rem;
        color: #222;
    }

    .message-time {
        font-size: 0.75rem;
        color: #aaa;
    }

    .message-subject {
        font-size: 0.82rem;
        color: #555;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .badge-new {
        background: #dc3545;
        color: white;
        font-size: 0.7rem;
        padding: 0.1rem 0.5rem;
        border-radius: 10px;
        font-weight: 600;
        margin-left: 0.4rem;
    }

    .empty-state {
        text-align: center;
        padding: 3rem 1rem;
        color: #aaa;
    }

    .empty-state i {
        font-size: 2.5rem;
        margin-bottom: 0.8rem;
        display: block;
    }

    /* Quick Actions */
    .quick-actions-list {
        padding: 1rem;
        display: flex;
        flex-direction: column;
        gap: 0.6rem;
    }

    .quick-action-btn {
        display: flex;
        align-items: center;
        gap: 0.8rem;
        padding: 0.85rem 1rem;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.88rem;
        transition: all 0.2s ease;
        border: 1.5px solid transparent;
    }

    .quick-action-btn i { width: 18px; text-align: center; }

    .qa-guru {
        background: rgba(111,78,55,0.08);
        color: #6F4E37;
        border-color: rgba(111,78,55,0.2);
    }
    .qa-guru:hover { background: #6F4E37; color: white; }

    .qa-prestasi {
        background: rgba(255,193,7,0.1);
        color: #856404;
        border-color: rgba(255,193,7,0.3);
    }
    .qa-prestasi:hover { background: #ffc107; color: white; }

    .qa-galeri {
        background: rgba(23,162,184,0.1);
        color: #0c5460;
        border-color: rgba(23,162,184,0.3);
    }
    .qa-galeri:hover { background: #17a2b8; color: white; }

    .qa-pesan {
        background: rgba(40,167,69,0.1);
        color: #155724;
        border-color: rgba(40,167,69,0.3);
    }
    .qa-pesan:hover { background: #28a745; color: white; }

    @media (max-width: 900px) {
        .bottom-grid { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')

<!-- Stats -->
<div class="stats-grid">
    <a href="{{ route('admin.guru.index') }}" class="stat-card stat-card-guru">
        <div class="stat-icon-wrap stat-icon-guru">
            <i class="fas fa-chalkboard-teacher"></i>
        </div>
        <div class="stat-info">
            <div class="stat-value">{{ $stats['guru'] }}</div>
            <div class="stat-label">Total Guru</div>
        </div>
    </a>

    <a href="{{ route('admin.prestasi.index') }}" class="stat-card stat-card-prestasi">
        <div class="stat-icon-wrap stat-icon-prestasi">
            <i class="fas fa-trophy"></i>
        </div>
        <div class="stat-info">
            <div class="stat-value">{{ $stats['prestasi'] }}</div>
            <div class="stat-label">Total Prestasi</div>
        </div>
    </a>

    <a href="{{ route('admin.galeri.index') }}" class="stat-card stat-card-galeri">
        <div class="stat-icon-wrap stat-icon-galeri">
            <i class="fas fa-images"></i>
        </div>
        <div class="stat-info">
            <div class="stat-value">{{ $stats['galeri'] }}</div>
            <div class="stat-label">Total Galeri</div>
        </div>
    </a>

</div>

<!-- Bottom Grid -->
<div class="bottom-grid">


    <!-- Aksi Cepat -->
    <div class="section-card">
        <div class="section-card-header">
            <h3><i class="fas fa-bolt"></i> Aksi Cepat</h3>
        </div>
        <div class="quick-actions-list">
            <a href="{{ route('admin.guru.create') }}" class="quick-action-btn qa-guru">
                <i class="fas fa-user-plus"></i> Tambah Guru
            </a>
            <a href="{{ route('admin.prestasi.create') }}" class="quick-action-btn qa-prestasi">
                <i class="fas fa-plus-circle"></i> Tambah Prestasi
            </a>
            <a href="{{ route('admin.galeri.create') }}" class="quick-action-btn qa-galeri">
                <i class="fas fa-image"></i> Tambah Foto Galeri
            </a>
        </div>
    </div>

</div>
@endsection