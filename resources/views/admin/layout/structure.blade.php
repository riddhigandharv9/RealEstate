<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Dashboard - RentNest</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Admin CSS -->
    <link rel="stylesheet" href="/admin/css/admin-style.css">
    
    @stack('styles')
</head>
<body>
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <i class="fa-solid fa-gauge-high"></i> Rent<span>Nest Panel</span>
                </div>
            </div>
            
            <nav class="sidebar-menu">
                <div class="menu-label">Main Navigation</div>
                <ul class="menu-list">
                    <li class="menu-item">
                        <a href="{{ route('admin.dashboard') }}" class="menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <i class="fa-solid fa-chart-line"></i> Dashboard
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="{{ route('admin.properties') }}" class="menu-link {{ request()->routeIs('admin.properties') ? 'active' : '' }}">
                            <i class="fa-solid fa-house"></i> Properties
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="{{ route('admin.agents') }}" class="menu-link {{ request()->routeIs('admin.agents') ? 'active' : '' }}">
                            <i class="fa-solid fa-user-tie"></i> Agents
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="{{ route('admin.customers') }}" class="menu-link {{ request()->routeIs('admin.customers') ? 'active' : '' }}">
                            <i class="fa-solid fa-users"></i> Customers
                        </a>
                    </li>
                </ul>

                <div class="menu-label" style="margin-top: 32px;">System</div>
                <ul class="menu-list">
                    <li class="menu-item">
                        <a href="{{ route('admin.inquiries') }}" class="menu-link {{ request()->routeIs('admin.inquiries') ? 'active' : '' }}">
                            <i class="fa-solid fa-envelope"></i> Inquiries
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="#" class="menu-link">
                            <i class="fa-solid fa-gear"></i> Settings
                        </a>
                    </li>
                </ul>
            </nav>
            
            <div class="sidebar-footer">
                <a href="{{ route('home') }}" class="menu-link" style="color: #64748B;">
                    <i class="fa-solid fa-arrow-left"></i> Back to Website
                </a>
            </div>
        </aside>

        <!-- Main Wrapper -->
        <main class="main-wrapper">
            <!-- Topbar -->
            <header class="topbar">
                <div class="search-bar">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" placeholder="Search data...">
                </div>
                
                <div class="topbar-right">
                    <div class="notification-bell">
                        <i class="fa-solid fa-bell"></i>
                        <span class="badge">3</span>
                    </div>
                    
                    <div class="user-profile">
                        <img src="https://i.pravatar.cc/150?u=admin" alt="Admin">
                        <div class="user-name">
                            <h4>Admin User</h4>
                            <p>Super Administrator</p>
                        </div>
                        <i class="fa-solid fa-chevron-down" style="font-size: 0.75rem; color: var(--admin-text-light);"></i>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <div class="content-body">
                @yield('admin_content')
            </div>
        </main>
    </div>

    @stack('scripts')
</body>
</html>
