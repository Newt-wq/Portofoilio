@extends('layouts.admin')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1>Edit Project</h1>
        <p>Perbarui detail project <strong>{{ $project->title }}</strong> di bawah ini.</p>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-ghost">
        <i data-feather="arrow-left"></i> Kembali
    </a>
</div>

<div class="card" style="max-width: 600px;">
    <div class="card-header">
        <div class="card-title">
            <i data-feather="edit-2"></i>
            Form Edit Project
        </div>
    </div>
    <div style="padding: 1.5rem;">
        <form action="{{ route('admin.projects.update', $project) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="title">Judul Project <span style="color:var(--red);">*</span></label>
                <input type="text" id="title" name="title" class="form-control" value="{{ old('title', $project->title) }}" required autofocus>
                @error('title') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="description">Deskripsi Project</label>
                <textarea id="description" name="description" class="form-control" rows="4">{{ old('description', $project->description) }}</textarea>
                @error('description') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="image_url">URL Gambar <span style="color:var(--muted); font-weight:400;">(Opsional, e.g. img/project/1.png)</span></label>
                <input type="text" id="image_url" name="image_url" class="form-control" value="{{ old('image_url', $project->image_url) }}">
                @error('image_url') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="link">Link Project / URL <span style="color:var(--muted); font-weight:400;">(Opsional)</span></label>
                <input type="url" id="link" name="link" class="form-control" value="{{ old('link', $project->link) }}">
                @error('link') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div style="margin-top: 2rem;">
                <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">
                    <i data-feather="save"></i> Perbarui Project
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
