<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Data Menteri</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --brand-1: #4f46e5;
            --brand-2: #7c3aed;
        }
        body {
            font-family: 'Inter', system-ui, sans-serif;
            background: #f4f6fb;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        main { flex: 1; }
        .navbar-custom {
            background: linear-gradient(135deg, var(--brand-1), var(--brand-2));
            box-shadow: 0 4px 20px rgba(79, 70, 229, .25);
        }
        .navbar-custom .nav-link { color: rgba(255,255,255,.8); font-weight: 500; }
        .navbar-custom .nav-link:hover,
        .navbar-custom .nav-link.active { color: #fff; }
        .navbar-custom .nav-link.active { border-bottom: 2px solid #fff; }
        .card-soft {
            border: 0;
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(15, 23, 42, .06);
        }
        .btn-brand {
            background: linear-gradient(135deg, var(--brand-1), var(--brand-2));
            border: 0;
            color: #fff;
            font-weight: 600;
        }
        .btn-brand:hover { color: #fff; opacity: .92; transform: translateY(-1px); }
        .avatar {
            width: 42px; height: 42px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--brand-1), var(--brand-2));
            color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700;
            flex-shrink: 0;
        }
        .table thead th {
            font-size: .75rem;
            text-transform: uppercase;
            letter-spacing: .05em;
            color: #64748b;
            background: #f8fafc;
            border-bottom: 0;
        }
        .table > :not(caption) > * > * { padding: .9rem 1rem; }
        .badge-jabatan {
            background: #eef2ff;
            color: var(--brand-1);
            font-weight: 600;
            padding: .45em .8em;
            border-radius: 999px;
        }
        footer { color: #94a3b8; font-size: .875rem; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand navbar-dark navbar-custom mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ url('/') }}">
            <i class="bi bi-bank2 me-2"></i>Data Menteri RI
        </a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">
                <i class="bi bi-house-door me-1"></i>Beranda
            </a>
            <a class="nav-link {{ request()->is('menteri*') ? 'active' : '' }}" href="{{ route('menteri.index') }}">
                <i class="bi bi-people me-1"></i>Data Menteri
            </a>
        </div>
    </div>
</nav>

<main class="container pb-5">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</main>

<footer class="text-center py-4">
    Praktikum Cloud Computing &middot; Laravel + Nginx + MySQL
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>