@extends('layouts.app')

@section('title', 'Galeri - SD Negeri 6 Tubanan')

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

    .galeri-section {
        padding: clamp(2rem, 8vw, 4rem) 0;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 1.5rem;
    }

    .filter-section {
        background: var(--white);
        padding: 1.5rem;
        border-radius: 20px;
        margin-bottom: 3rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    }

    .filter-form {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        align-items: flex-end;
    }

    .filter-group {
        flex: 1;
        min-width: 200px;
    }

    .filter-group label {
        display: block;
        margin-bottom: 0.5rem;
        color: var(--primary-brown);
        font-weight: 700;
        font-size: 0.85rem;
        text-transform: uppercase;
    }

    .filter-group select {
        width: 100%;
        padding: 0.8rem 1.25rem;
        border: 2px solid #f0f0f0;
        border-radius: 12px;
        font-family: 'Poppins', sans-serif;
        background-color: #fafafa;
        transition: all 0.3s ease;
    }

    .filter-group select:focus {
        outline: none;
        border-color: var(--soft-brown);
        background-color: white;
    }

    .btn-filter {
        padding: 0.8rem 2rem;
        background: var(--primary-brown);
        color: white;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        height: 48px;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-filter:hover {
        background: var(--soft-brown);
        transform: translateY(-2px);
    }

    .galeri-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(clamp(250px, 100%, 350px), 1fr));
        gap: clamp(1rem, 2vw, 1.5rem);
        margin-bottom: 4rem;
    }

    .galeri-item {
        position: relative;
        aspect-ratio: 1;
        overflow: hidden;
        border-radius: 20px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        cursor: pointer;
    }

    .galeri-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
    }

    .galeri-item:hover .galeri-image {
        transform: scale(1.1);
    }

    .galeri-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to top, rgba(111, 78, 55, 0.95), transparent 70%);
        opacity: 0;
        transition: all 0.4s ease;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        padding: 1.5rem;
        color: var(--white);
    }

    .galeri-item:hover .galeri-overlay {
        opacity: 1;
    }

    .galeri-title {
        font-size: 1.1rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        transform: translateY(10px);
        transition: transform 0.4s ease;
    }

    .galeri-item:hover .galeri-title {
        transform: translateY(0);
    }

    .galeri-meta  {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        font-size: 0.75rem;
        opacity: 0.8;
        font-weight: 500;
    }

    .galeri-meta i {
        margin-right: 0.3rem;
    }

    @media (max-width: 768px) {
        .filter-form {
            flex-direction: column;
            align-items: stretch;
        }

        .btn-filter {
            width: 100%;
        }

        .galeri-grid {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
        
        .galeri-overlay {
            opacity: 1;
            background: linear-gradient(to top, rgba(0,0,0,0.7), transparent 50%);
        }
        
        .galeri-title {
            transform: translateY(0);
        }
    }

    /* Custom Pagination - Compact & Organized */
    .pagination-wrapper {
        margin-top: 3rem;
        display: flex;
        justify-content: center;
        width: 100%;
    }

    /* Hide EVERYTHING in the nav except the pagination list */
    .pagination-wrapper nav > div:first-child,
    .pagination-wrapper nav .hidden {
        display: none !important;
    }

    /* Hide the 'Showing X to Y' summary text and other floating labels */
    .pagination-wrapper nav p,
    .pagination-wrapper nav span.relative.z-0,
    .pagination-wrapper nav div > div:first-child {
        display: none !important;
    }

    .pagination {
        display: flex !important;
        gap: 0.5rem;
        list-style: none;
        padding: 0;
        margin: 0;
        align-items: center;
        justify-content: center;
    }

    .pagination .page-item {
        margin: 0;
    }

    .pagination .page-link {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 40px !important;
        height: 40px !important;
        border-radius: 10px !important;
        background: var(--white) !important;
        color: var(--primary-brown) !important;
        text-decoration: none !important;
        font-weight: 600 !important;
        font-size: 0.95rem !important;
        transition: all 0.3s ease !important;
        border: 1px solid rgba(111, 78, 55, 0.1) !important;
        padding: 0 !important;
        line-height: 1 !important;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05) !important;
    }

    /* Hide text inside Previous/Next while keeping the area for our own icons */
    .pagination .page-item:first-child .page-link,
    .pagination .page-item:last-child .page-link {
        font-size: 0 !important; /* Hide original arrow or text */
    }

    /* Add Font Awesome icons for Next/Prev */
    .pagination .page-item:first-child .page-link::before {
        content: '\f104' !important; /* fa-angle-left */
        font-family: 'Font Awesome 6 Free' !important;
        font-weight: 900 !important;
        font-size: 1.1rem !important;
    }

    .pagination .page-item:last-child .page-link::after {
        content: '\f105' !important; /* fa-angle-right */
        font-family: 'Font Awesome 6 Free' !important;
        font-weight: 900 !important;
        font-size: 1.1rem !important;
    }

    .pagination .page-item.active .page-link {
        background: var(--primary-brown) !important;
        color: var(--white) !important;
        border-color: var(--primary-brown) !important;
    }

    .pagination .page-link:hover {
        background: var(--soft-brown) !important;
        color: var(--white) !important;
        transform: translateY(-2px);
    }

    .pagination .page-item.disabled .page-link {
        opacity: 0.4 !important;
        cursor: not-allowed !important;
        background: #eee !important;
    }

    /* Ensure standard Bootstrap text like 'Previous' or 'Next' is hidden */
    .pagination .page-link span {
        display: none !important;
    }
