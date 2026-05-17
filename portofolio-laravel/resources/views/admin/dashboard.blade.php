@extends('layouts.admin')

@section('content')
<!-- Page Header -->
<div class="page-header">
    <div class="page-header-left">
        <h1>Kelola Project</h1>
        <p>Manage semua project yang tampil di portofolio.</p>
    </div>
    <a href="{{ route('admin.projects.create') }}" class="btn btn-primary">
        <i data-feather="plus"></i> Tambah Project
    </a>
</div>

<!-- Stats -->
<div class="stats">
    <div class="stat-card">
        <div class="stat-icon accent"><i data-feather="folder"></i></div>
        <div>
            <div class="stat-val">{{ $total }}</div>
            <div class="stat-label">Total Project</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i data-feather="globe"></i></div>
        <div>
            <div class="stat-val">Live</div>
            <div class="stat-label">Status Website</div>
        </div>
    </div>
</div>

<!-- Table Card -->
<div class="card">
    <div class="card-header">
        <div class="card-title">
            <i data-feather="list"></i>
            Daftar Project
        </div>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th class="td-num">#</th>
                    <th class="td-img">Gambar</th>
                    <th>Judul Project</th>
                    <th>Link</th>
                    <th class="td-actions" style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($projects as $index => $project)
                    <tr>
                        <td class="td-num">{{ $index + 1 }}</td>
                        <td class="td-img">
                            @if($project->image_url)
                                <img src="{{ asset($project->image_url) }}" alt="Project" class="project-thumb">
                            @else
                                <div class="no-img"><i data-feather="image"></i></div>
                            @endif
                        </td>
                        <td><span class="project-name">{{ $project->title }}</span></td>
                        <td>
                            @if($project->link)
                            <a href="{{ $project->link }}" target="_blank" class="project-link">
                                {{ Str::limit($project->link, 30) }}
                                <i data-feather="external-link"></i>
                            </a>
                            @else
                                <span style="color:var(--muted);font-size:0.8rem;">—</span>
                            @endif
                        </td>
                        <td>
                            <div class="actions-cell" style="justify-content:center;">
                                <a href="{{ route('admin.projects.edit', $project) }}" class="btn-action btn-edit" title="Edit">
                                    <i data-feather="edit-2"></i>
                                </a>
                                <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action btn-del" title="Hapus" onclick="return confirm('Yakin ingin menghapus project ini?');">
                                        <i data-feather="trash-2"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <div class="empty-icon"><i data-feather="inbox"></i></div>
                                <h3>Belum ada project</h3>
                                <p>Mulai tambahkan project pertama kamu.</p>
                                <a href="{{ route('admin.projects.create') }}" class="btn btn-primary">
                                    <i data-feather="plus"></i> Tambah Project
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
