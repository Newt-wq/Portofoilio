<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Admin Panel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/feather-icons/dist/feather.min.js"></script>
    <style>
        :root {
            --bg:         #0a0f1e;
            --surface:    #111827;
            --surface-2:  #1a2235;
            --border:     rgba(255,255,255,0.06);
            --border-2:   rgba(255,255,255,0.1);
            --accent:     #6366f1;
            --accent-dim: rgba(99,102,241,0.15);
            --green:      #10b981;
            --green-dim:  rgba(16,185,129,0.12);
            --yellow:     #f59e0b;
            --yellow-dim: rgba(245,158,11,0.12);
            --red:        #ef4444;
            --red-dim:    rgba(239,68,68,0.12);
            --blue:       #3b82f6;
            --blue-dim:   rgba(59,130,246,0.12);
            --text:       #f1f5f9;
            --text-2:     #cbd5e1;
            --muted:      #64748b;
            --radius:     10px;
            --radius-lg:  14px;
        }

        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ── Topbar ─────────────────────────────── */
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            height: 60px;
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 100;
            flex-shrink: 0;
        }

        .topbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }
        .brand-icon {
            width: 32px; height: 32px;
            background: var(--accent);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
        }
        .brand-icon svg { width: 16px; height: 16px; color: #fff; }
        .brand-name {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--text);
            letter-spacing: 0.5px;
        }
        .brand-name span {
            font-weight: 400;
            color: var(--muted);
            font-size: 0.8rem;
            margin-left: 4px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        .user-pill {
            display: flex; align-items: center; gap: 8px;
            background: var(--surface-2);
            border: 1px solid var(--border-2);
            border-radius: 8px;
            padding: 0.4rem 0.85rem;
            font-size: 0.83rem;
            font-weight: 500;
            color: var(--text-2);
        }
        .user-pill svg { width: 14px; height: 14px; color: var(--accent); }

        /* ── Buttons ─────────────────────────────── */
        .btn {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 0.45rem 1rem;
            border-radius: var(--radius);
            font-size: 0.83rem; font-weight: 600;
            font-family: 'Inter', sans-serif;
            text-decoration: none; border: none;
            cursor: pointer; transition: all 0.18s ease;
            white-space: nowrap;
        }
        .btn svg { width: 14px; height: 14px; flex-shrink: 0; }

        .btn-primary {
            background: var(--accent); color: #fff;
        }
        .btn-primary:hover {
            background: #5254cc;
            box-shadow: 0 4px 14px rgba(99,102,241,0.35);
            transform: translateY(-1px);
        }

        .btn-ghost {
            background: transparent;
            color: var(--muted);
            border: 1px solid var(--border-2);
        }
        .btn-ghost:hover {
            background: var(--surface-2);
            color: var(--text);
            border-color: var(--border-2);
        }

        .btn-danger {
            background: transparent;
            color: var(--red);
            border: 1px solid rgba(239,68,68,0.25);
        }
        .btn-danger:hover { background: var(--red); color: #fff; }

        /* Action icon buttons */
        .btn-action {
            width: 32px; height: 32px; padding: 0;
            display: inline-flex; align-items: center; justify-content: center;
            border-radius: 8px; border: 1px solid transparent;
            cursor: pointer; text-decoration: none; transition: all 0.18s;
        }
        .btn-action svg { width: 14px; height: 14px; }
        .btn-view  { background: var(--blue-dim);   color: var(--blue);   border-color: rgba(59,130,246,0.2); }
        .btn-edit  { background: var(--yellow-dim);  color: var(--yellow);  border-color: rgba(245,158,11,0.2); }
        .btn-del   { background: var(--red-dim);    color: var(--red);    border-color: rgba(239,68,68,0.2); }
        .btn-view:hover { background: var(--blue);   color: #fff; border-color: var(--blue); }
        .btn-edit:hover { background: var(--yellow);  color: #fff; border-color: var(--yellow); }
        .btn-del:hover  { background: var(--red);   color: #fff; border-color: var(--red); }

        /* ── Main Content ─────────────────────────── */
        .main {
            padding: 2rem;
            max-width: 1120px;
            margin: 0 auto;
            width: 100%;
        }

        /* ── Page Header ─────────────────────────── */
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.75rem;
        }
        .page-header-left h1 {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--text);
        }
        .page-header-left p {
            font-size: 0.82rem;
            color: var(--muted);
            margin-top: 2px;
        }

        /* ── Stats ─────────────────────────────── */
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1.75rem;
        }
        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 1.25rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .stat-icon {
            width: 44px; height: 44px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .stat-icon svg { width: 20px; height: 20px; }
        .stat-icon.accent { background: var(--accent-dim); color: var(--accent); }
        .stat-icon.green  { background: var(--green-dim);  color: var(--green); }
        .stat-val  { font-size: 1.65rem; font-weight: 800; line-height: 1; letter-spacing: -0.5px; }
        .stat-label { font-size: 0.76rem; color: var(--muted); margin-top: 3px; font-weight: 500; }

        /* ── Alert ─────────────────────────────── */
        .alert {
            display: flex; align-items: center; gap: 10px;
            padding: 0.85rem 1.2rem;
            border-radius: var(--radius);
            font-size: 0.85rem; font-weight: 500;
            margin-bottom: 1.5rem;
        }
        .alert svg { width: 16px; height: 16px; flex-shrink: 0; }
        .alert-success {
            background: var(--green-dim);
            color: var(--green);
            border: 1px solid rgba(16,185,129,0.25);
        }

        /* ── Card ─────────────────────────────── */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            overflow: hidden;
        }
        .card-header {
            display: flex; align-items: center; justify-content: space-between;
            padding: 1.1rem 1.5rem;
            border-bottom: 1px solid var(--border);
        }
        .card-title {
            display: flex; align-items: center; gap: 8px;
            font-size: 0.92rem; font-weight: 700;
        }
        .card-title svg { width: 16px; height: 16px; color: var(--accent); }

        /* ── Table ─────────────────────────────── */
        .table-wrap { overflow-x: auto; }

        table { width: 100%; border-collapse: collapse; }

        thead tr { border-bottom: 1px solid var(--border); }
        th {
            padding: 0.75rem 1.25rem;
            text-align: left;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--muted);
        }
        td {
            padding: 0.9rem 1.25rem;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
            font-size: 0.875rem;
        }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr { transition: background 0.12s; }
        tbody tr:hover { background: rgba(255,255,255,0.02); }

        .td-num  { color: var(--muted); font-size: 0.8rem; width: 48px; }
        .td-img  { width: 100px; }

        .project-thumb {
            width: 84px; height: 56px;
            border-radius: 8px;
            object-fit: cover;
            background: var(--surface-2);
            display: block;
            border: 1px solid var(--border);
        }
        .no-img {
            width: 84px; height: 56px;
            border-radius: 8px;
            background: var(--surface-2);
            border: 1px solid var(--border);
            display: flex; align-items: center; justify-content: center;
        }
        .no-img svg { width: 18px; height: 18px; color: var(--muted); }

        .project-name { font-weight: 600; color: var(--text); }
        .project-link {
            color: var(--blue);
            font-size: 0.8rem;
            text-decoration: none;
            display: inline-flex; align-items: center; gap: 4px;
        }
        .project-link:hover { text-decoration: underline; }
        .project-link svg { width: 11px; height: 11px; }

        .actions-cell { display: flex; gap: 6px; }
        .td-actions { width: 110px; }

        /* ── Empty State ─────────────────────────── */
        .empty-state {
            text-align: center;
            padding: 4rem 1rem;
            color: var(--muted);
        }
        .empty-icon {
            width: 56px; height: 56px;
            background: var(--surface-2);
            border: 1px solid var(--border);
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1rem;
        }
        .empty-icon svg { width: 24px; height: 24px; }
        .empty-state h3 { font-size: 1rem; font-weight: 600; color: var(--text-2); margin-bottom: 4px; }
        .empty-state p  { font-size: 0.83rem; }
        .empty-state .btn { margin-top: 1.25rem; }

        /* ── Responsive ─────────────────────────── */
        @media (max-width: 640px) {
            .topbar { padding: 0 1rem; }
            .main   { padding: 1.25rem 1rem; }
            .brand-name span, .user-pill { display: none; }
            th:nth-child(4) { display: none; }
            td:nth-child(4) { display: none; }
        }

        /* ── Forms ─────────────────────────────── */
        .form-group {
            margin-bottom: 1.25rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-2);
        }
        .form-control {
            width: 100%;
            padding: 0.75rem 1rem;
            background: var(--surface-2);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            color: var(--text);
            font-family: inherit;
            font-size: 0.9rem;
            transition: all 0.2s;
        }
        .form-control:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-dim);
        }
        .form-error {
            color: var(--red);
            font-size: 0.8rem;
            margin-top: 0.4rem;
            display: block;
        }
    </style>
</head>
<body>

    <!-- Topbar -->
    <header class="topbar">
        <a href="{{ route('admin.dashboard') }}" class="topbar-brand">
            <div class="brand-icon"><i data-feather="layers"></i></div>
            <div class="brand-name">Porto<span>/ Admin</span></div>
        </a>
        <div class="topbar-right">
            <div class="user-pill">
                <i data-feather="user"></i>
                {{ auth()->user()->name ?? 'Admin' }}
            </div>
            <a href="{{ route('home') }}" target="_blank" class="btn btn-ghost">
                <i data-feather="external-link"></i> Lihat Web
            </a>
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-danger">
                    <i data-feather="log-out"></i> Logout
                </button>
            </form>
        </div>
    </header>

    <main class="main">
        @if(session('success'))
            <div class="alert alert-success">
                <i data-feather="check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

    <script>feather.replace();</script>
</body>
</html>
