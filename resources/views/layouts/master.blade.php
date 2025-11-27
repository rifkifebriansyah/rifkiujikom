<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Dashboard') }}</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
    <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/adminlte.min.css') }}">
    <style>
        body {
            font-family: 'Poppins', sans-serif !important;
            background: #f4f4f5;
        }
        .main-header {
            background: #ffffff;
            color: #111827;
            border-bottom: 1px solid #e5e7eb;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        }

        .main-header .nav-link {
            color: #1f2937 !important;
            transition: .2s;
        }

        .main-header .nav-link:hover {
            color: #2563eb !important;
        }
        .main-sidebar {
            background: #ffffff !important;
            border-right: 1px solid #e5e7eb;
            box-shadow: 2px 0 10px rgba(0,0,0,0.04);
        }
        .brand-link {
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            text-align: center;
            color: #111827 !important;
        }
        .user-panel .info a {
            color: #111827 !important;
            font-weight: 600;
        }
        .nav-sidebar .nav-link {
            color: #374151 !important;
            margin: 6px 8px;
            border-radius: 8px;
            transition: .2s ease;
            position: relative;
        }
        .nav-sidebar .nav-link i {
            color: #6b7280 !important;
        }
        .nav-sidebar .nav-link:hover {
            background: #e5e7eb;
            color: #111827 !important;
        }
        .nav-sidebar .nav-link.active {
            background: #dbeafe !important;
            color: #1d4ed8 !important;
            font-weight: 600;
            border-left: 4px solid #3b82f6;
        }
        .pulse {
            animation: pulseWhite .35s ease forwards;
            background: #f3f4f6 !important;
            border-radius: 8px;
        }
        @keyframes pulseWhite {
            0%   { transform: scale(1); }
            50%  { transform: scale(1.03); background: #e5e7eb; }
            100% { transform: scale(1); background: #f3f4f6; }
        }
        .content-wrapper {
            background: #f8fafc;
            padding: 25px;
        }
        .main-footer {
            background: #ffffff;
            border-top: 1px solid #e5e7eb;
            color: #6b7280;
            text-align: center;
            padding: 12px;
        }
        ::-webkit-scrollbar { width: 7px; }
        ::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 4px; }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
    <nav class="main-header navbar navbar-expand">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu"><i class="fas fa-bars"></i></a>
            </li>
        </ul>
    </nav>
    <aside class="main-sidebar elevation-4">
        <a href="#" class="brand-link">
            <img src="{{ asset('assets/img/AdminLTELogo.png') }}" class="brand-image img-circle elevation-3">
            <span class="brand-text">WARUNG MADURA</span>
        </a>
        <div class="sidebar">
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="image">
                    <img src="{{ asset('assets/img/user2-160x160.jpg') }}" class="img-circle elevation-2">
                </div>
                <div class="info">
                    <a href="#" class="d-block">{{ Auth::user()->name ?? 'User' }}</a>
                </div>
            </div>
            @include('layouts.sidebar')
        </div>
    </aside>
    <div class="content-wrapper">
        @yield('content')
    </div>
    <footer class="main-footer">
        © {{ date('Y') }} UJIKOM — Admin Panel
    </footer>
</div>
<script src="{{ asset('assets/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('assets/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/js/adminlte.min.js') }}"></script>

<script>
    document.querySelectorAll('.nav-sidebar .nav-link').forEach(el => {
        el.addEventListener('click', function () {
            this.classList.add("pulse");
            setTimeout(() => this.classList.remove("pulse"), 350);
        });
    });
</script>
</body>
</html>
