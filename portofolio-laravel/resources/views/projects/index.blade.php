@extends('layouts.app')

@section('content')
<!-- Projects Section -->
<section id="projects">
    <div class="section-header" style="text-align: center; margin-bottom: 3rem;">
        <h2 style="font-size: 2.8rem; color: var(--text-main);">My <span
                style="color: var(--accent);">Projects</span></h2>
        <p style="color: var(--text-muted);">Beberapa karya dan studi kasus terbaik yang pernah saya kembangkan.</p>
    </div>

    <div class="projects-grid">
        @forelse($projects as $project)
            <div class="project-card">
                <div class="project-img">
                    <img src="{{ asset($project->image_url) }}" alt="{{ $project->title }}"
                        style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div class="project-info">
                    <h3>{{ $project->title }}</h3>
                    <p>{!! nl2br(e($project->description)) !!}</p>
                    <div class="project-tags">
                        <a href="{{ $project->link }}" target="_blank" style="color: #fff; text-decoration: none; font-size: 0.8rem; background: var(--accent); color: #0f172a; padding: 5px 10px; border-radius: 5px; font-weight: bold;">Lihat Project</a>
                    </div>
                </div>
            </div>
        @empty
            <p style="text-align:center; color: #94a3b8; width: 100%; grid-column: 1 / -1;">Belum ada project yang ditambahkan.</p>
        @endforelse
    </div>
</section>
@endsection
