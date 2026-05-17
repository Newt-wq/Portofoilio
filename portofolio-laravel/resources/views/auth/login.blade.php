<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Admin Panel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/feather-icons/dist/feather.min.js"></script>
    <style>
        /* Reset bersih — tidak bergantung style.css */
        *, *::before, *::after {
            margin: 0; padding: 0;
            box-sizing: border-box;
        }

        :root {
            --bg:      #0a0f1e;
            --surface: #111827;
            --border:  rgba(255,255,255,0.08);
            --accent:  #6366f1;
            --accent-h:#5254cc;
            --red:     #ef4444;
            --text:    #f1f5f9;
            --muted:   #64748b;
            --text-2:  #94a3b8;
        }

        html, body {
            height: 100%;
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 1.5rem;
            /* Subtle grid background */
            background-image:
                linear-gradient(rgba(99,102,241,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(99,102,241,0.04) 1px, transparent 1px);
            background-size: 40px 40px;
        }

        /* ── Card ── */
        .login-card {
            width: 100%;
            max-width: 400px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 2.5rem;
            box-shadow: 0 24px 60px rgba(0,0,0,0.5);
        }

        /* ── Brand ── */
        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 2rem;
        }
        .brand-icon {
            width: 36px; height: 36px;
            background: var(--accent);
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
        }
        .brand-icon svg { width: 18px; height: 18px; color: #fff; }
        .brand-text {
            font-size: 1rem;
            font-weight: 700;
            color: var(--text);
            letter-spacing: 0.3px;
        }
        .brand-text span {
            color: var(--muted);
            font-weight: 400;
            font-size: 0.85rem;
            margin-left: 4px;
        }

        /* ── Heading ── */
        .login-heading h1 {
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--text);
            letter-spacing: -0.3px;
        }
        .login-heading p {
            font-size: 0.84rem;
            color: var(--muted);
            margin-top: 4px;
            margin-bottom: 1.75rem;
        }

        /* ── Error Alert ── */
        .alert-error {
            display: flex; align-items: center; gap: 8px;
            background: rgba(239,68,68,0.1);
            border: 1px solid rgba(239,68,68,0.25);
            color: var(--red);
            border-radius: 8px;
            padding: 0.75rem 1rem;
            font-size: 0.84rem;
            font-weight: 500;
            margin-bottom: 1.25rem;
        }
        .alert-error svg { width: 15px; height: 15px; flex-shrink: 0; }

        /* ── Form ── */
        .form-group { margin-bottom: 1.1rem; }

        .form-group label {
            display: flex; align-items: center; gap: 6px;
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--text-2);
            text-transform: uppercase;
            letter-spacing: 0.6px;
            margin-bottom: 0.45rem;
        }
        .form-group label svg { width: 12px; height: 12px; }

        .input-wrap { position: relative; }

        .form-group input {
            width: 100%;
            padding: 0.7rem 1rem;
            background: rgba(0,0,0,0.3);
            border: 1px solid var(--border);
            border-radius: 9px;
            color: var(--text);
            font-size: 0.9rem;
            font-family: 'Inter', sans-serif;
            outline: none;
            transition: border-color 0.18s, box-shadow 0.18s;
        }
        .form-group input::placeholder { color: var(--muted); }
        .form-group input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(99,102,241,0.18);
            background: rgba(0,0,0,0.35);
        }

        /* ── Submit Button ── */
        .btn-submit {
            width: 100%;
            padding: 0.75rem;
            background: var(--accent);
            color: #fff;
            border: none;
            border-radius: 9px;
            font-size: 0.92rem;
            font-weight: 700;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: background 0.18s, transform 0.1s, box-shadow 0.18s;
            margin-top: 0.5rem;
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .btn-submit svg { width: 16px; height: 16px; }
        .btn-submit:hover {
            background: var(--accent-h);
            box-shadow: 0 6px 18px rgba(99,102,241,0.35);
        }
        .btn-submit:active { transform: scale(0.98); }

        /* ── Footer link ── */
        .back-link {
            display: flex; align-items: center; justify-content: center; gap: 6px;
            margin-top: 1.5rem;
            color: var(--muted);
            text-decoration: none;
            font-size: 0.82rem;
            font-weight: 500;
            transition: color 0.18s;
        }
        .back-link svg { width: 14px; height: 14px; }
        .back-link:hover { color: var(--text); }

        /* ── Divider ── */
        .divider {
            height: 1px;
            background: var(--border);
            margin: 1.5rem 0;
        }
    </style>
</head>
<body>

    <div class="login-card">

        <!-- Brand -->
        <div class="brand">
            <div class="brand-icon"><i data-feather="layers"></i></div>
            <div class="brand-text">Porto<span>/ Admin</span></div>
        </div>

        <!-- Heading -->
        <div class="login-heading">
            <h1>Selamat datang</h1>
            <p>Masuk untuk mengelola konten portofolio.</p>
        </div>

        <!-- Error -->
        @if ($errors->any())
        <div class="alert-error">
            <i data-feather="alert-circle"></i>
            Email atau password salah.
        </div>
        @endif

        <!-- Form -->
        <form method="POST" action="{{ route('login') }}">
            @csrf
            
            <div class="form-group">
                <label><i data-feather="mail"></i> Email</label>
                <div class="input-wrap">
                    <input
                        type="email"
                        name="email"
                        id="email"
                        placeholder="Masukkan email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                        autofocus
                    >
                </div>
            </div>

            <div class="form-group">
                <label><i data-feather="lock"></i> Password</label>
                <div class="input-wrap">
                    <input
                        type="password"
                        name="password"
                        id="password"
                        placeholder="Masukkan password"
                        required
                        autocomplete="current-password"
                    >
                </div>
            </div>

            <button type="submit" class="btn-submit">
                <i data-feather="log-in"></i> Masuk
            </button>
        </form>

        <div class="divider"></div>

        <a href="{{ route('home') }}" class="back-link">
            <i data-feather="arrow-left"></i> Kembali ke Website
        </a>

    </div>

    <script>feather.replace();</script>
</body>
</html>
