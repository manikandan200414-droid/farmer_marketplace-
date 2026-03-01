<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farmer Admin - {{ config('app.name', 'Laravel') }}</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --sidebar-width: 280px;
            --primary-gradient: linear-gradient(135deg, #00b4db, #0083b0);
            --primary-color: #00b4db;
            --accent-color: #4fd1c5;
            --bg-light: #f0f4f8;
            --sidebar-bg: #1a202c;
            --sidebar-text: #a0aec0;
            --sidebar-hover-bg: rgba(255, 255, 255, 0.05);
            --text-dark: #2d3748;
            --text-muted: #718096;
            --white: #ffffff;
            --shadow-soft: 0 10px 25px rgba(0,0,0,0.05);
            --shadow-strong: 0 20px 40px rgba(0,0,0,0.1);
            --radius-lg: 24px;
            --transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
            margin: 0;
            display: flex;
            min-height: 100vh;
        }

        /* Glassmorphism Classes */
        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-soft);
        }

        /* Modern Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--sidebar-bg);
            position: fixed;
            left: 0;
            top: 0;
            display: flex;
            flex-direction: column;
            z-index: 1001;
            padding: 30px 20px;
            transition: var(--transition);
            color: white;
        }

        .sidebar-brand {
            padding: 0 10px 40px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .brand-icon-p {
            width: 48px;
            height: 48px;
            background: var(--primary-gradient);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            color: white;
            box-shadow: 0 8px 16px rgba(0, 180, 219, 0.3);
            font-weight: 900;
        }

        .brand-text {
            font-weight: 800;
            font-size: 1.3rem;
            color: #fff;
            letter-spacing: -0.5px;
            line-height: 1.1;
        }

        .nav-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .nav-item { margin: 8px 0; }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 14px 20px;
            text-decoration: none;
            color: var(--sidebar-text);
            border-radius: 16px;
            transition: var(--transition);
            font-weight: 500;
            gap: 16px;
        }

        .nav-link i {
            font-size: 20px;
            width: 24px;
            text-align: center;
        }

        .nav-link:hover {
            background: var(--sidebar-hover-bg);
            color: #fff;
            transform: translateX(5px);
        }

        .nav-item.active .nav-link {
            background: var(--primary-gradient);
            color: #fff;
            font-weight: 700;
            box-shadow: 0 10px 20px rgba(0, 180, 219, 0.2);
        }

        /* Scrollable Nav Container */
        .sidebar-nav {
            flex: 1;
            overflow-y: auto;
            margin: 0 -10px;
            padding: 0 10px;
            overscroll-behavior: contain;
            -webkit-overflow-scrolling: touch;
        }

        /* Custom Scrollbar - More Visible */
        .sidebar-nav::-webkit-scrollbar {
            width: 5px;
        }
        .sidebar-nav::-webkit-scrollbar-track {
            background: transparent;
        }
        .sidebar-nav::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.15);
            border-radius: 10px;
        }
        .sidebar-nav:hover::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.3);
        }

        /* Submenu */
        .submenu-list {
            list-style: none;
            padding-left: 56px;
            overflow: hidden;
            max-height: 0;
            transition: max-height 0.4s ease;
        }

        .submenu-list.open { max-height: 500px; padding-top: 5px; }

        .submenu-link {
            font-size: 0.9rem;
            color: var(--sidebar-text);
            text-decoration: none;
            display: block;
            padding: 10px 0;
            transition: var(--transition);
        }

        .submenu-link:hover { color: #fff; padding-left: 5px; }
        .submenu-link.active { color: var(--accent-color); font-weight: 700; }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            flex: 1;
            transition: var(--transition);
            background: var(--bg-light);
        }

        .top-header {
            height: 90px;
            padding: 0 40px;
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .search-bar {
            background: #fff;
            padding: 12px 20px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            gap: 15px;
            width: 400px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
            border: 1px solid #edf2f7;
        }

        .search-bar input {
            border: none;
            outline: none;
            width: 100%;
            font-size: 0.95rem;
            color: var(--text-dark);
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 8px 15px;
            border-radius: 20px;
            background: #fff;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
        }

        .admin-avatar {
            width: 44px;
            height: 44px;
            border-radius: 14px;
            background: var(--primary-gradient);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
        }

        .dashboard-container {
            padding: 40px;
            max-width: 1600px;
            margin: 0 auto;
        }

        /* Mobile */
        @media (max-width: 1024px) {
            .sidebar { transform: translateX(-100%); width: 280px; }
            .sidebar.active { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .top-header { padding: 0 20px; }
            .search-bar { display: none; }
            .sidebar-toggle { display: flex; }
        }
    </style>
    @yield('styles')
</head>
<body style="position: relative;">
    <div class="sidebar-overlay" onclick="toggleSidebar()"></div>
    <nav class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon-p">F</div>
            <div class="brand-text">
                Farmer<br>Marketplace
            </div>
        </div>

        <div class="sidebar-nav">
            <ul class="nav-list">
                <li class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link">
                        <i class="fa-solid fa-house"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item {{ request()->is('admin/analytics') ? 'active' : '' }}">
                    <a href="{{ route('admin.page', 'analytics') }}" class="nav-link">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                        <span>Analytics</span>
                    </a>
                </li>
                <!-- Products Collapsible Menu -->
                <li class="nav-item">
                    <a href="javascript:void(0)" class="nav-link menu-toggle {{ (request()->routeIs('admin.products*') || request()->routeIs('admin.categories*') || request()->routeIs('admin.units*')) ? 'active' : '' }}" onclick="toggleSubMenu('products-menu')">
                        <i class="fa-solid fa-boxes-stacked"></i>
                        <span>Products</span>
                        <i class="fa-solid fa-chevron-down submenu-arrow" style="font-size: 10px; margin-left: auto; transition: transform 0.3s; {{ (request()->routeIs('admin.products*') || request()->routeIs('admin.categories*') || request()->routeIs('admin.units*')) ? 'transform: rotate(180deg);' : '' }}"></i>
                    </a>
                    <ul id="products-menu" class="submenu-list {{ (request()->routeIs('admin.products*') || request()->routeIs('admin.categories*') || request()->routeIs('admin.units*')) ? 'open' : '' }}">
                        <li class="submenu-item">
                            <a href="{{ route('admin.products') }}" class="submenu-link {{ request()->routeIs('admin.products') ? 'active' : '' }}">
                                All Products
                            </a>
                        </li>
                        <li class="submenu-item">
                            <a href="{{ route('admin.products.pending') }}" class="submenu-link {{ request()->routeIs('admin.products.pending') ? 'active' : '' }}">
                                Pending Moderation
                            </a>
                        </li>
                        <li class="submenu-item">
                            <a href="{{ route('admin.categories') }}" class="submenu-link {{ request()->routeIs('admin.categories') ? 'active' : '' }}">
                                Categories
                            </a>
                        </li>
                        <li class="submenu-item">
                            <a href="{{ route('admin.units') }}" class="submenu-link {{ request()->routeIs('admin.units') ? 'active' : '' }}">
                                Units (Kg, Pc, etc)
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item {{ request()->is('admin/offers') ? 'active' : '' }}">
                    <a href="{{ route('admin.page', 'offers') }}" class="nav-link">
                        <i class="fa-solid fa-percent"></i>
                        <span>Offers</span>
                    </a>
                </li>
                <li class="nav-item {{ request()->is('admin/inventory') ? 'active' : '' }}">
                    <a href="{{ route('admin.page', 'inventory') }}" class="nav-link">
                        <i class="fa-solid fa-box-archive"></i>
                        <span>Inventory</span>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('admin.orders') ? 'active' : '' }}">
                    <a href="{{ route('admin.orders') }}" class="nav-link">
                        <i class="fa-solid fa-bag-shopping"></i>
                        <span>Orders</span>
                    </a>
                </li>
                <li class="nav-item {{ request()->is('admin/sales') ? 'active' : '' }}">
                    <a href="{{ route('admin.page', 'sales') }}" class="nav-link">
                        <i class="fa-solid fa-chart-line"></i>
                        <span>Sales</span>
                    </a>
                </li>

                <!-- Orders Collapsible Menu -->
                <li class="nav-item">
                    <a href="javascript:void(0)" class="nav-link menu-toggle {{ request()->routeIs('admin.orders*') ? 'active' : '' }}" onclick="toggleSubMenu('orders-menu')">
                        <i class="fa-solid fa-cart-shopping"></i>
                        <span>Order Management</span>
                        <i class="fa-solid fa-chevron-down submenu-arrow" style="font-size: 10px; margin-left: auto; transition: transform 0.3s; {{ request()->routeIs('admin.orders*') ? 'transform: rotate(180deg);' : '' }}"></i>
                    </a>
                    <ul id="orders-menu" class="submenu-list {{ request()->routeIs('admin.orders*') ? 'open' : '' }}">
                        <li class="submenu-item">
                            <a href="{{ route('admin.orders', 'new') }}" class="submenu-link {{ (request()->status == 'new' || (request()->routeIs('admin.orders') && !request()->status)) ? 'active' : '' }}">
                                New Orders
                            </a>
                        </li>
                        <li class="submenu-item">
                            <a href="{{ route('admin.orders', 'processing') }}" class="submenu-link {{ request()->status == 'processing' ? 'active' : '' }}">
                                Processing
                            </a>
                        </li>
                        <li class="submenu-item">
                            <a href="{{ route('admin.orders', 'delivered') }}" class="submenu-link {{ request()->status == 'delivered' ? 'active' : '' }}">
                                Delivered
                            </a>
                        </li>
                        <li class="submenu-item">
                            <a href="{{ route('admin.orders', 'cancelled') }}" class="submenu-link {{ request()->status == 'cancelled' ? 'active' : '' }}">
                                Cancelled
                            </a>
                        </li>
                    </ul>
                </li>
                <!-- Delivery Collapsible Menu -->
                <li class="nav-item">
                    <a href="javascript:void(0)" class="nav-link menu-toggle {{ request()->routeIs('admin.delivery*') ? 'active' : '' }}" onclick="toggleSubMenu('delivery-menu')">
                        <i class="fa-solid fa-truck-fast"></i>
                        <span>Delivery System</span>
                        <i class="fa-solid fa-chevron-down submenu-arrow" style="font-size: 10px; margin-left: auto; transition: transform 0.3s; {{ request()->routeIs('admin.delivery*') ? 'transform: rotate(180deg);' : '' }}"></i>
                    </a>
                    <ul id="delivery-menu" class="submenu-list {{ request()->routeIs('admin.delivery*') ? 'open' : '' }}">
                        <li class="submenu-item">
                            <a href="{{ route('admin.delivery', 'tracking') }}" class="submenu-link {{ (request()->type == 'tracking' || (request()->routeIs('admin.delivery') && !request()->type)) ? 'active' : '' }}">
                                Tracking
                            </a>
                        </li>
                        <li class="submenu-item">
                            <a href="{{ route('admin.delivery', 'partners') }}" class="submenu-link {{ request()->type == 'partners' ? 'active' : '' }}">
                                Partners
                            </a>
                        </li>
                        <li class="submenu-item">
                            <a href="{{ route('admin.delivery', 'delayed') }}" class="submenu-link {{ request()->type == 'delayed' ? 'active' : '' }}">
                                Delayed Orders
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Farmers Collapsible Menu -->
                <li class="nav-item">
                    <a href="javascript:void(0)" class="nav-link menu-toggle {{ request()->routeIs('admin.farmers.*') ? 'active' : '' }}" onclick="toggleSubMenu('farmers-menu')">
                        <i class="fa-solid fa-user-group"></i>
                        <span>Farmers</span>
                        <i class="fa-solid fa-chevron-down submenu-arrow" style="font-size: 10px; margin-left: auto; transition: transform 0.3s; {{ request()->routeIs('admin.farmers.*') ? 'transform: rotate(180deg);' : '' }}"></i>
                    </a>
                    <ul id="farmers-menu" class="submenu-list {{ request()->routeIs('admin.farmers.*') ? 'open' : '' }}">
                        <li class="submenu-item">
                            <a href="{{ route('admin.farmers.pending') }}" class="submenu-link {{ request()->routeIs('admin.farmers.pending') ? 'active' : '' }}">
                                Pending Farmers
                            </a>
                        </li>
                        <li class="submenu-item">
                            <a href="{{ route('admin.farmers.approved') }}" class="submenu-link {{ request()->routeIs('admin.farmers.approved') ? 'active' : '' }}">
                                Approved Farmers
                            </a>
                        </li>
                        <li class="submenu-item">
                            <a href="{{ route('admin.farmers.blocked') }}" class="submenu-link {{ request()->routeIs('admin.farmers.blocked') ? 'active' : '' }}">
                                Blocked / Rejected
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item">
                    <div style="padding: 20px 18px 5px; font-size: 0.65rem; font-weight: 800; color: #a0aec0; text-transform: uppercase; letter-spacing: 1.5px;">User Directory</div>
                </li>
                <li class="nav-item">
                    <a href="javascript:void(0)" class="nav-link menu-toggle {{ request()->routeIs('admin.customer*') ? 'active' : '' }}" onclick="toggleSubMenu('customers-menu')">
                        <i class="fa-solid fa-users"></i>
                        <span>Customer CRM</span>
                        <i class="fa-solid fa-chevron-down submenu-arrow" style="font-size: 10px; margin-left: auto; transition: transform 0.3s; {{ request()->routeIs('admin.customer*') ? 'transform: rotate(180deg);' : '' }}"></i>
                    </a>
                    <ul id="customers-menu" class="submenu-list {{ request()->routeIs('admin.customer*') ? 'open' : '' }}">
                        <li class="submenu-item">
                            <a href="{{ route('admin.customer') }}" class="submenu-link {{ (request()->routeIs('admin.customer') && !request()->status) ? 'active' : '' }}">
                                All Buyers
                            </a>
                        </li>
                        <li class="submenu-item">
                            <a href="{{ route('admin.customer', 'active') }}" class="submenu-link {{ request()->status == 'active' ? 'active' : '' }}">
                                Active Users
                            </a>
                        </li>
                        <li class="submenu-item">
                            <a href="{{ route('admin.customer', 'blocked') }}" class="submenu-link {{ request()->status == 'blocked' ? 'active' : '' }}">
                                Blocked Users
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item {{ request()->is('admin/newsletter') ? 'active' : '' }}">
                    <a href="{{ route('admin.page', 'newsletter') }}" class="nav-link">
                        <i class="fa-solid fa-envelope"></i>
                        <span>Newsletter</span>
                    </a>
                </li>
                <li class="nav-item {{ request()->is('admin/settings') ? 'active' : '' }}">
                    <a href="{{ route('admin.page', 'settings') }}" class="nav-link" style="margin-top: 20px;">
                        <i class="fa-solid fa-sliders"></i>
                        <span>Settings</span>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('admin.settings') ? 'active' : '' }}">
                    <a href="{{ route('admin.settings') }}" class="nav-link">
                        <i class="fa-solid fa-gear"></i>
                        <span>Settings</span>
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="main-content">
        <header class="top-header">
            <div class="header-left">
                <div class="sidebar-toggle" onclick="toggleSidebar()">
                    <i class="fa-solid fa-bars"></i>
                </div>
                <div class="search-bar">
                    <i class="fa-solid fa-magnifying-glass" style="color: #a0aec0;"></i>
                    <input type="text" placeholder="Search orders, farmers...">
                </div>
            </div>

            <div class="header-right">
                <div class="action-icon">
                    <i class="fa-solid fa-bell"></i>
                    <span class="badge"></span>
                </div>
                <div class="admin-profile">
                    <div class="admin-avatar">AD</div>
                    <div class="admin-meta">
                        <span class="admin-name">Admin User</span>
                        <span class="admin-role">Marketplace Manager</span>
                    </div>
                </div>
            </div>
        </header>

        <main class="dashboard-container">
            @yield('content')
        </main>
    </div>
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.querySelector('.sidebar-overlay');
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
        }

        function toggleSubMenu(id) {
            const menu = document.getElementById(id);
            const navLink = menu.previousElementSibling;
            const arrow = navLink.querySelector('.submenu-arrow');
            
            const isOpen = menu.classList.contains('open');
            
            // Close other menus if you want accordion behavior (optional)
            // document.querySelectorAll('.submenu-list.open').forEach(m => {
            //     if(m.id !== id) {
            //         m.classList.remove('open');
            //         m.style.maxHeight = '0px';
            //         m.previousElementSibling.querySelector('.submenu-arrow').style.transform = 'rotate(0deg)';
            //     }
            // });

            if (!isOpen) {
                menu.classList.add('open');
                menu.style.maxHeight = menu.scrollHeight + "px";
                if (arrow) arrow.style.transform = 'rotate(180deg)';
            } else {
                menu.classList.remove('open');
                menu.style.maxHeight = "0px";
                if (arrow) arrow.style.transform = 'rotate(0deg)';
            }
        }

        // Initialize scroll height for already open menus
        document.addEventListener('DOMContentLoaded', () => {
            const openMenus = document.querySelectorAll('.submenu-list.open');
            openMenus.forEach(menu => {
                menu.style.maxHeight = menu.scrollHeight + "px";
            });
        });
    </script>
</body>
</html>
