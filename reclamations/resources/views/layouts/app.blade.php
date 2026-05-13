<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="/favicon.ico">
    <link rel="icon" type="image/x-icon" href="/favicon.ico">
    <title>AdaRec</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        a::after, button::after, .btn::after { content: none !important; }

        /* Light mode */
        [data-theme="light"] {
            --bg-body: #f0f2f5;
            --bg-sidebar: linear-gradient(160deg, #0f172a 0%, #1e293b 100%);
            --bg-card: #ffffff;
            --bg-topbar: #ffffff;
            --bg-table-head: #f8fafc;
            --bg-filter: #ffffff;
            --text-primary: #0f172a;
            --text-secondary: #64748b;
            --text-muted: #94a3b8;
            --border-color: #f1f5f9;
            --border-input: #e2e8f0;
            --topbar-border: #e8ecf0;
            --table-hover: #f8fafc;
            --toggle-bg: #e2e8f0;
            --toggle-icon: '🌙';
        }

        /* Dark mode */
        [data-theme="dark"] {
            --bg-body: #0f172a;
            --bg-sidebar: linear-gradient(160deg, #020617 0%, #0f172a 100%);
            --bg-card: #1e293b;
            --bg-topbar: #1e293b;
            --bg-table-head: #0f172a;
            --bg-filter: #1e293b;
            --text-primary: #f1f5f9;
            --text-secondary: #94a3b8;
            --text-muted: #64748b;
            --border-color: #334155;
            --border-input: #334155;
            --topbar-border: #334155;
            --table-hover: #0f172a;
            --toggle-bg: #6366f1;
            --toggle-icon: '☀️';
        }
        [data-theme="dark"] body {
    color: var(--text-primary);
}

[data-theme="dark"] p,
[data-theme="dark"] span:not(.badge),
[data-theme="dark"] h1,
[data-theme="dark"] h2,
[data-theme="dark"] h3,
[data-theme="dark"] h4,
[data-theme="dark"] h5,
[data-theme="dark"] h6,
[data-theme="dark"] label,
[data-theme="dark"] td,
[data-theme="dark"] th,
[data-theme="dark"] small {
    color: var(--text-primary) !important;
}

[data-theme="dark"] .text-muted {
    color: var(--text-secondary) !important;
}

[data-theme="dark"] .form-control,
[data-theme="dark"] .form-select {
    background: #1e293b !important;
    border-color: #334155 !important;
    color: #f1f5f9 !important;
}

[data-theme="dark"] .btn-outline-primary {
    color: #818cf8 !important;
    border-color: #818cf8 !important;
}

[data-theme="dark"] .btn-outline-secondary {
    color: #94a3b8 !important;
    border-color: #475569 !important;
}

[data-theme="dark"] .btn-outline-danger {
    color: #f87171 !important;
    border-color: #f87171 !important;
}

[data-theme="dark"] .alert-success {
    background: #064e3b !important;
    color: #6ee7b7 !important;
}

[data-theme="dark"] .alert-danger {
    background: #450a0a !important;
    color: #fca5a5 !important;
}
[data-theme="dark"] .table,
[data-theme="dark"] .table-responsive,
[data-theme="dark"] tbody,
[data-theme="dark"] thead,
[data-theme="dark"] tr {
    background: var(--bg-card) !important;
    border-color: var(--border-color) !important;
}

[data-theme="dark"] .table tbody td,
[data-theme="dark"] .table thead th {
    background: var(--bg-card) !important;
    border-color: var(--border-color) !important;
    color: var(--text-primary) !important;
}

[data-theme="dark"] .table tbody tr:hover td {
    background: #0f172a !important;
}
[data-theme="dark"] ::placeholder {
    color: #64748b !important;
    opacity: 1 !important;
}

[data-theme="dark"] .form-control,
[data-theme="dark"] .form-select {
    background: #0f172a !important;
    border-color: #334155 !important;
    color: #f1f5f9 !important;
}

        body {
            background: var(--bg-body);
            min-height: 100vh;
            transition: background 0.3s;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: var(--bg-sidebar);
            position: fixed;
            top: 0; left: 0;
            padding: 0;
            z-index: 100;
            box-shadow: 4px 0 20px rgba(0,0,0,0.15);
            transition: all 0.3s;
        }
        .sidebar-brand {
            padding: 24px 24px 16px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .sidebar-brand h4 {
            color: #fff;
            font-weight: 700;
            font-size: 1.2rem;
            margin: 0;
            letter-spacing: -0.3px;
        }
        .sidebar-brand span { color: #6366f1; }
        .sidebar-section {
            padding: 20px 16px 8px;
            font-size: 10px;
            font-weight: 600;
            color: rgba(255,255,255,0.3);
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.65);
            padding: 10px 16px;
            border-radius: 10px;
            margin: 2px 8px;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }
        .sidebar .nav-link:hover {
            background: rgba(255,255,255,0.08);
            color: #fff;
        }
        .sidebar .nav-link.active {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: #fff;
            box-shadow: 0 4px 12px rgba(99,102,241,0.4);
        }
        .sidebar .nav-link i {
            font-size: 1rem;
            width: 20px;
            text-align: center;
        }
        .sidebar-user {
            position: absolute;
            bottom: 0;
            width: 100%;
            padding: 16px;
            border-top: 1px solid rgba(255,255,255,0.08);
            background: rgba(0,0,0,0.2);
        }
        .sidebar-user .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .user-avatar {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: #fff;
            font-size: 0.85rem;
            flex-shrink: 0;
        }
        .user-name { color: #fff; font-size: 0.85rem; font-weight: 600; margin: 0; }
        .user-role { font-size: 0.72rem; color: rgba(255,255,255,0.4); }

        /* Main */
        .main-content { margin-left: 260px; min-height: 100vh; }
        .topbar {
            background: var(--bg-topbar);
            padding: 16px 32px;
            border-bottom: 1px solid var(--topbar-border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 50;
            box-shadow: 0 1px 8px rgba(0,0,0,0.06);
            transition: all 0.3s;
        }
        .topbar-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--text-primary);
            margin: 0;
            transition: color 0.3s;
        }
        .page-content { padding: 32px; }

        /* Cards */
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
            background: var(--bg-card);
            transition: background 0.3s;
        }
        .card-header {
            background: var(--bg-card);
            border-bottom: 1px solid var(--border-color);
            border-radius: 16px 16px 0 0 !important;
            padding: 20px 24px;
            transition: all 0.3s;
        }

        /* Buttons */
        .btn-primary {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border: none;
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: 600;
            font-size: 0.875rem;
            box-shadow: 0 4px 12px rgba(99,102,241,0.3);
            transition: all 0.2s;
        }
        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(99,102,241,0.4);
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
        }
        .btn-outline-primary {
            border-color: #6366f1;
            color: #6366f1;
            border-radius: 8px;
            font-weight: 500;
            font-size: 0.875rem;
        }
        .btn-outline-primary:hover {
            background: #6366f1;
            border-color: #6366f1;
            color: #fff;
        }
        .btn-outline-danger { border-radius: 8px; font-size: 0.8rem; }
        .btn-outline-secondary { border-radius: 8px; font-size: 0.875rem; }

        /* Table */
        .table { font-size: 0.875rem; color: var(--text-primary); }
        .table thead th {
            background: var(--bg-table-head);
            color: var(--text-secondary);
            font-weight: 600;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: none;
            padding: 14px 20px;
            transition: all 0.3s;
        }
        .table tbody td {
            padding: 16px 20px;
            vertical-align: middle;
            border-color: var(--border-color);
            color: var(--text-primary);
            transition: all 0.3s;
        }
        .table tbody tr:hover { background: var(--table-hover); }

        /* Badges */
        .badge { border-radius: 6px; padding: 5px 10px; font-weight: 600; font-size: 0.72rem; }
        .badge-en-attente { background: #fef3c7; color: #92400e; }
        .badge-en-cours   { background: #dbeafe; color: #1e40af; }
        .badge-resolu     { background: #d1fae5; color: #065f46; }
        .badge-rejete     { background: #fee2e2; color: #991b1b; }
        .badge-admin  { background: #ede9fe; color: #5b21b6; }
        .badge-agent  { background: #dbeafe; color: #1e40af; }
        .badge-client { background: #f1f5f9; color: #475569; }

        /* Alerts */
        .alert-success {
            background: #d1fae5; border: none; color: #065f46;
            border-radius: 12px; border-left: 4px solid #10b981;
        }
        .alert-danger {
            background: #fee2e2; border: none; color: #991b1b;
            border-radius: 12px; border-left: 4px solid #ef4444;
        }

        /* Forms */
        .form-control, .form-select {
            border-radius: 10px;
            border: 1.5px solid var(--border-input);
            padding: 10px 14px;
            font-size: 0.875rem;
            transition: all 0.3s;
            background: var(--bg-card);
            color: var(--text-primary);
        }
        .form-control:focus, .form-select:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99,102,241,0.15);
            background: var(--bg-card);
            color: var(--text-primary);
        }
        .form-label {
            font-weight: 600;
            font-size: 0.8rem;
            color: var(--text-secondary);
            margin-bottom: 6px;
        }

        /* Stats */
        .stat-card {
            border-radius: 16px;
            padding: 24px;
            border: none;
            position: relative;
            overflow: hidden;
        }
        .stat-card .stat-icon {
            width: 48px; height: 48px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem; margin-bottom: 16px;
        }
        .stat-card .stat-value { font-size: 2rem; font-weight: 700; line-height: 1; margin-bottom: 4px; }
        .stat-card .stat-label { font-size: 0.8rem; font-weight: 500; opacity: 0.75; }

        /* Logout */
        .btn-logout {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.1);
            color: rgba(255,255,255,0.6);
            border-radius: 8px;
            padding: 6px 10px;
            font-size: 0.8rem;
            transition: all 0.2s;
            cursor: pointer;
        }
        .btn-logout:hover {
            background: rgba(239,68,68,0.2);
            border-color: rgba(239,68,68,0.3);
            color: #fca5a5;
        }

        /* Dark mode toggle */
        .theme-toggle {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            border: 1.5px solid var(--border-input);
            background: var(--bg-card);
            color: var(--text-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 1.1rem;
            transition: all 0.3s;
        }
        .theme-toggle:hover {
            background: #6366f1;
            border-color: #6366f1;
            color: #fff;
        }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>
@auth
<div class="sidebar">
    <div class="sidebar-brand">
        <h4><i class="bi bi-shield-check me-2"></i>Ada<span>Rec</span></h4>
        <small style="color:rgba(255,255,255,0.3);font-size:0.72rem;">Plateforme de réclamations</small>
    </div>

    <div class="sidebar-section">Navigation</div>
    <nav>
        <a href="{{ route('reclamations.index') }}"
           class="nav-link {{ request()->routeIs('reclamations.index') ? 'active' : '' }}">
            <i class="bi bi-collection"></i> Mes réclamations
        </a>
    </nav>

    @if(auth()->user()->isAgent() || auth()->user()->isAdmin())
    <div class="sidebar-section">Agent</div>
    <nav>
        <a href="{{ route('agent.dashboard') }}"
           class="nav-link {{ request()->routeIs('agent.*') ? 'active' : '' }}">
            <i class="bi bi-clipboard-check"></i> Dashboard Agent
        </a>
    </nav>
    @endif

    @if(auth()->user()->isAdmin())
    <div class="sidebar-section">Administration</div>
    <nav>
        <a href="{{ route('admin.dashboard') }}"
           class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard Admin
        </a>
        <a href="{{ route('admin.categories.index') }}"
           class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
            <i class="bi bi-tags"></i> Catégories
        </a>
        <a href="{{ route('admin.users') }}"
           class="nav-link {{ request()->routeIs('admin.users') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Utilisateurs
        </a>
    </nav>
    @endif

    <div class="sidebar-user">
        <div class="user-info">
            <div class="user-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
            </div>
            <div style="flex:1;min-width:0">
                <a href="{{ route('profil') }}" style="text-decoration:none">
                    <p class="user-name">{{ auth()->user()->name }}</p>
                </a>
                <span class="user-role">{{ ucfirst(auth()->user()->role) }}</span>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn-logout" title="Déconnexion">
                    <i class="bi bi-box-arrow-right"></i>
                </button>
            </form>
        </div>
    </div>
</div>

<div class="main-content">
    <div class="topbar">
        <h1 class="topbar-title">@yield('page-title', 'Tableau de bord')</h1>
        <div class="d-flex align-items-center gap-3">
            <button class="theme-toggle" onclick="toggleTheme()" title="Mode sombre/clair">
                <i class="bi bi-moon-stars-fill" id="theme-icon"></i>
            </button>
            <span class="badge badge-{{ auth()->user()->role }}">
                {{ ucfirst(auth()->user()->role) }}
            </span>
        </div>
    </div>

    <div class="page-content">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show mb-4">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

@else
<div class="main-content" style="margin-left:0">
    @yield('content')
</div>
@endauth

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Charger le thème sauvegardé
    const savedTheme = localStorage.getItem('theme') || 'light';
    document.documentElement.setAttribute('data-theme', savedTheme);
    updateIcon(savedTheme);

    function toggleTheme() {
        const current = document.documentElement.getAttribute('data-theme');
        const next = current === 'light' ? 'dark' : 'light';
        document.documentElement.setAttribute('data-theme', next);
        localStorage.setItem('theme', next);
        updateIcon(next);
    }

    function updateIcon(theme) {
        const icon = document.getElementById('theme-icon');
        if (icon) {
            icon.className = theme === 'dark'
                ? 'bi bi-sun-fill'
                : 'bi bi-moon-stars-fill';
        }
    }
</script>
</body>
</html>