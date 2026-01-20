<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Futsal Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .wrapper {
            display: flex;
            flex: 1;
        }

        /* Sidebar Styling */
        #sidebar {
            min-width: 250px;
            max-width: 250px;
            min-height: 100vh;
            background: #007d19;
            /* Dark Background */
            color: #fff;
            transition: all 0.3s;
        }

        #sidebar .sidebar-header {
            padding: 20px;
            background: #1a1d20;
        }

        #sidebar ul.components {
            padding: 20px 0;
            border-bottom: 1px solid #ffffff;
        }

        #sidebar ul li a {
            padding: 10px 20px;
            font-size: 1.1em;
            display: block;
            color: #adb5bd;
            text-decoration: none;
        }

        #sidebar ul li a:hover {
            color: #fff;
            background: #343a40;
        }

        #sidebar ul li.active>a {
            color: #fff;
            background: #0d6efd;
        }

        /* Content Styling */
        #content {
            width: 100%;
            padding: 20px;
            background-color: #f8f9fa;
        }
    </style>
</head>

<body>

    <div class="wrapper">
        <nav id="sidebar">
            <div class="text-center">
                <img src="{{ asset('img/logofutsal.png') }}" alt="Logo" width="80" class="mb-3 rounded-circle shadow-sm">

                <h4 class="fw-bold mb-0">Futsal Center</h4>
                <small class="text-white-50">Sistem Booking</small>
            </div>
            <ul class="list-unstyled components">
                <li class="{{ Request::is('admin') ? 'active' : '' }}">
                    <a href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-bar-chart-line me-2"></i> Laporan
                    </a>
                </li>

                <li class="{{ Request::is('admin/transaksi') ? 'active' : '' }}">
                    <a href="{{ route('admin.transaksi') }}">
                        <i class="bi bi-cart-check me-2"></i> Transaksi
                    </a>
                </li>

                <li class="{{ Request::is('admin/lapangan*') ? 'active' : '' }}">
                    <a href="{{ route('lapangan.index') }}">
                        <i class="bi bi-grid-3x3-gap me-2"></i> Lapangan
                    </a>
                </li>

                <li class="{{ Request::is('admin/pelanggan*') ? 'active' : '' }}">
                    <a href="{{ route('pelanggan.index') }}">
                        <i class="bi bi-people me-2"></i> Pelanggan
                    </a>
                </li>
            </ul>

            <div class="d-grid gap-2 px-3 mt-4">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-danger w-100" type="submit">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </div>
        </nav>

        <div id="content">
            @yield('content')

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>