<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- CDN untuk Bootstrap, Icon, dan Font -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        
        <style>
            :root {
                --telkomsel-red: #e10000;
                --telkomsel-dark-red: #b30000;
                --telkomsel-light-red: #ff3333;
                --telkomsel-gold: #d4af37;
                --telkomsel-dark: #1a1a1a;
                --telkomsel-gray: #f5f5f5;
                --sidebar-width: 260px;
                --header-height: 75px;
                --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }
            
            body {
                font-family: 'Poppins', sans-serif;
                background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
                color: #2d3748;
                overflow-x: hidden;
            }
            
            /* Sidebar Styles - Fixed */
            .sidebar {
                min-height: 100vh;
                width: var(--sidebar-width);
                background: linear-gradient(180deg, var(--telkomsel-red) 0%, var(--telkomsel-dark-red) 100%);
                position: fixed;
                left: 0;
                top: 0;
                z-index: 1000;
                box-shadow: 4px 0 20px rgba(225, 0, 0, 0.15);
                transition: var(--transition);
                overflow-y: auto;
            }
            
            .sidebar::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                height: 120px;
                background: linear-gradient(180deg, rgba(255,255,255,0.1) 0%, transparent 100%);
                pointer-events: none;
            }
            
            .sidebar .navbar-brand {
                color: white;
                font-weight: 700;
                font-size: 1.3rem;
                padding: 20px 15px;
                display: block;
                text-align: center;
                margin: 0;
                border-bottom: 1px solid rgba(255, 255, 255, 0.2);
                position: relative;
                z-index: 1;
                line-height: 1.3;
                word-wrap: break-word;
                overflow-wrap: break-word;
            }
            
            .sidebar .nav-link {
                color: rgba(255, 255, 255, 0.85);
                padding: 12px 15px;
                margin: 5px 10px;
                border-radius: 10px;
                transition: var(--transition);
                font-weight: 500;
                font-size: 0.9rem;
                position: relative;
                overflow: hidden;
                white-space: nowrap;
            }
            
            .sidebar .nav-link::before {
                content: '';
                position: absolute;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
                transition: var(--transition);
            }
            
            .sidebar .nav-link:hover::before,
            .sidebar .nav-link.active::before {
                left: 100%;
            }
            
            .sidebar .nav-link:hover, 
            .sidebar .nav-link.active {
                color: white;
                background: rgba(255, 255, 255, 0.15);
                transform: translateX(5px);
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            }
            
            .sidebar .nav-link i {
                font-size: 1.1rem;
                margin-right: 10px;
                vertical-align: middle;
                width: 20px;
                text-align: center;
                transition: var(--transition);
            }
            
            .sidebar .nav-link.active i {
                color: var(--telkomsel-gold);
            }
            
            /* Main Content Area */
            .main-content {
                margin-left: var(--sidebar-width);
                width: calc(100% - var(--sidebar-width));
                min-height: 100vh;
                transition: var(--transition);
            }
            
            /* Header Styles */
            .top-header {
                height: var(--header-height);
                background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
                padding: 0 25px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                position: relative;
            }
            
            .top-header::after {
                content: '';
                position: absolute;
                bottom: 0;
                left: 0;
                right: 0;
                height: 2px;
                background: linear-gradient(90deg, var(--telkomsel-red), var(--telkomsel-gold), var(--telkomsel-red));
            }
            
            .search-container {
                position: relative;
                width: 300px;
            }
            
            .search-container input {
                border-radius: 25px;
                padding: 10px 20px 10px 45px;
                background-color: #f1f3f5;
                border: 1px solid #e9ecef;
                font-size: 0.9rem;
                transition: var(--transition);
            }
            
            .search-container input:focus {
                background-color: white;
                box-shadow: 0 0 0 3px rgba(225, 0, 0, 0.1);
                border-color: var(--telkomsel-red);
            }
            
            .search-container i {
                position: absolute;
                left: 20px;
                top: 50%;
                transform: translateY(-50%);
                color: #6c757d;
                z-index: 2;
            }
            
            .user-dropdown .dropdown-toggle {
                border: none;
                background: transparent;
                color: var(--telkomsel-dark);
                font-weight: 600;
                font-size: 0.9rem;
                padding: 8px 15px;
                border-radius: 25px;
                transition: var(--transition);
            }
            
            .user-dropdown .dropdown-toggle:hover {
                background-color: #f1f3f5;
            }
            
            .user-dropdown .dropdown-toggle:after {
                display: none;
            }
            
            .user-dropdown .dropdown-menu {
                border: none;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
                border-radius: 12px;
                padding: 8px;
                margin-top: 10px;
                border: 1px solid rgba(0, 0, 0, 0.05);
            }
            
            .user-dropdown .dropdown-item {
                padding: 8px 12px;
                transition: var(--transition);
                font-size: 0.85rem;
                border-radius: 8px;
                color: #495057;
            }
            
            .user-dropdown .dropdown-item:hover {
                background: linear-gradient(135deg, var(--telkomsel-red) 0%, var(--telkomsel-dark-red) 100%);
                color: white;
                transform: translateX(5px);
            }
            
            .avatar-sm {
                width: 35px;
                height: 35px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-weight: 600;
                background: linear-gradient(135deg, var(--telkomsel-red) 0%, var(--telkomsel-dark-red) 100%);
                box-shadow: 0 4px 10px rgba(225, 0, 0, 0.2);
            }
            
            /* Content Area */
            .content-wrapper {
                padding: 20px;
            }
            
            .page-title {
                font-weight: 700;
                color: var(--telkomsel-dark);
                margin-bottom: 20px;
                font-size: 1.6rem;
                position: relative;
                display: inline-block;
            }
            
            .page-title::after {
                content: '';
                position: absolute;
                bottom: -6px;
                left: 0;
                width: 40px;
                height: 3px;
                background: linear-gradient(90deg, var(--telkomsel-red), var(--telkomsel-gold));
                border-radius: 2px;
            }
            
            /* Card Styles */
            .card {
                border: none;
                border-radius: 12px;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
                transition: var(--transition);
                margin-bottom: 20px;
                overflow: hidden;
                background: white;
            }
            
            .card:hover {
                transform: translateY(-5px);
                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
            }
            
            /* Placeholder Card Styles */
            .placeholder-card {
                background: white;
                color: var(--telkomsel-dark);
                border-radius: 12px;
                padding: 20px;
                height: 140px;
                display: flex;
                flex-direction: column;
                justify-content: center;
                position: relative;
                overflow: hidden;
                border-left: 4px solid var(--telkomsel-red);
                transition: var(--transition);
            }
            
            .placeholder-card::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                height: 3px;
                background: linear-gradient(90deg, var(--telkomsel-red), var(--telkomsel-gold));
            }
            
            .placeholder-card h3 {
                font-weight: 600;
                font-size: 1rem;
                margin-bottom: 10px;
                position: relative;
                z-index: 1;
                color: #495057;
            }
            
            .placeholder-card .amount {
                font-weight: 700;
                font-size: 1.8rem;
                position: relative;
                z-index: 1;
                background: linear-gradient(135deg, var(--telkomsel-red) 0%, var(--telkomsel-dark-red) 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                margin-bottom: 5px;
            }
            
            .placeholder-card .subtext {
                font-size: 0.85rem;
                color: #6c757d;
                position: relative;
                z-index: 1;
            }
            
            .placeholder-card.blue {
                border-left-color: #4361ee;
            }
            
            .placeholder-card.blue .amount {
                background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
            }
            
            .placeholder-card.green {
                border-left-color: #4cc9f0;
            }
            
            .placeholder-card.green .amount {
                background: linear-gradient(135deg, #4cc9f0 0%, #3a0ca3 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
            }
            
            .placeholder-card.purple {
                border-left-color: #7209b7;
            }
            
            .placeholder-card.purple .amount {
                background: linear-gradient(135deg, #7209b7 0%, #3a0ca3 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
            }
            
            .placeholder-card.orange {
                border-left-color: #f72585;
            }
            
            .placeholder-card.orange .amount {
                background: linear-gradient(135deg, #f72585 0%, #b5179e 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
            }
            
            /* Button Styles */
            .btn-primary {
                background: linear-gradient(135deg, var(--telkomsel-red) 0%, var(--telkomsel-dark-red) 100%);
                border: none;
                border-radius: 8px;
                padding: 8px 16px;
                font-weight: 600;
                font-size: 0.9rem;
                box-shadow: 0 4px 12px rgba(225, 0, 0, 0.3);
                transition: var(--transition);
            }
            
            .btn-primary:hover {
                transform: translateY(-2px);
                box-shadow: 0 6px 15px rgba(225, 0, 0, 0.4);
            }
            
            /* Responsive Adjustments */
            @media (max-width: 992px) {
                .sidebar {
                    transform: translateX(-100%);
                }
                
                .sidebar.show {
                    transform: translateX(0);
                }
                
                .main-content {
                    margin-left: 0;
                    width: 100%;
                }
                
                .sidebar.show + .main-content {
                    margin-left: var(--sidebar-width);
                    width: calc(100% - var(--sidebar-width));
                }
                
                .search-container {
                    width: 220px;
                }
                
                .sidebar .navbar-brand {
                    font-size: 1.2rem;
                    padding: 15px 10px;
                }
            }
            
            @media (max-width: 768px) {
                .top-header {
                    padding: 0 15px;
                }
                
                .content-wrapper {
                    padding: 15px;
                }
                
                .search-container {
                    width: 180px;
                }
                
                .placeholder-card {
                    height: 120px;
                    padding: 15px;
                }
                
                .placeholder-card .amount {
                    font-size: 1.5rem;
                }
                
                .sidebar .navbar-brand {
                    font-size: 1.1rem;
                }
            }
            
            @media (max-width: 576px) {
                .search-container {
                    width: 150px;
                }
                
                .placeholder-grid {
                    grid-template-columns: 1fr;
                }
                
                .page-title {
                    font-size: 1.4rem;
                }
                
                .sidebar .navbar-brand {
                    font-size: 1rem;
                    padding: 12px 8px;
                }
                
                .sidebar {
                    width: 240px;
                }
                
                .sidebar.show + .main-content {
                    margin-left: 240px;
                    width: calc(100% - 240px);
                }
            }
            
            /* Grid Layout for Placeholder Cards */
            .placeholder-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 15px;
                margin-bottom: 25px;
            }
            
            /* Custom scrollbar for sidebar */
            .sidebar::-webkit-scrollbar {
                width: 5px;
            }
            
            .sidebar::-webkit-scrollbar-thumb {
                background: rgba(255, 255, 255, 0.3);
                border-radius: 10px;
            }
            
            /* Mobile menu button */
            #sidebarToggle {
                color: var(--telkomsel-red);
                font-size: 1.3rem;
                background: rgba(225, 0, 0, 0.1);
                border-radius: 8px;
                width: 38px;
                height: 38px;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: var(--transition);
            }
            
            #sidebarToggle:hover {
                background: rgba(225, 0, 0, 0.2);
                transform: scale(1.05);
            }
        </style>
    </head>
    
    <body>
        <div class="wrapper">
            <!-- Sidebar -->
            <div class="sidebar">
                <h1 class="navbar-brand">Inventory Telkomsel</h1>
                
                <ul class="nav nav-pills flex-column mt-3">
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('items.index') }}" class="nav-link {{ request()->routeIs('items.*') ? 'active' : '' }}">
                            <i class="bi bi-box"></i> Items
                        </a>
                    </li>
                    
                    <!-- PERBAIKAN: Categories untuk SEMUA user -->
                    <li class="nav-item">
                        <a href="{{ route('categories.index') }}" class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                            <i class="bi bi-tags"></i> Categories
                        </a>
                    </li>
                    
                    <!-- TAMBAHKAN INI: Menu Reset Password untuk Admin dan Super Admin -->
                    @if(auth()->check() && in_array(auth()->user()->role, ['admin', 'super_admin']))
                    <li class="nav-item">
                        <a href="{{ route('admin.user-management.index') }}" class="nav-link {{ request()->routeIs('admin.user-management.*') ? 'active' : '' }}">
                            <i class="bi bi-key"></i> Reset Password User
                        </a>
                    </li>
                    @endif
                    
                    <!-- Reports hanya untuk super_admin -->
                    @if(auth()->check() && auth()->user()->role === 'super_admin')
                    <li class="nav-item">
                        <a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                            <i class="bi bi-graph-up"></i> Reports
                        </a>
                    </li>
                    @endif
                </ul>
            </div>

            <!-- Main content -->
            <div class="main-content">
                <div class="top-header">
                    <button class="btn d-lg-none" id="sidebarToggle">
                        <i class="bi bi-list"></i>
                    </button>
                    
                    <div class="inventory-logo">
                        <i class="bi bi-box"></i>
                    </div>
                    
                    <div class="user-dropdown dropdown">
                        @auth
                            <button class="btn dropdown-toggle d-flex align-items-center" type="button" data-bs-toggle="dropdown">
                                <div class="me-2">
                                    <div class="avatar-sm rounded-circle d-flex align-items-center justify-content-center text-white">
                                        {{ substr(auth()->user()->name, 0, 1) }}
                                    </div>
                                </div>
                                {{ auth()->user()->name }}
                                <i class="bi bi-chevron-down ms-2"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <form method="POST" action="{{ route('logout') }}" id="logoutForm">
                                    @csrf
                                    <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logoutForm').submit();">
                                        <i class="bi bi-box-arrow-right me-2"></i>Logout
                                    </a>
                                </form>
                            </ul>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Login
                            </a>
                        @endauth
                    </div>
                </div>

                <div class="content-wrapper">
                    <h2 class="page-title">@yield('title', 'Dashboard')</h2>
                    
                    <!-- Placeholder Cards Grid -->
                    <div class="placeholder-grid">
                        <div class="placeholder-card">
                            <div class="amount">Inventory </div>
                            <div class="subtext"> Barang Telkomsel</div>
                        </div>
                        
                        <div class="placeholder-card blue">
                            <h3>Hak Akses</h3>
                            <div class="amount">Admin/SuperAdmin</div>
                            <div class="subtext">User aktif: {{ auth()->user()?->name ?? 'Guest' }}</div>
                        </div>
                        
                        <div class="placeholder-card purple">
                            <h3></h3>
                            <div class="amount">Pengelolaan Barang</div>
                            <div class="subtext">Dengan Sistem</div>
                        </div>
                    </div>
                    
                    @yield('content')
                </div>
            </div>
        </div>

        <!-- JavaScript CDN -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Toggle sidebar on mobile
                const sidebarToggle = document.getElementById('sidebarToggle');
                const sidebar = document.querySelector('.sidebar');
                
                if (sidebarToggle) {
                    sidebarToggle.addEventListener('click', function() {
                        sidebar.classList.toggle('show');
                    });
                }
                
                // Close sidebar when clicking outside on mobile
                document.addEventListener('click', function(event) {
                    if (window.innerWidth < 992) {
                        const isClickInsideSidebar = sidebar.contains(event.target);
                        const isClickOnToggle = sidebarToggle.contains(event.target);
                        
                        if (!isClickInsideSidebar && !isClickOnToggle && sidebar.classList.contains('show')) {
                            sidebar.classList.remove('show');
                        }
                    }
                });
            });
        </script>
        
        @stack('scripts')
    </body>
</html>