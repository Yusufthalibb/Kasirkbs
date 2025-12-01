<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $title ?? 'KBS Mart App' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #D32F2F;
            --primary-light: #e9efff;
            --sidebar-bg: #ffffff;
            --sidebar-border: #e5e7eb;
            --text-dark: #1f2937;
            --text-muted: #6b7280;
            --content-bg: #f8f9fc;
        }

        body {
            background: var(--content-bg);
            font-family: "Inter", sans-serif;
            color: var(--text-dark);
            overflow-x: hidden;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            height: 100vh;
            background: var(--sidebar-bg);
            position: fixed;
            top: 0;
            left: 0;
            border-right: 1px solid var(--sidebar-border);
            padding: 0;
            overflow-y: auto;
        }

        .sidebar-header {
            padding: 24px 20px;
            border-bottom: 1px solid var(--sidebar-border);
        }

        .sidebar-header h4 {
            font-weight: 700;
            margin: 0;
            font-size: 1.35rem;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .app-icon {
            width: 40px;
            height: 40px;
            background: var(--primary);
            color: white;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            box-shadow: 0 4px 10px rgba(78,115,223,0.3);
        }

        .menu {
            padding: 20px 12px;
        }

        .menu-label {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--text-muted);
            padding-left: 8px;
            text-transform: uppercase;
            margin-top: 20px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 14px;
            color: var(--text-muted);
            border-radius: 8px;
            text-decoration: none;
            transition: 0.25s;
            margin-bottom: 6px;
        }

        .menu a:hover {
            background: var(--primary-light);
            color: var(--primary);
        }

        .menu a.active {
            background: var(--primary);
            color: white;
            font-weight: 600;
            box-shadow: 0 4px 10px rgba(78,115,223,0.3);
        }

        /* Content */
        .content {
            margin-left: 260px;
            min-height: 100vh;
        }

        /* Navbar */
        .navbar-top {
            background: white;
            padding: 20px 32px;
            border-bottom: 1px solid var(--sidebar-border);
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .navbar-top h4 {
            margin: 0;
            font-weight: 700;
            color: var(--text-dark);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 16px;
            border-radius: 50px;
            border: 1px solid var(--sidebar-border);
            background: #ffffff;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        /* Main Content */
        .main-content-wrapper {
            padding: 32px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar { width: 70px; }
            .menu a span, .menu-label, .sidebar-header h4 span { display: none; }
            .app-icon { margin: 0 auto; }
            .content { margin-left: 70px; }
        }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div class="sidebar-header">
            <h4>
                <div class="app-icon"><i class="bi bi-shop"></i></div>
                <span>KBS Mart App</span>
            </h4>
        </div>

        <div class="menu">
            <span class="menu-label">Main Menu</span>
            <a href="/home" class="{{ request()->is('home') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i><span>Dashboard</span>
            </a>
            <a href="/transaksi" class="{{ request()->is('transaksi') ? 'active' : '' }}">
                <i class="bi bi-cart-check"></i><span>Transaksi</span>
            </a>
            <a href="/produk" class="{{ request()->is('produk') ? 'active' : '' }}">
                <i class="bi bi-box-seam"></i><span>Produk</span>
            </a>

            <span class="menu-label">Reports</span>
            <a href="/laporan" class="{{ request()->is('laporan') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-bar-graph"></i><span>Laporan</span>
            </a>

            <span class="menu-label">Settings</span>
            <a href="/user" class="{{ request()->is('user') ? 'active' : '' }}">
                <i class="bi bi-people"></i><span>User Management</span>
            </a>
        </div>
    </aside>

    <div class="content">
        <div class="navbar-top d-flex justify-content-between align-items-center">
            <h4><i class="bi bi-grid-1x2 text-danger"></i> {{ $title ?? 'Dashboard' }}</h4>

            <div class="d-flex align-items-center gap-3">
                <div class="user-info">
                    <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}</div>
                    <div>
                        <strong>{{ auth()->user()->name ?? 'User' }}</strong><br>
                        <small class="text-muted">Administrator</small>
                    </div>
                </div>

                <form action="/logout" method="POST">@csrf
                    <button class="btn btn-secondary d-flex align-items-center gap-2">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </div>
        </div>

        <div class="main-content-wrapper">
            {{ $slot ?? '' }}
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
