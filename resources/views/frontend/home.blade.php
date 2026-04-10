@extends('layouts.app')

@section('title', 'Beranda - SD Negeri 6 Tubanan')

@section('styles')
<style>
    /* Hero Slider */
    .hero-slider {
        position: relative;
        height: clamp(400px, 80vh, 100vh); /* Adaptive height */
        overflow: hidden;
    }

    .slides-wrapper {
        display: flex;
        height: 100%;
        transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .slide {
        min-width: 100%;
        height: 100%;
        position: relative;
        flex-shrink: 0;
    }

    .slide img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        filter: brightness(0.5); /* Slightly darker for better text contrast */
    }

    .slide-content {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
        color: var(--white);
        max-width: 900px;
        padding: 0 1.5rem;
        width: 100%;
    }

    .slide-content h1 {
        font-size: clamp(1.8rem, 8vw, 3.5rem); /* Fluid font size */
        font-weight: 700;
        margin-bottom: 1rem;
        line-height: 1.2;
        text-shadow: 0 2px 10px rgba(0,0,0,0.3);
    }

    .slide-content p {
        font-size: clamp(0.9rem, 3vw, 1.25rem); /* Fluid font size */
        margin-bottom: 2.5rem;
        font-weight: 300;
        text-shadow: 0 1px 5px rgba(0,0,0,0.3);
    }

    .btn-hero {
        display: inline-block;
        padding: clamp(0.75rem, 2vw, 1rem) clamp(1.5rem, 4vw, 2.5rem);
        background: var(--primary-brown);
        color: var(--white);
        text-decoration: none;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    .btn-hero:hover {
        background: var(--soft-brown);
        transform: translateY(-3px);
        box-shadow: 0 10px 20px var(--shadow);
    }

    .slider-nav {
        position: absolute;
        bottom: 2rem;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        gap: 0.75rem;
        z-index: 10;
    }

    .slider-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.3);
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .slider-dot.active {
        background: var(--white);
        width: 30px;
        border-radius: 6px;
    }

    .slider-arrow {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(255, 255, 255, 0.1);
        color: white;
        border: none;
        width: clamp(40px, 8vw, 60px);
        height: clamp(40px, 8vw, 60px);
        border-radius: 50%;
        font-size: 1.2rem;
        cursor: pointer;
        z-index: 10;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255,255,255,0.1);
    }

    .slider-arrow:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: translateY(-50%) scale(1.1);
    }

    .slider-arrow-left  { left: 1.5rem; }
    .slider-arrow-right { right: 1.5rem; }

    /* Section Styles */
    .section { padding: clamp(3rem, 8vw, 6rem) 0; }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 1.5rem;
    }

    .section-header {
        text-align: center;
        margin-bottom: 4rem;
    }

    .section-header h2 {
        font-size: clamp(1.75rem, 5vw, 2.5rem);
        color: var(--primary-brown);
        margin-bottom: 0.75rem;
        font-weight: 700;
    }

    .section-header .underline {
        width: 60px;
        height: 4px;
        background: var(--soft-brown);
        margin: 0 auto;
        border-radius: 2px;
    }

    .card-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(clamp(260px, 30vw, 350px), 1fr));
        gap: 2rem;
    }

    .card {
        background: var(--white);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(111, 78, 55, 0.15);
    }

    .card-image {
        width: 100%;
        height: 240px;
        object-fit: cover;
        transition: all 0.5s ease;
    }

    .card:hover .card-image {
        transform: scale(1.05);
    }

    .card-body { 
        padding: 2rem;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .card-title {
        font-size: 1.25rem;
        color: var(--primary-brown);
        margin-bottom: 1rem;
        font-weight: 700;
        line-height: 1.4;
    }

    .card-text {
        color: var(--text-dark);
        font-size: 0.95rem;
        line-height: 1.7;
        margin-bottom: 1.5rem;
    }

    .card-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        margin-top: auto;
        font-size: 0.85rem;
        color: var(--soft-brown);
        font-weight: 500;
    }

    .card-meta i {
        margin-right: 5px;
    }

    .btn {
        display: inline-block;
        padding: 0.9rem 2.2rem;
        background: var(--primary-brown);
        color: var(--white);
        text-decoration: none;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s ease;
        text-align: center;
        border: none;
        cursor: pointer;
    }

    .btn:hover {
        background: var(--soft-brown);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .btn-center {
        display: block;
        width: fit-content;
        margin: 3rem auto 0;
    }

    /* Sambutan Section */
    .sambutan-section {
        padding: clamp(3rem, 8vw, 6rem) 0;
        background: var(--white);
    }

    .sambutan-wrapper {
        display: grid;
        grid-template-columns: 300px 1fr;
        gap: 4rem;
        align-items: center;
        background: var(--cream);
        border-radius: 30px;
        padding: clamp(2rem, 5vw, 4rem);
        box-shadow: 0 15px 50px rgba(111, 78, 55, 0.08);
    }

    .sambutan-foto-wrap { 
        text-align: center;
        position: relative;
    }

    .sambutan-foto {
        width: 100%;
        max-width: 250px;
        aspect-ratio: 3/4;
        object-fit: cover;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        border: 5px solid white;
    }

    .sambutan-foto-placeholder {
        width: 100%;
        max-width: 250px;
        aspect-ratio: 3/4;
        background: #f8f8f8;
        border-radius: 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #ccc;
        border: 2px dashed #ddd;
        margin: 0 auto;
    }

    .sambutan-nama-mobile {
        display: none;
    }

    .sambutan-jabatan {
        margin-top: 1.5rem;
        font-size: 0.8rem;
        font-weight: 700;
        color: var(--soft-brown);
        text-transform: uppercase;
        letter-spacing: 1.5px;
    }

    .sambutan-nama {
        font-weight: 700;
        color: var(--primary-brown);
        font-size: 1.1rem;
        margin-top: 0.5rem;
    }

    .sambutan-label {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: var(--primary-brown);
        color: white;
        padding: 0.5rem 1.25rem;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 1px;
        margin-bottom: 1.5rem;
        text-transform: uppercase;
    }

    .sambutan-content h2 {
        font-size: clamp(1.5rem, 4vw, 2.2rem);
        color: var(--primary-brown);
        margin-bottom: 2rem;
        line-height: 1.3;
        font-weight: 700;
    }

    .sambutan-quote {
        position: relative;
        background: white;
        padding: clamp(1.5rem, 4vw, 3rem);
        border-radius: 20px;
        border-left: 6px solid var(--primary-brown);
        font-style: italic;
        line-height: 1.8;
        color: #444;
        margin-bottom: 2.5rem;
        box-shadow: 0 5px 15px rgba(0,0,0,0.03);
    }

    .sambutan-quote::before {
        content: '\201C';
        font-size: 6rem;
        color: rgba(111,78,55,0.08);
        position: absolute;
        top: -1rem;
        left: 1rem;
        font-family: Georgia, serif;
    }

    .btn-outline {
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        padding: 1rem 2.5rem;
        border: 2px solid var(--primary-brown);
        color: var(--primary-brown);
        text-decoration: none;
        border-radius: 50px;
        font-weight: 700;
        transition: all 0.3s ease;
    }

    .btn-outline:hover {
        background: var(--primary-brown);
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(111, 78, 55, 0.15);
    }

    @media (max-width: 992px) {
        .sambutan-wrapper {
            grid-template-columns: 1fr;
            text-align: center;
            gap: 3rem;
        }
        
        .sambutan-quote::before {
            left: 50%;
            transform: translateX(-50%);
        }

        .sambutan-quote {
            border-left: none;
            border-top: 6px solid var(--primary-brown);
        }
    }

    @media (max-width: 768px) {
        .slider-arrow { display: none; }
        .slide-content { padding: 0 1.5rem; }
        
        .card-grid {
            grid-template-columns: 1fr;
        }

        .sambutan-foto {
            max-width: 200px;
        }
    }
</style>
@endsection

@section('content')
<!-- Hero Slider -->
<div class="hero-slider">
    <div class="slides-wrapper" id="slidesWrapper">
        @forelse($sliders as $slider)
        <div class="slide">
            <img src="{{ $slider->image_url }}" alt="{{ $slider->title }}">
            <div class="slide-content">
                <h1>{{ $slider->title }}</h1>
                <p>{{ $slider->description }}</p>
                <a href="{{ route('profile') }}" class="btn-hero">Selengkapnya</a>
            </div>
        </div>
        @empty
        <div class="slide">
            <img src="{{ asset('images/sekolah.jpeg') }}" alt="SDN 6 Tubanan">
            <div class="slide-content">
                <h1>Selamat Datang di SD Negeri 6 Tubanan</h1>
                <p>Mewujudkan Generasi Cerdas, Berkarakter, dan Berwawasan Lingkungan</p>
                <a href="{{ route('profile') }}" class="btn-hero">Selengkapnya</a>
            </div>
        </div>
        @endforelse
    </div>

    <button class="slider-arrow slider-arrow-left" onclick="prevSlide()">
        <i class="fas fa-chevron-left"></i>
    </button>
    <button class="slider-arrow slider-arrow-right" onclick="nextSlide()">
        <i class="fas fa-chevron-right"></i>
    </button>

    <div class="slider-nav">
        @forelse($sliders as $index => $slider)
        <div class="slider-dot {{ $index === 0 ? 'active' : '' }}" data-slide="{{ $index }}"></div>
        @empty
        <div class="slider-dot active"></div>
        @endforelse
    </div>
</div>

<!-- Sambutan Kepala Sekolah -->
<section class="sambutan-section">
    <div class="container">
        <div class="sambutan-wrapper" data-aos="fade-up">
            <div class="sambutan-foto-wrap">
                @if(file_exists(public_path($principal['foto'])))
                    <img src="{{ asset($principal['foto']) }}" alt="{{ $principal['nama'] }}" class="sambutan-foto">
                @else
                    <div class="sambutan-foto-placeholder">
                        <i class="fas fa-user-tie"></i>
                        <span style="font-size:0.85rem;">Foto belum<br>tersedia</span>
                    </div>
                @endif
                <div class="sambutan-jabatan">{{ $principal['jabatan'] }}</div>
                <div class="sambutan-nama">{{ $principal['nama'] }}</div>
            </div>
            <div class="sambutan-content">
                <span class="sambutan-label"><i class="fas fa-quote-left"></i> Sambutan</span>
                <h2>Kepala Sekolah<br>SD Negeri 6 Tubanan</h2>
                <div class="sambutan-quote">
                    <p><strong>{{ $principal['salam'] }}</strong></p>
                    <p>{{ $principal['pesan'] }}</p>
                    <p><strong>{{ $principal['penutup'] }}</strong></p>
                </div>
                <a href="{{ route('profile') }}" class="btn-outline">
                    Baca Selengkapnya <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Guru Section -->
@if($guru->count() > 0)
<section class="section" style="background: var(--cream);">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <h2>Tenaga Pendidik</h2>
            <div class="underline"></div>
        </div>
        <div class="card-grid">
            @foreach($guru as $item)
            <div class="card" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                <img src="{{ $item->photo_url }}" alt="{{ $item->nama }}" class="card-image">
                <div class="card-body">
                    <h3 class="card-title">{{ $item->nama }}</h3>
                    <p class="card-text">{{ $item->jabatan }}</p>
                    <div class="card-meta">
                        <span><i class="fas fa-graduation-cap"></i> {{ $item->pendidikan }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <a href="{{ route('guru') }}" class="btn btn-center" data-aos="fade-up">Lihat Semua Guru</a>
    </div>
</section>
@endif

<!-- Prestasi Section -->
@if($prestasi->count() > 0)
<section class="section" style="background: var(--white);">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <h2>Prestasi Sekolah</h2>
            <div class="underline"></div>
        </div>
        <div class="card-grid">
            @foreach($prestasi as $item)
            <div class="card" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                @if($item->photo)
                <img src="{{ $item->photo_url }}" alt="{{ $item->title }}" class="card-image">
                @endif
                <div class="card-body">
                    <h3 class="card-title">{{ $item->title }}</h3>
                    <p class="card-text">{{ Str::limit($item->description, 100) }}</p>
                    <div class="card-meta">
                        <span><i class="fas fa-trophy"></i> {{ $item->level }}</span>
                        <span><i class="fas fa-calendar"></i> {{ $item->achievement_date ? $item->achievement_date->format('d M Y') : '-' }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <a href="{{ route('prestasi') }}" class="btn btn-center" data-aos="fade-up">Lihat Semua Prestasi</a>
    </div>
</section>
@endif

<!-- Galeri Section -->
@if($galeri->count() > 0)
<section class="section" style="background: var(--cream);">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <h2>Galeri Kegiatan</h2>
            <div class="underline"></div>
        </div>
        <div class="card-grid">
            @foreach($galeri as $item)
            <div class="card" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                <img src="{{ asset('storage/galeri/' . $item->foto) }}" alt="{{ $item->judul }}" class="card-image">
                <div class="card-body">
                    <h3 class="card-title">{{ $item->judul }}</h3>
                    @if($item->kategori)
                    <div class="card-meta">
                        <span><i class="fas fa-tag"></i> {{ $item->kategori }}</span>
                    </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        <a href="{{ route('galeri') }}" class="btn btn-center" data-aos="fade-up">Lihat Semua Galeri</a>
    </div>
</section>
@endif

@endsection

@section('scripts')
<script>
    const wrapper = document.getElementById('slidesWrapper');
    const dots    = document.querySelectorAll('.slider-dot');
    const total   = dots.length;
    let current   = 0;
    let autoSlide;

    function showSlide(index) {
        current = (index + total) % total;
        wrapper.style.transform = `translateX(-${current * 100}%)`;
        dots.forEach(d => d.classList.remove('active'));
        if (dots[current]) dots[current].classList.add('active');
    }

    function nextSlide() { showSlide(current + 1); }
    function prevSlide() { showSlide(current - 1); }

    function startAuto() {
        autoSlide = setInterval(nextSlide, 5000);
    }

    function resetAuto() {
        clearInterval(autoSlide);
        startAuto();
    }

    startAuto();

    dots.forEach((dot, i) => {
        dot.addEventListener('click', () => {
            showSlide(i);
            resetAuto();
        });
    });
</script>
@endsection