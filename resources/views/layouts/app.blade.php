<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title') - Iuran Warga</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <style>
        body {
            min-height: 100vh;
            display: flex;
        }

        /* Sidebar styling */
        .sidebar {
            width: 220px;
            background-color: #001f3f; /* Navy blue */
            min-height: 100vh;
        }
        .sidebar .nav-link {
            color: #ffffff;
        }
        .sidebar .nav-link:hover {
            background-color: #003366;
            color: #ffffff;
        }

        /* Content area */
        .content {
            flex: 1;
            padding: 20px;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar d-flex flex-column p-3">
        <a href="{{ url('/admin/dashboard') }}" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
            <span class="fs-4"><i class="fas fa-house"></i> Admin</span>
        </a>
        <hr>
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item">
                <a href="{{ url('/admin/dashboard') }}" class="nav-link text-white">
                    <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('warga.index') }}" class="nav-link text-white">
                    <i class="fas fa-users me-2"></i> Warga
                </a>
            </li>
            <li>
                <a href="{{ route('category.index') }}" class="nav-link text-white">
                    <i class="fas fa-list-alt me-2"></i> Kategori
                </a>
            </li>
            <li>
                <a href="{{ route('payment.index') }}" class="nav-link text-white">
                    <i class="fas fa-money-bill-wave me-2"></i> Pembayaran
                </a>
            </li>
        </ul>
        <hr>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-danger w-100" type="submit"><i class="fas fa-sign-out-alt me-2"></i> Logout</button>
        </form>
    </div>

    <!-- Content -->
    <div class="content">
        @yield('content')
    </div>
</body>
</html>
