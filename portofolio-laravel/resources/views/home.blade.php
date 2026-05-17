@extends('layouts.app')

@section('content')
<!-- Home Section -->
<section id="home" class="hero">
    <div class="hero-content">
        <h3>HI, I AM</h3>
        <h1>Ariel Dien<span class="dot">.</span></h1>
        <h2>A <span id="typewriter"></span><span class="cursor">|</span></h2>
        <p>An enthusiastic learner deeply interested in exploring Cyber Security concepts and experimenting with
            modern Frontend Development.</p>

        <div class="hero-buttons">
            <a href="{{ route('contact') }}" class="btn-primary">Work with Me</a>
            <a href="{{ route('about') }}" class="btn-outline">Learn More</a>
        </div>

        <div class="hero-socials">
            <a href="https://www.instagram.com/dienariel/" target="_blank" aria-label="Instagram"><i
                    data-feather="instagram"></i></a>
            <a href="https://github.com/muhammaddien-oss" target="_blank" aria-label="GitHub"><i
                    data-feather="github"></i></a>
            <a href="https://id.linkedin.com/in/dienariel" target="_blank" aria-label="LinkedIn"><i
                    data-feather="linkedin"></i></a>
        </div>
    </div>
    <div class="hero-image">
        <!-- Lanyard ID Card -->
        <div class="lanyard">
            <div class="lanyard-rope"></div>
            <div class="id-card">
                <div class="id-card-header">
                    <span class="id-label">PORTOFOLIO</span>
                    <span class="id-year">2025</span>
                </div>
                <div class="id-photo">
                    <img src="{{ asset('img/saya.png') }}" alt="Ariel Dien">
                </div>
                <div class="id-card-body">
                    <h4>Ariel Dien</h4>
                    <p>Cyber Security Enthusiast</p>
                    <div class="id-divider"></div>
                    <span class="id-tag">Cyber Security &bull; Pentest &bull; CTF</span>
                </div>
                <div class="id-card-footer">
                    <div class="id-barcode">
                        <div></div>
                        <div></div>
                        <div></div>
                        <div></div>
                        <div></div>
                        <div></div>
                        <div></div>
                        <div></div>
                        <div></div>
                        <div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    // Typewriter Effect
    const words = ['UI/UX Enthusiast', 'Cyber Security Enthusiast', 'Lifelong Learner', 'Creative Explorer', 'Frontend Learner'];
    let wordIndex = 0;
    let charIndex = 0;
    let isDeleting = false;
    const target = document.getElementById('typewriter');

    function type() {
        if(!target) return;
        const current = words[wordIndex];
        if (isDeleting) {
            target.textContent = current.substring(0, charIndex - 1);
            charIndex--;
        } else {
            target.textContent = current.substring(0, charIndex + 1);
            charIndex++;
        }

        let speed = isDeleting ? 60 : 100;

        if (!isDeleting && charIndex === current.length) {
            speed = 1800; // pause before deleting
            isDeleting = true;
        } else if (isDeleting && charIndex === 0) {
            isDeleting = false;
            wordIndex = (wordIndex + 1) % words.length;
            speed = 400;
        }

        setTimeout(type, speed);
    }

    type();
</script>
@endsection
