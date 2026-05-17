@extends('layouts.app')

@section('content')
<!-- About Section -->
<section id="about">
    <!-- Top Section: Photo + Bio -->
    <div class="about-hero">
        <div class="about-image">
            <img src="{{ asset('img/saya.png') }}" alt="Ariel Dien">
        </div>

        <div class="about-text">
            <h2>About <span>Me</span></h2>
            <p>Halo! Saya adalah mahasiswa Teknik Informatika yang memiliki ketertarikan besar untuk terus belajar
                dan mengeksplorasi dunia teknologi.</p>
            <p>Saat ini saya sedang antusias mempelajari berbagai hal baru, mulai dari dasar-dasar Cyber Security
                hingga mencoba bereksperimen dengan Frontend Web Development.</p>

            <div class="social-links">
                <a href="https://id.linkedin.com/in/dienariel" target="_blank" aria-label="LinkedIn"><i
                        data-feather="linkedin"></i></a>
                <a href="https://github.com/muhammaddien-oss" target="_blank" aria-label="GitHub"><i
                        data-feather="github"></i></a>
                <a href="https://www.instagram.com/dienariel/" target="_blank" aria-label="Instagram"><i
                        data-feather="instagram"></i></a>
            </div>
        </div>
    </div>

    <!-- Bottom Section: Education + Skills -->
    <div class="about-details-grid">
        <!-- Kolom Kiri Bawah: Pendidikan -->
        <div class="about-education">
            <h3 class="section-label">Education</h3>
            <table class="education-table">
                <thead>
                    <tr>
                        <th>Instansi</th>
                        <th>Jurusan</th>
                        <th>Tahun</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Universitas Paramadina</td>
                        <td>Teknik Informatika</td>
                        <td>2023 - Sekarang</td>
                    </tr>
                    <tr>
                        <td>SMA 17 Agustus 1945 Jakarta</td>
                        <td>Ilmu Pengetahuan Alam</td>
                        <td>2020 - 2023</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Kolom Kanan Bawah: Skills & Tools -->
        <div class="about-skills">
            <h3 class="section-label">Skills &amp; Tools</h3>
            <div class="skills-grid">
                <div class="skill-card">
                    <i data-feather="layout"></i>
                    <span>HTML &amp; CSS</span>
                </div>
                <div class="skill-card">
                    <i data-feather="code"></i>
                    <span>JavaScript</span>
                </div>
                <div class="skill-card">
                    <i data-feather="monitor"></i>
                    <span>UI/UX</span>
                </div>
                <div class="skill-card">
                    <i data-feather="shield"></i>
                    <span>Cyber Security</span>
                </div>
                <div class="skill-card">
                    <i class="fa-brands fa-figma"></i>
                    <span>Figma</span>
                </div>
                <div class="skill-card">
                    <i class="fa-solid fa-palette"></i>
                    <span>Canva</span>
                </div>
                <div class="skill-card">
                    <i class="fa-brands fa-microsoft"></i>
                    <span>MS Office</span>
                </div>
                <div class="skill-card">
                    <i class="fa-solid fa-film"></i>
                    <span>CapCut</span>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
