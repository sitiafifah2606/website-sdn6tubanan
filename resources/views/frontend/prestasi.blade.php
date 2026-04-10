@extends('layouts.app')

@section('title', 'Prestasi - SD Negeri 6 Tubanan')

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

    .prestasi-section {
        padding: clamp(2rem, 8vw, 4rem) 0;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 1.5rem;
    }

    /* Filter Section */
    .filter-section {
        background: var(--white);
        padding: 2rem;
        border-radius: 20px;
        margin-bottom: 3rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    }

    .filter-form {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)) auto;
        gap: clamp(1rem, 2vw, 1.5rem);
        align-items: end;
    }

    .filter-group label {
        display: block;
        margin-bottom: 0.75rem;
        color: var(--primary-brown);
        font-weight: 700;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .filter-group select {
        width: 100%;
        padding: 0.9rem 1.25rem;
        border: 2px solid #f0f0f0;
        border-radius: 12px;
        font-family: 'Poppins', sans-serif;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        background-color: #fafafa;
    }

    .filter-group select:focus {
        outline: none;
        border-color: var(--soft-brown);
        background-color: white;
    }

    .btn-filter {
        padding: 0.9rem 2.5rem;
        background: var(--primary-brown);
        color: var(--white);
        border: none;
        border-radius: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        height: 54px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .btn-filter:hover {
        background: var(--soft-brown);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(111, 78, 55, 0.2);
    }

    /* prestasi Cards */
    .prestasi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(clamp(300px, 100%, 350px), 1fr));
        gap: 2.5rem;
        margin-bottom: 4rem;
    }

    .prestasi-card {
        background: var(--white);
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .prestasi-card:hover {
        transform: translateY(-12px);
        box-shadow: 0 25px 50px rgba(111, 78, 55, 0.15);
    }

    .prestasi-image {
        width: 100%;
        height: 260px;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .prestasi-card:hover .prestasi-image {
        transform: scale(1.05);
    }

    .prestasi-body {
        padding: 2.25rem;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .prestasi-badge {
        display: inline-flex;
        padding: 0.4rem 1.2rem;
        background: var(--primary-brown);
        color: var(--white);
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 700;
        margin-bottom: 1.25rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .prestasi-badge.akademik {
        background: #2E7D32;
    }

    .prestasi-badge.non-akademik {
        background: #1976D2;
    }

    .prestasi-title {
        font-size: 1.4rem;
        font-weight: 700;
        color: var(--primary-brown);
        margin-bottom: 1rem;
        line-height: 1.4;
    }

    .prestasi-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 1.25rem;
        margin: 1.5rem 0;
        padding: 1.25rem 0;
        border-top: 1px solid rgba(111, 78, 55, 0.1);
        border-bottom: 1px solid rgba(111, 78, 55, 0.1);
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        font-size: 0.85rem;
        color: #666;
        font-weight: 500;
    }

    .meta-item i {
        color: var(--soft-brown);
        font-size: 1rem;
    }

    .prestasi-desc {
        color: var(--text-dark);
        line-height: 1.8;
        font-size: 0.95rem;
    }

    @media (max-width: 768px) {
        .filter-form {
            grid-template-columns: 1fr;
        }
        
        .btn-filter {
            width: 100%;
        }

        .prestasi-grid {
            grid-template-columns: 1fr;
            gap: 2rem;
        }

        .prestasi-body {
            padding: 1.75rem;
        }
    }
</style>
@endsection

@section('content')
<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <h1 data-aos="fade-down">Prestasi Sekolah</h1>
        <div class="breadcrumb" data-aos="fade-up" style="display: flex; justify-content: center; gap: 0.5rem; margin-top: 1rem; color: rgba(255, 255, 255, 0.8);">
            <a href="{{ route('home') }}" style="color: rgba(255, 255, 255, 0.8); text-decoration: none;">Beranda</a>
            <span>/</span>
            <span>Prestasi</span>
        </div>
    </div>
</div>

<!-- prestasi Section -->
<section class="prestasi-section">
    <div class="container">
        <!-- Filter -->
        <div class="filter-section" data-aos="fade-up">
            <form action="{{ route('prestasi') }}" method="GET" class="filter-form">
                <div class="filter-group">
                    <label for="category">Kategori</label>
                    <select name="category" id="category">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>
                            {{ $cat }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-group">
                    <label for="level">Tingkat</label>
                    <select name="level" id="level">
                        <option value="">Semua Tingkat</option>
                        @foreach($levels as $lv)
                        <option value="{{ $lv }}" {{ request('level') == $lv ? 'selected' : '' }}>
                            {{ $lv }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn-filter">
                    <i class="fas fa-filter"></i> Filter
                </button>
            </form>
        </div>

        @if($prestasi->count() > 0)
        <!-- Achievements Grid -->
        <div class="prestasi-grid">
            @foreach($prestasi as $item)
            <div class="prestasi-card" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 50 }}">
                @if($item->photo)
                <img src="{{ $item->photo_url }}" alt="{{ $item->title }}" class="prestasi-image">
                @endif
                
                <div class="prestasi-body">
                    <span class="prestasi-badge {{ strtolower(str_replace(' ', '-', $item->category)) }}">
                        {{ $item->category }}
                    </span>
                    
                    <h3 class="prestasi-title">{{ $item->title }}</h3>
                    
                    <div class="prestasi-meta">
                        <div class="meta-item">
                            <i class="fas fa-trophy"></i>
                            <span>{{ $item->level }}</span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-user"></i>
                            <span>{{ $item->winner }}</span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-calendar"></i>
                            <span>{{ $item->achievement_date ? $item->achievement_date->format('d M Y') : '-' }}</span>
                        </div>
                    </div>
                    
                    @if($item->description)
                    <p class="prestasi-desc">{{ Str::limit($item->description, 150) }}</p>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($prestasi->hasPages())
        <div class="pagination" style="display: flex; justify-content: center; gap: 0.5rem; margin-top: 3rem;">
            @if($prestasi->onFirstPage())
                <span class="disabled" style="padding: 0.8rem 1.2rem; background: var(--white); color: var(--primary-brown); border-radius: 10px; opacity: 0.5;">&laquo; Prev</span>
            @else
                <a href="{{ $prestasi->previousPageUrl() }}" style="padding: 0.8rem 1.2rem; background: var(--white); color: var(--primary-brown); text-decoration: none; border-radius: 10px; transition: all 0.3s ease;">&laquo; Prev</a>
            @endif

            @foreach($prestasi->getUrlRange(1, $prestasi->lastPage()) as $page => $url)
                @if($page == $prestasi->currentPage())
                    <span class="active" style="padding: 0.8rem 1.2rem; background: var(--primary-brown); color: var(--white); border-radius: 10px;">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" style="padding: 0.8rem 1.2rem; background: var(--white); color: var(--primary-brown); text-decoration: none; border-radius: 10px; transition: all 0.3s ease;">{{ $page }}</a>
                @endif
            @endforeach

            @if($prestasi->hasMorePages())
                <a href="{{ $prestasi->nextPageUrl() }}" style="padding: 0.8rem 1.2rem; background: var(--white); color: var(--primary-brown); text-decoration: none; border-radius: 10px; transition: all 0.3s ease;">Next &raquo;</a>
            @else
                <span class="disabled" style="padding: 0.8rem 1.2rem; background: var(--white); color: var(--primary-brown); border-radius: 10px; opacity: 0.5;">Next &raquo;</span>
            @endif
        </div>
        @endif

        @else
        <div style="text-align: center; padding: 4rem 0; color: var(--soft-brown);">
            <i class="fas fa-trophy" style="font-size: 4rem; margin-bottom: 1rem;"></i>
            <p style="font-size: 1.2rem;">Belum ada data prestasi yang tersedia.</p>
        </div>
        @endif
    </div>
</section>
@endsection