<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ config('inventory.store_name', 'Retail Store') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --brand-primary: #4A2C1D;
            --brand-primary-dark: #321C11;
            --brand-primary-light: #6E422C;
            --brand-accent: #8C583A;
            --brand-navy: #321C11;
            --brand-navy-light: #4A2C1D;
            --brand-blue: #4A2C1D;
            --brand-bg: #FAF7F4;
            --brand-surface: #FFFFFF;
            --brand-border: #E6DDD5;
            --brand-text: #2A1B12;
            --brand-muted: #78675D;
            --brand-success: #16A34A;
            --brand-warning: #D97706;
            --brand-danger: #DC2626;
            --sidebar-width: 264px;
            --radius-sm: 6px;
            --radius-md: 8px;
            --radius-lg: 10px;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-weight: 400 !important;
            background-color: var(--brand-bg);
            color: var(--brand-text);
            font-size: 0.925rem;
            line-height: 1.55;
            -webkit-font-smoothing: antialiased;
        }

        /* Enforce 400 weight uniformly across all typography and UI elements */
        body *:not(.bi) {
            font-weight: 400 !important;
        }

        .text-primary {
            color: var(--brand-primary) !important;
        }

        .bg-primary {
            background: linear-gradient(135deg, #6E422C 0%, #4A2C1D 100%) !important;
        }

        .border-primary {
            border-color: var(--brand-primary) !important;
        }

        a {
            color: var(--brand-primary);
            transition: color 0.15s ease;
        }

        a:hover {
            color: var(--brand-primary-dark);
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: var(--sidebar-width);
            background: linear-gradient(180deg, #2D180E 0%, #4A2C1D 100%);
            color: #EADFD7;
            z-index: 1030;
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 20px rgba(42, 27, 18, 0.08);
            transition: transform 0.22s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .sidebar-brand {
            padding: 1.25rem 1.35rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            gap: 0.8rem;
            color: #FFFFFF;
            text-decoration: none;
        }

        .sidebar-brand:hover {
            color: #FFFFFF;
        }

        .sidebar-brand-icon {
            width: 38px;
            height: 38px;
            border-radius: var(--radius-lg);
            background: linear-gradient(135deg, #8C583A 0%, #6E422C 100%);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            color: #FFFFFF;
            flex-shrink: 0;
        }

        .sidebar-nav {
            padding: 1rem 0.85rem;
            flex: 1;
            overflow-y: auto;
        }

        .sidebar-label {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #C4B1A5;
            padding: 0.55rem 0.75rem 0.3rem;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.65rem 0.9rem;
            border-radius: var(--radius-md);
            color: #E7DBD2;
            text-decoration: none;
            margin-bottom: 0.22rem;
            transition: background 0.18s ease, color 0.18s ease, transform 0.15s ease;
        }

        .sidebar-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #FFFFFF;
        }

        .sidebar-link.active {
            background: linear-gradient(135deg, #8C583A 0%, #6E422C 100%);
            color: #FFFFFF;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.18);
        }

        .sidebar-link i {
            font-size: 1.05rem;
            width: 20px;
            text-align: center;
        }

        .sidebar-footer {
            padding: 1rem 1.05rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 0.82rem;
            color: #EADFD7;
            background: rgba(0, 0, 0, 0.12);
        }

        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .biller-pos-mode .main-wrapper {
            margin-left: 0;
        }

        .topbar {
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--brand-border);
            padding: 0.9rem 1.5rem;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .content-area {
            padding: 1.5rem;
            flex: 1;
        }

        .card {
            background-color: var(--brand-surface);
            border: 1px solid var(--brand-border);
            border-radius: var(--radius-lg);
            box-shadow: 0 2px 8px rgba(42, 27, 18, 0.04);
        }

        .card-header {
            background-color: var(--brand-surface);
            border-bottom: 1px solid var(--brand-border);
            padding: 1rem 1.25rem;
            border-top-left-radius: var(--radius-lg) !important;
            border-top-right-radius: var(--radius-lg) !important;
        }

        .card-footer {
            border-top: 1px solid var(--brand-border);
            border-bottom-left-radius: var(--radius-lg) !important;
            border-bottom-right-radius: var(--radius-lg) !important;
        }

        .stat-card-icon {
            width: 44px;
            height: 44px;
            border-radius: var(--radius-lg);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .table > thead > tr > th {
            font-size: 0.74rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--brand-muted);
            background-color: #FAF6F2;
            border-bottom: 1px solid var(--brand-border);
            padding: 0.8rem 1rem;
            white-space: nowrap;
        }

        .table > tbody > tr > td {
            padding: 0.8rem 1rem;
            vertical-align: middle;
            border-color: #F2EBE5;
            color: var(--brand-text);
        }

        .table-hover > tbody > tr:hover > * {
            background-color: #FCF9F6;
        }

        /* Unified Button UI with Gradients & 6-10px Radius */
        .btn {
            border-radius: var(--radius-md);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
            line-height: 1.35;
            transition: all 0.18s cubic-bezier(0.4, 0, 0.2, 1);
            white-space: nowrap;
        }

        .btn-sm {
            border-radius: var(--radius-sm);
            padding: 0.36rem 0.72rem;
            font-size: 0.8rem;
            gap: 0.32rem;
        }

        .btn-lg {
            border-radius: var(--radius-lg);
            padding: 0.65rem 1.25rem;
            font-size: 0.95rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, #6E422C 0%, #4A2C1D 60%, #381F13 100%);
            border: 1px solid #381F13;
            color: #FFFFFF;
            box-shadow: 0 2px 6px rgba(74, 44, 29, 0.26);
        }

        .btn-primary:hover, .btn-primary:focus-visible {
            background: linear-gradient(135deg, #7D4C33 0%, #583422 60%, #422517 100%);
            border-color: #321C11;
            color: #FFFFFF;
            box-shadow: 0 4px 12px rgba(74, 44, 29, 0.34);
            transform: translateY(-1px);
        }

        .btn-primary:active, .btn-primary.active {
            background: linear-gradient(135deg, #4A2C1D 0%, #321C11 100%) !important;
            border-color: #2A160D !important;
            color: #FFFFFF !important;
            transform: translateY(0);
        }

        .btn-navy {
            background: linear-gradient(135deg, #4A2C1D 0%, #2D180E 100%);
            border: 1px solid #2D180E;
            color: #FFFFFF;
            box-shadow: 0 2px 6px rgba(45, 24, 14, 0.24);
        }

        .btn-navy:hover, .btn-navy:focus-visible {
            background: linear-gradient(135deg, #5C3725 0%, #3B2013 100%);
            border-color: #24130B;
            color: #FFFFFF;
            box-shadow: 0 4px 10px rgba(45, 24, 14, 0.32);
            transform: translateY(-1px);
        }

        .btn-success {
            background: linear-gradient(135deg, #22C55E 0%, #16A34A 60%, #15803D 100%);
            border: 1px solid #15803D;
            color: #FFFFFF;
            box-shadow: 0 2px 6px rgba(22, 163, 74, 0.24);
        }

        .btn-success:hover, .btn-success:focus-visible {
            background: linear-gradient(135deg, #16A34A 0%, #15803D 100%);
            border-color: #166534;
            color: #FFFFFF;
            transform: translateY(-1px);
        }

        .btn-danger {
            background: linear-gradient(135deg, #EF4444 0%, #DC2626 60%, #B91C1C 100%);
            border: 1px solid #B91C1C;
            color: #FFFFFF;
            box-shadow: 0 2px 6px rgba(220, 38, 38, 0.24);
        }

        .btn-danger:hover, .btn-danger:focus-visible {
            background: linear-gradient(135deg, #DC2626 0%, #B91C1C 100%);
            border-color: #991B1B;
            color: #FFFFFF;
            transform: translateY(-1px);
        }

        .btn-warning {
            background: linear-gradient(135deg, #F59E0B 0%, #D97706 100%);
            border: 1px solid #B45309;
            color: #FFFFFF;
        }

        .btn-secondary {
            background: linear-gradient(135deg, #78675D 0%, #5B4C44 100%);
            border: 1px solid #5B4C44;
            color: #FFFFFF;
        }

        .btn-secondary:hover, .btn-secondary:focus-visible {
            background: linear-gradient(135deg, #685950 0%, #4A3D36 100%);
            border-color: #4A3D36;
            color: #FFFFFF;
            transform: translateY(-1px);
        }

        .btn-outline-primary {
            background: linear-gradient(180deg, #FFFFFF 0%, #FAF5F0 100%);
            border: 1px solid #8C583A;
            color: #4A2C1D;
        }

        .btn-outline-primary:hover, .btn-outline-primary:focus-visible {
            background: linear-gradient(135deg, #6E422C 0%, #4A2C1D 100%);
            border-color: #4A2C1D;
            color: #FFFFFF;
            box-shadow: 0 3px 8px rgba(74, 44, 29, 0.22);
            transform: translateY(-1px);
        }

        .btn-outline-secondary {
            background: linear-gradient(180deg, #FFFFFF 0%, #FAF7F4 100%);
            border: 1px solid #D5C8BE;
            color: #4A2C1D;
        }

        .btn-outline-secondary:hover, .btn-outline-secondary:focus-visible {
            background: linear-gradient(180deg, #F4ECE6 0%, #EAE0D7 100%);
            border-color: #B8A496;
            color: #321C11;
            transform: translateY(-1px);
        }

        .btn-outline-danger {
            background: linear-gradient(180deg, #FFFFFF 0%, #FEF2F2 100%);
            border: 1px solid #FECACA;
            color: #DC2626;
        }

        .btn-outline-danger:hover, .btn-outline-danger:focus-visible {
            background: linear-gradient(135deg, #DC2626 0%, #B91C1C 100%);
            border-color: #B91C1C;
            color: #FFFFFF;
            transform: translateY(-1px);
        }

        .btn-outline-light {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.1) 0%, rgba(255, 255, 255, 0.03) 100%);
            border: 1px solid rgba(255, 255, 255, 0.28);
            color: #F5EBE4;
        }

        .btn-outline-light:hover, .btn-outline-light:focus-visible {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.2) 0%, rgba(255, 255, 255, 0.1) 100%);
            border-color: rgba(255, 255, 255, 0.5);
            color: #FFFFFF;
        }

        .btn-link {
            box-shadow: none !important;
        }

        .btn:disabled, .btn.disabled {
            opacity: 0.55;
            transform: none !important;
            box-shadow: none !important;
        }

        /* Form Controls & Inputs (6-8px radius) */
        .form-control, .form-select, .input-group-text {
            border-radius: var(--radius-md);
            border-color: #D8CCC2;
            color: var(--brand-text);
            font-size: 0.9rem;
            padding: 0.5rem 0.85rem;
        }

        .form-control-sm, .form-select-sm, .input-group-sm > .form-control, .input-group-sm > .form-select, .input-group-sm > .input-group-text {
            border-radius: var(--radius-sm);
            padding: 0.38rem 0.72rem;
            font-size: 0.82rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--brand-primary-light);
            box-shadow: 0 0 0 3px rgba(74, 44, 29, 0.14);
        }

        .form-check-input {
            border-radius: 5px;
            border-color: #C7B9AE;
        }

        .form-check-input:checked {
            background-color: var(--brand-primary);
            border-color: var(--brand-primary);
        }

        .input-group > .btn {
            border-radius: var(--radius-md);
        }

        .input-group-sm > .btn {
            border-radius: var(--radius-sm);
        }

        .input-group > :not(:first-child):not(.dropdown-menu):not(.valid-tooltip):not(.valid-feedback):not(.invalid-tooltip):not(.invalid-feedback) {
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
        }

        .input-group > :not(:last-child):not(.dropdown-toggle):not(.dropdown-menu):not(.form-floating) {
            border-top-right-radius: 0;
            border-bottom-right-radius: 0;
        }

        /* Badges, Alerts & Pagination (5-10px radius) */
        .badge {
            border-radius: var(--radius-sm) !important;
            padding: 0.36em 0.65em;
            letter-spacing: 0.01em;
        }

        .alert {
            border-radius: var(--radius-md);
        }

        .modal-content {
            border-radius: var(--radius-lg);
            border-color: var(--brand-border);
        }

        .dropdown-menu {
            border-radius: var(--radius-md);
            border-color: var(--brand-border);
            box-shadow: 0 8px 24px rgba(42, 27, 18, 0.1);
        }

        .pagination {
            gap: 0.25rem;
            margin-bottom: 0;
        }

        .page-link {
            border-radius: var(--radius-sm) !important;
            color: var(--brand-primary);
            border-color: var(--brand-border);
            padding: 0.4rem 0.75rem;
        }

        .page-link:hover {
            background-color: #F3E9E2;
            color: var(--brand-primary-dark);
            border-color: #D5C8BE;
        }

        .page-item.active .page-link {
            background: linear-gradient(135deg, #6E422C 0%, #4A2C1D 100%);
            border-color: #4A2C1D;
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
            background-color: #F3E9E2;
            color: var(--brand-primary);
        }

        .badge-soft-secondary {
            background-color: #F2ECE7;
            color: #5E4E45;
        }

        .product-thumb {
            width: 44px;
            height: 44px;
            object-fit: cover;
            border-radius: var(--radius-md);
            border: 1px solid var(--brand-border);
            background-color: #FAF6F2;
        }

        /* Keep action buttons in tables aligned cleanly without wrapping */
        .table td.text-end {
            white-space: nowrap;
        }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background-color: rgba(42, 27, 18, 0.48);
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
            .topbar {
                padding: 0.75rem 1rem;
            }
        }

        @media (max-width: 575.98px) {
            .topbar .d-flex.align-items-center.gap-2 {
                width: 100%;
                justify-content: flex-start;
                flex-wrap: wrap;
            }
            .card-header {
                padding: 0.85rem 1rem;
            }
            .card-body {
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
@php($currentUser = auth()->user())
@php($isBillerOnly = $currentUser->isBiller())
<body class="{{ $isBillerOnly ? 'biller-pos-mode' : '' }}">
    @if (! $isBillerOnly)
        <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

        <aside class="sidebar" id="sidebar">
            <a href="{{ route('dashboard') }}" class="sidebar-brand">
                <span class="sidebar-brand-icon">
                    <i class="bi bi-shop"></i>
                </span>
                <div class="lh-sm">
                    <div class="fw-semibold fs-6">{{ config('inventory.store_name', 'Retail Store') }}</div>
                    <small style="font-size: 0.72rem; color: #C4B1A5;">Order &amp; Inventory</small>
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
                    <span>All Orders</span>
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
                    <span class="d-inline-flex align-items-center justify-content-center bg-primary text-white" style="width: 34px; height: 34px; border-radius: 8px; flex-shrink: 0;">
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
    @endif

    <div class="main-wrapper">
        <header class="topbar">
            <div class="d-flex align-items-center gap-3">
                @if (! $isBillerOnly)
                    <button type="button" class="btn btn-sm btn-outline-secondary d-lg-none" id="sidebarToggle" aria-label="Toggle navigation">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                @else
                    <span class="sidebar-brand-icon" style="width: 36px; height: 36px; font-size: 1.05rem;">
                        <i class="bi bi-shop"></i>
                    </span>
                @endif
                <div>
                    <h1 class="h5 mb-0" style="color: var(--brand-navy);">
                        @if ($isBillerOnly)
                            {{ config('inventory.store_name', 'Retail Store') }} — @yield('page_title', 'POS / Billing')
                        @else
                            @yield('page_title', 'Dashboard')
                        @endif
                    </h1>
                    @hasSection('page_subtitle')
                        <small class="text-muted">@yield('page_subtitle')</small>
                    @endif
                </div>
            </div>
            <div class="d-flex align-items-center gap-2 no-print">
                @yield('topbar_actions')
                @if ($isBillerOnly)
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                @endif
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
