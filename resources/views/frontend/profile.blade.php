@extends('layouts.app')

@section('title', 'Profil Sekolah - SD Negeri 6 Tubanan')

@section('styles')
<style>
    .page-header {
        background: linear-gradient(135deg, var(--primary-brown), var(--soft-brown));
        padding: 6rem 0 3rem;
        text-align: center;
        color: var(--white);
    }

    .page-header h1 {
        font-size: 3rem;
        margin-bottom: 0.5rem;
    }

    .breadcrumb {
        display: flex;
        justify-content: center;
        gap: 0.5rem;
        margin-top: 1rem;
        color: rgba(255, 255, 255, 0.8);
    }

    .profile-section {
        padding: 4rem 0;
        background: var(--cream);
    }

    .container {
        max-width: 1100px;
        margin: 0 auto;
        padding: 0 2rem;
    }

    .profile-card {
        background: var(--white);
        border-radius: 20px;
        padding: 2.5rem;
        margin-bottom: 2rem;
        box-shadow: 0 5px 20px rgba(0,0,0,0.07);
    }

    .profile-card h2 {
        font-size: 1.6rem;
        color: var(--primary-brown);
        margin-bottom: 1.5rem;
        border-left: 4px solid var(--soft-brown);
        padding-left: 1rem;
    }

    .profile-card p {
        line-height: 1.8;
        color: var(--text-dark);
        text-align: justify;
    }

    /* Identitas Grid */
    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.5rem;
        margin-top: 1rem;
    }

    .info-item {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding: 1.2rem;
        background: var(--cream);
        border-radius: 12px;
        transition: all 0.3s ease;
    }

    .info-item:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    }

    .info-icon {
        width: 46px;
        height: 46px;
        min-width: 46px;
        background: linear-gradient(135deg, var(--primary-brown), var(--soft-brown));
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--white);
        font-size: 1.1rem;
    }

    .info-content h3 {
        font-size: 0.8rem;
        color: var(--soft-brown);
        margin-bottom: 0.3rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .info-content p {
        font-weight: 600;
        color: var(--primary-brown);
        font-size: 0.95rem;
        text-align: left;
        margin: 0;
    }

    /* Visi */
    .visi-text {
        font-size: 1.1rem;
        font-style: italic;
        color: var(--primary-brown) !important;
        background: var(--cream);
        padding: 1.5rem 2rem;
        border-radius: 12px;
        border-left: 4px solid var(--soft-brown);
        line-height: 1.9;
        text-align: left !important;
    }

    /* Misi */
    .misi-list {
        list-style: none;
        margin-top: 0.5rem;
        display: flex;
        flex-direction: column;
        gap: 0.8rem;
        padding: 0;
    }

    .misi-list li {
        padding: 1rem 1.2rem;
        background: var(--cream);
        border-radius: 10px;
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        transition: all 0.3s ease;
        line-height: 1.6;
    }

    .misi-list li:hover {
        background: rgba(111, 78, 55, 0.1);
        transform: translateX(5px);
    }

    .misi-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 30px;
        height: 30px;
        background: var(--primary-brown);
        color: var(--white);
        border-radius: 50%;
        font-weight: bold;
        font-size: 0.85rem;
        flex-shrink: 0;
    }

    /* Sambutan Kepala Sekolah */
    .kepala-card {
        display: grid;
        grid-template-columns: 200px 1fr;
        gap: 2rem;
        align-items: start;
    }

    .kepala-photo {
        width: 100%;
        aspect-ratio: 3/4;
        object-fit: cover;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }

    .kepala-photo-placeholder {
        width: 100%;
        aspect-ratio: 3/4;
        background: linear-gradient(135deg, var(--cream), rgba(111,78,55,0.1));
        border-radius: 15px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: var(--soft-brown);
        gap: 0.5rem;
        font-size: 0.9rem;
        border: 2px dashed rgba(111,78,55,0.3);
    }

    .kepala-photo-placeholder i {
        font-size: 3rem;
        opacity: 0.4;
    }

    .kepala-jabatan {
        text-align: center;
        margin-top: 0.8rem;
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--soft-brown);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .kepala-nama {
        text-align: center;
        font-weight: 700;
        color: var(--primary-brown);
        font-size: 0.95rem;
        margin-top: 0.3rem;
    }

    .sambutan-message {
        background: var(--cream);
        padding: 2rem 2rem 2rem 2.5rem;
        border-radius: 15px;
        border-left: 4px solid var(--primary-brown);
        line-height: 1.9;
        color: #444;
        position: relative;
        font-style: italic;
    }

    .sambutan-message::before {
        content: '\201C';
        font-size: 6rem;
        color: rgba(111,78,55,0.12);
        position: absolute;
        top: -1.5rem;
        left: 1rem;
        font-family: Georgia, serif;
        line-height: 1;
        pointer-events: none;
    }

    .sambutan-message p {
        text-align: left;
        position: relative;
        z-index: 1;
    }

    @media (max-width: 768px) {
        .page-header { padding: 4rem 1rem 2rem; }
        .page-header h1 { font-size: clamp(1.8rem, 8vw, 2.5rem); }
        .profile-card { padding: clamp(1.5rem, 5vw, 2.5rem); }
        .kepala-card { grid-template-columns: 1fr; text-align: center; gap: 2.5rem; }
        .kepala-photo, .kepala-photo-placeholder { max-width: 200px; margin: 0 auto; }
        .info-grid { grid-template-columns: 1fr; }
        .sambutan-message { border-left: none; border-top: 4px solid var(--primary-brown); padding: 2rem 1.5rem; }
    }
