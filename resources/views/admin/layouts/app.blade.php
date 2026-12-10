<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') | APEX ORCA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: #F4F6F9;
            color: #101114;
        }

        .admin-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            height: 100vh;
            background: #101114;
            color: #FFFFFF;
            padding: 25px 18px;
        }

        .admin-brand {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 30px;
            font-weight: 800;
            letter-spacing: 2px;
            color: #FFFFFF;
            text-decoration: none;
            display: block;
            margin-bottom: 40px;
        }

        .admin-menu a {
            display: block;
            color: #B8B8B8;
            text-decoration: none;
            padding: 13px 15px;
            border-radius: 5px;
            margin-bottom: 6px;
            font-size: 14px;
        }

        .admin-menu a:hover,
        .admin-menu a.active {
            background: #1769FF;
            color: #FFFFFF;
        }

        .admin-main {
            margin-left: 250px;
            min-height: 100vh;
        }

        .admin-navbar {
            background: #FFFFFF;
            padding: 18px 30px;
            border-bottom: 1px solid #E5E5E5;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .admin-content {
            padding: 30px;
        }

        @media (max-width: 768px) {
            .admin-sidebar {
                width: 200px;
            }

            .admin-main {
                margin-left: 200px;
            }

            .admin-content {
                padding: 20px 15px;
            }
        }
    </style>
</head>

<body>

    <aside class="admin-sidebar">
        <a href="{{ route('admin.dashboard') }}" class="admin-brand">
            APEX ORCA
        </a>

        <div class="admin-menu">

            <a href="{{ route('admin.dashboard') }}"
                class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="nav icon fas fa-dashboard"></i> Dashboard
            </a>

            <a href="{{ route('admin.home-page') }}"
                class="{{ request()->routeIs('admin.home-page*') ? 'active' : '' }}">
                <i class="nav icon fa fa-home"></i> Home Page
            </a>

            <a href="{{ route('admin.company-profile') }}"
                class="{{ request()->routeIs('admin.company-profile*') ? 'active' : '' }}">
                <i class="nav icon fa fa-building"></i> Company Profile
            </a>
            <a href="{{ route('admin.about-page') }}"
                class="{{ request()->routeIs('admin.about-page*') ? 'active' : '' }}">
                <i class="nav icon fa fa-solid fa-info"></i> About Page
            </a>


            <a href="{{ route('admin.contact-page') }}"
                class="nav-link {{ request()->routeIs('admin.contact-page*') ? 'active' : '' }}">
                <i class="nav-icon fas fa-address-book"></i> Contact Page
            </a>


            <a href="{{ route('admin.gallery') }}"
                class="nav-link {{ request()->routeIs('admin.gallery*') ? 'active' : '' }}">
                <i class="nav-icon fas fa-images"></i> Gallery
            </a>

            <a href="{{ route('admin.collections') }}"
                class="nav-link {{ request()->routeIs('admin.collections*') ? 'active' : '' }}">
                <i class="fas fa-layer-group nav-icon"></i> Collection
  
            </a>

            <a href="{{ route('admin.orders') }}"
                class="nav-link {{ request()->routeIs('admin.orders') ? 'active' : '' }}">

                <i class="nav-icon fas fa-shopping-cart"></i> Order
            </a>

            <a href="{{ route('admin.reports') }}"
                class="nav-link {{ request()->routeIs('admin.reports') ? 'active' : '' }}">
                <i class="nav-icon fas fa-chart-bar"></i> Reports
            </a>
            <a href="#">Settings</a>

        </div>
    </aside>

    <div class="admin-main">

        <nav class="admin-navbar">
            <strong>ADMIN PANEL</strong>

            <div class="d-flex align-items-center gap-3">
                <span>{{ Auth::user()->name }}</span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-dark">
                        Logout
                    </button>
                </form>
            </div>
        </nav>

        <main class="admin-content">
            @yield('content')
        </main>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
</body>

</html>
