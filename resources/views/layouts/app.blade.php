<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ config('inventory.store_name', 'Retail Store') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --brand-navy: #172B4D;
            --brand-navy-light: #1F3A66;
            --brand-blue: #2563EB;
            --brand-bg: #F6F8FB;
            --brand-border: #E2E8F0;
            --brand-success: #16A34A;
            --brand-warning: #D97706;
            --brand-danger: #DC2626;
            --sidebar-width: 260px;
        }

        body {
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: var(--brand-bg);
            color: #1E293B;
            font-size: 0.925rem;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: var(--sidebar-width);
            background-color: var(--brand-navy);
            color: #E2E8F0;
            z-index: 1030;
            display: flex;
            flex-direction: column;
            transition: transform 0.2s ease-in-out;
        }

        .sidebar-brand {
            padding: 1.2rem 1.35rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: #FFFFFF;
            text-decoration: none;
        }

        .sidebar-brand-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background-color: var(--brand-blue);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            color: #FFFFFF;
            flex-shrink: 0;
        }

        .sidebar-nav {
            padding: 0.9rem 0.75rem;
            flex: 1;
            overflow-y: auto;
        }

        .sidebar-label {
            font-size: 0.68rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #94A3B8;
            padding: 0.5rem 0.75rem 0.3rem;
            font-weight: 600;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.62rem 0.9rem;
            border-radius: 8px;
            color: #CBD5E1;
            text-decoration: none;
            font-weight: 500;
            margin-bottom: 0.18rem;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .sidebar-link:hover {
            background-color: var(--brand-navy-light);
            color: #FFFFFF;
        }

        .sidebar-link.active {
            background-color: var(--brand-blue);
            color: #FFFFFF;
        }

        .sidebar-link i {
            font-size: 1.05rem;
            width: 20px;
            text-align: center;
        }

        .sidebar-footer {
            padding: 0.9rem 1rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 0.8rem;
            color: #E2E8F0;
        }

        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            background-color: #FFFFFF;
            border-bottom: 1px solid var(--brand-border);
            padding: 0.85rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .content-area {
            padding: 1.5rem;
            flex: 1;
        }

        .card {
            border: 1px solid var(--brand-border);
            border-radius: 12px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .card-header {
            background-color: #FFFFFF;
            border-bottom: 1px solid var(--brand-border);
            padding: 1rem 1.25rem;
            border-top-left-radius: 12px !important;
            border-top-right-radius: 12px !important;
        }

        .stat-card-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .table > thead > tr > th {
            font-size: 0.74rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748B;
            font-weight: 600;
            background-color: #F8FAFC;
            border-bottom: 1px solid var(--brand-border);
            padding: 0.75rem 1rem;
        }

        .table > tbody > tr > td {
            padding: 0.75rem 1rem;
            vertical-align: middle;
            border-color: #F1F5F9;
        }

        .btn-primary {
            background-color: var(--brand-blue);
            border-color: var(--brand-blue);
        }

        .btn-primary:hover {
            background-color: #1D4ED8;
            border-color: #1D4ED8;
        }

        .btn-navy {
            background-color: var(--brand-navy);
            border-color: var(--brand-navy);
            color: #FFFFFF;
        }

        .btn-navy:hover {
            background-color: var(--brand-navy-light);
            border-color: var(--brand-navy-light);
            color: #FFFFFF;
        }

        .badge-soft-success {
            background-color: #DCFCE7;
            color: var(--brand-success);
        }

        .badge-soft-warning {
            background-color: #FEF3C7;
            color: var(--brand-warning);
        }

        .badge-soft-danger {
            background-color: #FEE2E2;
            color: var(--brand-danger);
        }

        .badge-soft-primary {
            background-color: #DBEAFE;
            color: var(--brand-blue);
        }

        .badge-soft-secondary {
            background-color: #F1F5F9;
            color: #475569;
        }

        .product-thumb {
            width: 44px;
            height: 44px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid var(--brand-border);
            background-color: #F8FAFC;
        }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background-color: rgba(15, 23, 42, 0.45);
            z-index: 1025;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .sidebar-backdrop.show {
                display: block;
            }
            .main-wrapper {
                margin-left: 0;
            }
            .content-area {
                padding: 1rem;
            }
        }

        @media print {
            .sidebar, .topbar, .no-print, .sidebar-backdrop {
                display: none !important;
            }
            .main-wrapper {
                margin-left: 0 !important;
            }
            .content-area {
                padding: 0 !important;
            }
            body {
                background-color: #FFFFFF !important;
            }
            .card {
                border: none !important;
                box-shadow: none !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    @php($currentUser = auth()->user())
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <aside class="sidebar" id="sidebar">
        <a href="{{ $currentUser->isBiller() ? route('orders.create') : route('dashboard') }}" class="sidebar-brand">
            <span class="sidebar-brand-icon">
                <i class="bi bi-shop"></i>
            </span>
            <div class="lh-sm">
                <div class="fw-semibold fs-6">{{ config('inventory.store_name', 'Retail Store') }}</div>
                <small class="text-secondary" style="font-size: 0.7rem;">Order &amp; Inventory</small>
            </div>
        </a>

        <nav class="sidebar-nav">
            <div class="sidebar-label">Overview</div>
            <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i>
                <span>Dashboard</span>
            </a>

            @if ($currentUser->hasRole('superadmin', 'manager'))
                <a href="{{ route('sales.index') }}" class="sidebar-link {{ request()->routeIs('sales.*') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart-line"></i>
                    <span>Sales Overview</span>
                </a>
            @endif

            <div class="sidebar-label mt-2">Billing &amp; Sales</div>
            <a href="{{ route('orders.create') }}" class="sidebar-link {{ request()->routeIs('orders.create') ? 'active' : '' }}">
                <i class="bi bi-receipt-cutoff"></i>
                <span>POS / Billing</span>
            </a>
            <a href="{{ route('orders.index') }}" class="sidebar-link {{ request()->routeIs('orders.index', 'orders.show', 'orders.invoice') ? 'active' : '' }}">
                <i class="bi bi-bag-check"></i>
                <span>{{ $currentUser->isBiller() ? 'My Orders' : 'All Orders' }}</span>
            </a>

            <div class="sidebar-label mt-2">Catalog &amp; People</div>
            <a href="{{ route('products.index') }}" class="sidebar-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam"></i>
                <span>Products</span>
            </a>
            @if ($currentUser->hasRole('superadmin', 'manager'))
                <a href="{{ route('inventory.index') }}" class="sidebar-link {{ request()->routeIs('inventory.*') ? 'active' : '' }}">
                    <i class="bi bi-clipboard-data"></i>
                    <span>Inventory</span>
                </a>
            @endif
            <a href="{{ route('customers.index') }}" class="sidebar-link {{ request()->routeIs('customers.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i>
                <span>Customers</span>
            </a>

            @if ($currentUser->isSuperAdmin())
                <div class="sidebar-label mt-2">Administration</div>
                <a href="{{ route('users.index') }}" class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <i class="bi bi-shield-lock"></i>
                    <span>Users &amp; Roles</span>
                </a>
            @endif
        </nav>

        <div class="sidebar-footer">
            <div class="d-flex align-items-center gap-2 mb-2">
                <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary text-white fw-semibold" style="width: 34px; height: 34px; flex-shrink: 0;">
                    {{ strtoupper(substr($currentUser->name, 0, 1)) }}
                </span>
                <div class="lh-sm overflow-hidden">
                    <div class="fw-semibold text-truncate">{{ $currentUser->name }}</div>
                    <span class="badge {{ $currentUser->roleBadgeClass() }}" style="font-size: 0.65rem;">{{ $currentUser->roleLabel() }}</span>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-light w-100 mt-1">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    <div class="main-wrapper">
        <header class="topbar">
            <div class="d-flex align-items-center gap-3">
                <button type="button" class="btn btn-sm btn-outline-secondary d-lg-none" id="sidebarToggle" aria-label="Toggle navigation">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div>
                    <h1 class="h5 mb-0 fw-semibold" style="color: var(--brand-navy);">@yield('page_title', 'Dashboard')</h1>
                    @hasSection('page_subtitle')
                        <small class="text-muted">@yield('page_subtitle')</small>
                    @endif
                </div>
            </div>
            <div class="d-flex align-items-center gap-2 no-print">
                @yield('topbar_actions')
            </div>
        </header>

        <main class="content-area">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 no-print" role="alert">
                    <i class="bi bi-check-circle-fill"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 no-print" role="alert">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show no-print" role="alert">
                    <div class="d-flex align-items-center gap-2 fw-semibold mb-1">
                        <i class="bi bi-exclamation-octagon-fill"></i>
                        <span>Please review the following errors:</span>
                    </div>
                    <ul class="mb-0 ps-4">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('sidebarBackdrop');
        const toggleBtn = document.getElementById('sidebarToggle');

        if (toggleBtn && sidebar && backdrop) {
            toggleBtn.addEventListener('click', () => {
                sidebar.classList.toggle('show');
                backdrop.classList.toggle('show');
            });
            backdrop.addEventListener('click', () => {
                sidebar.classList.remove('show');
                backdrop.classList.remove('show');
            });
        }
    </script>
    @stack('scripts')
</body>
</html>