</style>
@endsection

@section('content')
<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <h1 data-aos="fade-down">Profil Sekolah</h1>
        <div class="breadcrumb" data-aos="fade-up">
            <a href="{{ route('home') }}" style="color: rgba(255,255,255,0.8); text-decoration:none;">Beranda</a>
            <span>/</span>
            <span>Profil</span>
        </div>
    </div>
</div>

<!-- Profile Content -->
<section class="profile-section">
    <div class="container">

        <!-- Sambutan Kepala Sekolah -->
        <div class="profile-card" data-aos="fade-up">
            <h2>Sambutan Kepala Sekolah</h2>
            <div class="kepala-card">
                <div>
                    @if(file_exists(public_path('images/buyayuk3.png')))
                        <img src="{{ asset('images/buyayuk3.png') }}"
                             alt="{{ $profile['kepala_sekolah'] }}"
                             class="kepala-photo">
                    @else
                        <div class="kepala-photo-placeholder">
                            <i class="fas fa-user-tie"></i>
                            <span>Foto belum<br>tersedia</span>
                        </div>
                    @endif
                    <div class="kepala-jabatan">Kepala Sekolah</div>
                    <div class="kepala-nama">{{ $profile['kepala_sekolah'] }}</div>
                </div>
                <div class="sambutan-message">
                    <p><strong>{{ $profile['welcome_greeting'] }}</strong></p>
                    <p>{{ $profile['welcome_message'] }}</p>
                    <p><strong>{{ $profile['welcome_closing'] }}</strong></p>
                </div>
            </div>
        </div>

        <!-- Identitas Sekolah -->
        <div class="profile-card" data-aos="fade-up" data-aos-delay="100">
            <h2>Identitas Sekolah</h2>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-icon"><i class="fas fa-school"></i></div>
                    <div class="info-content">
                        <h3>Nama Sekolah</h3>
                        <p>{{ $profile['nama_sekolah'] }}</p>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon"><i class="fas fa-id-card"></i></div>
                    <div class="info-content">
                        <h3>NPSN</h3>
                        <p>{{ $profile['npsn'] }}</p>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div class="info-content">
                        <h3>Alamat</h3>
                        <p>{{ $profile['alamat'] }}</p>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon"><i class="fas fa-phone"></i></div>
                    <div class="info-content">
                        <h3>Telepon</h3>
                        <p>{{ $profile['telepon'] }}</p>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon"><i class="fas fa-envelope"></i></div>
                    <div class="info-content">
                        <h3>Email</h3>
                        <p>{{ $profile['email'] }}</p>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon"><i class="fas fa-user-tie"></i></div>
                    <div class="info-content">
                        <h3>Kepala Sekolah</h3>
                        <p>{{ $profile['kepala_sekolah'] }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Visi Sekolah -->
        <div class="profile-card" data-aos="fade-up" data-aos-delay="200">
            <h2>Visi Sekolah</h2>
            <p class="visi-text">{{ $profile['visi'] }}</p>
        </div>

        <!-- Misi Sekolah -->
        <div class="profile-card" data-aos="fade-up" data-aos-delay="300">
            <h2>Misi Sekolah</h2>
            <ul class="misi-list">
                @foreach($profile['misi'] as $index => $misi)
                    <li>
                        <span class="misi-number">{{ $index + 1 }}</span>
                        <span>{{ trim($misi) }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

    </div>
</section>
@endsection