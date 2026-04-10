@extends('layouts.app')

@section('title', 'Data Guru - SD Negeri 6 Tubanan')

@section('styles')
<style>
    .page-header {
        background: linear-gradient(135deg, var(--primary-brown), var(--soft-brown));
        padding: clamp(4rem, 10vw, 6rem) 0 clamp(2rem, 5vw, 3rem);
        text-align: center;
        color: var(--white);
    }

    .page-header h1 {
        font-size: clamp(2rem, 8vw, 3.5rem);
        margin-bottom: 0.5rem;
        font-weight: 700;
    }

    .guru-section {
        padding: clamp(2rem, 8vw, 4rem) 0;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 1.5rem;
    }

    .guru-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(clamp(250px, 100%, 300px), 1fr));
        gap: 2rem;
        margin-bottom: 3rem;
    }

    .guru-card {
        background: var(--white);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .guru-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(111, 78, 55, 0.12);
    }

    .guru-foto {
        width: 100%;
        aspect-ratio: 3/4;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .guru-card:hover .guru-foto {
        transform: scale(1.05);
    }

    .guru-info {
        padding: 1.5rem;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .guru-nama {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--primary-brown);
        margin-bottom: 0.5rem;
        line-height: 1.4;
    }

    .guru-jabatan {
        color: var(--soft-brown);
        font-weight: 600;
        margin-bottom: 1rem;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .guru-details {
        display: flex;
        flex-direction: column;
        gap: 0.6rem;
        margin-top: auto;
        padding-top: 1rem;
        border-top: 1px solid rgba(111, 78, 55, 0.1);
    }

    .detail-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 0.85rem;
        color: var(--text-dark);
    }

    .detail-item i {
        width: 16px;
        color: var(--soft-brown);
        text-align: center;
    }

    /* Pagination */
    .pagination {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-top: 4rem;
    }

    .pagination a,
    .pagination span {
        min-width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0 1rem;
        background: var(--white);
        color: var(--primary-brown);
        text-decoration: none;
        border-radius: 10px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        font-weight: 600;
        font-size: 0.9rem;
    }

    .pagination a:hover {
        background: var(--primary-brown);
        color: var(--white);
        transform: translateY(-2px);
    }

    .pagination .active {
        background: var(--primary-brown);
        color: var(--white);
        box-shadow: 0 4px 15px rgba(111, 78, 55, 0.3);
    }

    .pagination .disabled {
        opacity: 0.5;
        pointer-events: none;
        background: #f8f8f8;
    }

    @media (max-width: 768px) {
        .guru-grid {
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 1.5rem;
        }
    }
</style>
@endsection

@section('content')
<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <h1 data-aos="fade-down">Data Guru</h1>
        <div class="breadcrumb" data-aos="fade-up" style="display: flex; justify-content: center; gap: 0.5rem; margin-top: 1rem; color: rgba(255, 255, 255, 0.8);">
            <a href="{{ route('home') }}" style="color: rgba(255, 255, 255, 0.8); text-decoration: none;">Beranda</a>
            <span>/</span>
            <span>Data Guru</span>
        </div>
    </div>
</div>

<!-- Teachers Section -->
<section class="guru-section">
    <div class="container">
        @if($guru->count() > 0)
        <div class="guru-grid">
            @foreach($guru as $item)
    <div class="guru-card">
        <img src="{{ $item->photo_url }}" alt="{{ $item->nama }}" class="guru-foto">
        <div class="guru-info">
            <h3 class="guru-nama">{{ $item->nama }}</h3>
            <p class="guru-jabatan">{{ $item->jabatan }}</p>
            
            <div class="guru-details">
                <div class="detail-item">
                    <span>NIP: {{ $item->nip }}</span>
                </div>

                @if($item->mata_pelajaran)
                <div class="detail-item">
                    <span>{{ $item->mata_pelajaran }}</span>
                </div>
                @endif

                <div class="detail-item">
                    <span>{{ $item->pendidikan }}</span>
                </div>
            </div>
        </div>
    </div>
@endforeach
        </div>

        <!-- Pagination -->
        @if($guru->hasPages())
        <div class="pagination">
            @if($guru->onFirstPage())
                <span class="disabled">&laquo; Prev</span>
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
                <span class="disabled">Next &raquo;</span>
            @endif
        </div>
        @endif

        @else
        <div style="text-align: center; padding: 4rem 0; color: var(--soft-brown);">
            <i class="fas fa-users" style="font-size: 4rem; margin-bottom: 1rem;"></i>
            <p style="font-size: 1.2rem;">Belum ada data guru yang tersedia.</p>
        </div>
        @endif
    </div>
</section>
@endsection