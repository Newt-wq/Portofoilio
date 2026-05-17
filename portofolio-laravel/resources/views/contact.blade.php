@extends('layouts.app')

@section('content')
<!-- Contact Section -->
<section id="contact">
    <div class="section-header" style="text-align: center; margin-bottom: 4rem;">
        <h2 style="font-size: 2.8rem; color: var(--text-main);">Mari <span
                style="color: var(--accent);">Berbincang</span></h2>
        <p style="color: var(--text-muted); max-width: 600px; margin: 0 auto;">Punya proyek menarik, pertanyaan,
            atau sekadar ingin menyapa? Silakan gunakan opsi di bawah ini untuk menghubungi saya.</p>
    </div>

    <div class="contact-wrapper">
        <div class="contact-left">
            <h3>Informasi Kontak</h3>
            <p>Lebih suka menghubungi langsung? Berikut detail kontak saya.</p>
            <div class="contact-info-list">
                <div class="info-item">
                    <div class="icon-box">
                        <i data-feather="mail"></i>
                    </div>
                    <div>
                        <h4>Email</h4>
                        <p>dienariel3@gmail.com</p>
                    </div>
                </div>
                <div class="info-item">
                    <div class="icon-box">
                        <i data-feather="phone"></i>
                    </div>
                    <div>
                        <h4>Telfon / WhatsApp</h4>
                        <p>085888770483</p>
                    </div>
                </div>
                <div class="info-item">
                    <div class="icon-box">
                        <i data-feather="map-pin"></i>
                    </div>
                    <div>
                        <h4>Lokasi</h4>
                        <p>Jakarta, Indonesia</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="contact-right">
            @if(session('success'))
                <div style="margin-bottom: 1rem; padding: 1rem; background: rgba(79, 70, 229, 0.2); border-left: 4px solid var(--accent); border-radius: 4px; color: var(--text-main);">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('contact.send') }}" method="POST" class="contact-form">
                @csrf
                <div class="form-row">
                    <div class="input-box">
                        <input type="text" name="name" placeholder="Nama Lengkap" value="{{ old('name') }}" required>
                        @error('name') <span style="color: #ef4444; font-size: 0.85rem;">{{ $message }}</span> @enderror
                    </div>
                    <div class="input-box">
                        <input type="email" name="email" placeholder="Alamat Email" value="{{ old('email') }}" required>
                        @error('email') <span style="color: #ef4444; font-size: 0.85rem;">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="input-box">
                    <input type="text" name="subjek" placeholder="Subjek / Penawaran" value="{{ old('subjek') }}" required>
                    @error('subjek') <span style="color: #ef4444; font-size: 0.85rem;">{{ $message }}</span> @enderror
                </div>
                <div class="input-box">
                    <textarea name="message" placeholder="Tulis pesan atau penawaran Anda di sini..." required>{{ old('message') }}</textarea>
                    @error('message') <span style="color: #ef4444; font-size: 0.85rem;">{{ $message }}</span> @enderror
                </div>
                <button type="submit" class="btn-primary"
                    style="width: 100%; border: none; cursor: pointer; display: flex; justify-content: center; align-items: center; gap: 10px;">
                    Kirim Pesan <i data-feather="send" style="width: 18px;"></i>
                </button>
            </form>
        </div>
    </div>
</section>
@endsection
