<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Form Manager') }}</title>
    <!-- Bootstrap 5.3 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #f0f2f5;
        }
        .sidebar {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 100;
            padding: 70px 0 0;
            box-shadow: inset -1px 0 0 rgba(0, 0, 0, .1);
            width: 240px;
            background-color: #fff;
        }
        .main-content {
            margin-left: 240px;
            padding-top: 80px;
        }
        @media (max-width: 767.98px) {
            .sidebar {
                display: none;
            }
            .main-content {
                margin-left: 0;
            }
        }
        .nav-link.active {
            background-color: #f8f9fa;
            color: #1877f2 !important;
            font-weight: 600;
        }
        .navbar-brand-custom {
            font-weight: 800;
            color: #1877f2;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .logo-square {
            width: 32px;
            height: 32px;
            background-color: #1877f2;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            font-size: 1.2rem;
        }
    </style>
</head>
<body>
    @if(!View::hasSection('no-sidebar'))
        <!-- Top Navbar -->
        <nav class="navbar navbar-expand-md navbar-light bg-white fixed-top border-bottom shadow-sm">
            <div class="container-fluid">
                <a class="navbar-brand navbar-brand-custom" href="/">
                    <div class="logo-square">S</div>
                    Sokaraja Form Manager
                </a>
                <div class="ms-auto d-flex align-items-center">
                    <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-center font-weight-bold" style="width: 32px; height: 32px; font-size: 12px; display: flex !important; justify-content: center !important;">
                        JD
                    </div>
                </div>
            </div>
        </nav>

        <!-- Sidebar -->
        <nav class="sidebar border-end">
            <div class="position-sticky">
                <ul class="nav flex-column p-3">
                    <li class="nav-item mb-2">
                        <a class="nav-link py-3 px-3 rounded-3 text-dark d-flex align-items-center {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <svg class="me-3" width="20" height="20" fill="currentColor" viewBox="0 0 20 20"><path d="M2 10a8 8 0 018-8v8h8a8 8 0 11-16 0z"></path><path d="M12 2.252A8.014 8.014 0 0117.748 8H12V2.252z"></path></svg>
                            Dashboard
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link py-3 px-3 rounded-3 text-dark d-flex align-items-center {{ request()->routeIs('forms.*') ? 'active' : '' }}" href="{{ route('forms.index') }}">
                            <svg class="me-3" width="20" height="20" fill="currentColor" viewBox="0 0 20 20"><path d="M5 4a3 3 0 00-3 3v6a3 3 0 003 3h10a3 3 0 003-3V7a3 3 0 00-3-3H5zm-1 9v-1h5v2H5a1 1 0 01-1-1zm7 1h4a1 1 0 001-1v-1h-5v2zm0-4h5V8h-5v2zM9 8H4v2h5V8z"></path></svg>
                            Forms
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <main class="main-content container-fluid">
            @yield('content')
        </main>
    @else
        <main>
            @yield('content')
        </main>
    @endif

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
