@extends('layouts.app')

@section('title', 'Kontak - SD Negeri 6 Tubanan')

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

    /* SECTION */
    .contact-section {
        padding: clamp(2rem, 8vw, 4rem) 0;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 1.5rem;
    }

    /* ✅ GRID FIX */
    .contact-container {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: clamp(2rem, 5vw, 4rem);
    }

    /* CONTACT INFO */
    .contact-info {
        background: var(--white);
        padding: clamp(1.5rem, 5vw, 3rem);
        border-radius: 24px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        height: min-content;
    }

    .contact-info h2 {
        font-size: clamp(1.5rem, 4vw, 2rem);
        color: var(--primary-brown);
        margin-bottom: clamp(1.5rem, 4vw, 2.5rem);
        font-weight: 700;
    }

    .info-item {
        display: flex;
        gap: 1.25rem;
        margin-bottom: 2rem;
    }

    .info-icon {
        width: clamp(50px, 8vw, 60px);
        height: clamp(50px, 8vw, 60px);
        background: linear-gradient(135deg, var(--primary-brown), var(--soft-brown));
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--white);
        font-size: 1.25rem;
        flex-shrink: 0;
        box-shadow: 0 8px 15px rgba(111, 78, 55, 0.2);
    }

    .info-content h3 {
        color: var(--primary-brown);
        margin-bottom: 0.4rem;
        font-size: 1.1rem;
        font-weight: 700;
    }

    .info-content p {
        color: #555;
        line-height: 1.6;
        font-size: 0.95rem;
    }

    /* FORM */
    .contact-form {
        background: var(--white);
        padding: clamp(1.5rem, 5vw, 3rem);
        border-radius: 24px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    }

    .contact-form h2 {
        font-size: clamp(1.5rem, 4vw, 2rem);
        color: var(--primary-brown);
        margin-bottom: clamp(1.5rem, 4vw, 2.5rem);
        font-weight: 700;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group label {
        display: block;
        font-weight: 700;
        color: var(--primary-brown);
        margin-bottom: 0.5rem;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 0.9rem 1.25rem;
        border: 2px solid #f0f0f0;
        border-radius: 12px;
        font-family: 'Poppins', sans-serif;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        background-color: #fafafa;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: var(--soft-brown);
        background-color: white;
        box-shadow: 0 5px 15px rgba(111, 78, 55, 0.05);
    }

    .form-group textarea {
        min-height: 150px;
        resize: vertical;
    }

    .btn-submit {
        width: 100%;
        padding: 1rem;
        background: var(--primary-brown);
        color: white;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
        font-size: 1rem;
    }

    .btn-submit:hover {
        background: var(--soft-brown);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(111, 78, 55, 0.2);
    }

    /* ALERT */
    .alert {
        padding: 1rem 1.5rem;
        border-radius: 12px;
        margin-bottom: 1.5rem;
        font-size: 0.95rem;
        font-weight: 500;
    }

    /* MAP FIX */
    .map-container {
        margin-top: clamp(2rem, 8vw, 4rem);
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 15px 40px rgba(0,0,0,0.08);
        border: 8px solid white;
    }

    @media (max-width: 768px) {
        .contact-container {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection


@section('content')

<div class="page-header">
    <div class="container">
        <h1>Kontak Kami</h1>
    </div>
</div>

<section class="contact-section">
<div class="container">

<div class="contact-container">

    <!-- INFO -->
    <div class="contact-info">
        <h2>Hubungi Kami</h2>

        <div class="info-item">
            <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
            <div class="info-content">
                <h3>Alamat</h3>
                <p>{{ $contact['address'] }}</p>
            </div>
        </div>

        <div class="info-item">
            <div class="info-icon"><i class="fas fa-phone"></i></div>
            <div class="info-content">
                <h3>Telepon</h3>
                <p>{{ $contact['phone'] }}</p>
            </div>
        </div>

        <div class="info-item">
            <div class="info-icon"><i class="fas fa-envelope"></i></div>
            <div class="info-content">
                <h3>Email</h3>
                <p>{{ $contact['email'] }}</p>
            </div>
        </div>

    </div>

    <!-- FORM -->
    <div class="contact-form">
        <h2>Kirim Pesan</h2>

        @if(session('success') || request()->query('success') == 1)
            <div class="alert alert-success">
                {{ session('success') ?? 'Pesan Anda berhasil dikirim. Terima Kasih!' }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('contact.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required>
                @error('name')<div class="alert alert-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required>
                @error('email')<div class="alert alert-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label>Subjek</label>
                <input type="text" name="subject" value="{{ old('subject') }}" required>
                @error('subject')<div class="alert alert-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label>Pesan</label>
                <textarea name="message" required>{{ old('message') }}</textarea>
                @error('message')<div class="alert alert-error">{{ $message }}</div>@enderror
            </div>

            <button type="submit" class="btn-submit">
                <i class="fas fa-paper-plane"></i> Kirim Pesan
            </button>

        </form>
    </div>

</div>

<!-- ✅ MAP BENAR -->
<div class="map-container">

<div class="embed-map-responsive">
    <div class="embed-map-container">
        <iframe
            class="embed-map-frame"
            src="https://maps.google.com/maps?width=600&height=400&hl=en&q=sdn%206%20tubanan&t=&z=14&ie=UTF8&iwloc=B&output=embed"
            loading="lazy"
            allowfullscreen>
        </iframe>
    </div>
</div>

</div>

</div>
</section>

@endsection