</style>
@endsection


@section('content')
<section class="galeri-section">
    <div class="container">
        @if($kategori->count() > 0)
        <div class="filter-section" data-aos="fade-up">
            <form action="{{ route('galeri') }}" method="GET" class="filter-form">
                <div class="filter-group">
                    <label for="kategori">Kategori</label>
                    <select name="kategori" id="kategori">
                        <option value="">Semua Kategori</option>
                        @foreach($kategori as $kat)
                        <option value="{{ $kat }}" {{ request('kategori') == $kat ? 'selected' : '' }}>
                            {{ $kat }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn-filter">
                    <i class="fas fa-filter"></i> Filter
                </button>
            </form>
        </div>
        @endif

        @if($galeri->count() > 0)
        <div class="galeri-grid">
            @foreach($galeri as $item)
            <a href="{{ $item->photo_url }}" class="galeri-item glightbox"
               data-gallery="galeri"
               data-aos="zoom-in"
               data-aos-delay="{{ $loop->iteration * 30 }}">
               
                <img src="{{ $item->photo_url }}" alt="{{ $item->judul }}" class="galeri-image">
                
                <div class="galeri-overlay">
                    <div class="galeri-title">{{ $item->judul }}</div>
                    <div class="galeri-meta">
                        @if($item->kategori)
                        <span><i class="fas fa-tag"></i> {{ $item->kategori }}</span>
                        @endif

                        @if($item->tanggal)
                        <span><i class="fas fa-calendar"></i> {{ $item->tanggal ? $item->tanggal->format('d M Y') : '-' }}</span>
                        @endif
                    </div>
                </div>
            </a>
            @endforeach
        </div>

        <div class="pagination-wrapper">
            {{ $galeri->links() }}
        </div>

        @else
        <div style="text-align: center; padding: 4rem 0; color: var(--soft-brown);">
            <i class="fas fa-images" style="font-size: 4rem; margin-bottom: 1rem;"></i>
            <p style="font-size: 1.2rem;">Belum ada foto galeri yang tersedia.</p>
        </div>
        @endif
    </div>
</section>
@endsection


@section('scripts')
<script>
    const lightbox = GLightbox({
        touchNavigation: true,
        loop: true,
        autoplayVideos: true
    });
</script>
@endsection