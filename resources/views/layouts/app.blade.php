<!doctype html>
<html lang="en">

<head>
    <title>Aplikasi Antar Jemput</title>

    <!-- Meta -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>

<body>

<!-- Sidebar -->
<nav class="pc-sidebar">
    <div class="navbar-wrapper">
        <div class="m-header">
            <a href="#" class="b-brand text-primary">
                <span>APP</span>
            </a>
        </div>

        <div class="navbar-content">
            <ul class="pc-navbar">
                <li class="pc-item">
                    <a href="/dashboard" class="pc-link">Dashboard</a>
                </li>

                <li class="pc-item">
                    <a href="/anak" class="pc-link">Data Anak</a>
                </li>

                <li class="pc-item">
                    <a href="/paket" class="pc-link">Paket</a>
                </li>

                <li class="pc-item">
                    <a href="/pembayaran" class="pc-link">Pembayaran</a>
                </li>

                <li class="pc-item">
                    <a href="/driver" class="pc-link">Driver</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Header -->
<header class="pc-header">
    <div class="header-wrapper">
        <h4>@yield('title', 'Dashboard')</h4>
    </div>
</header>

<!-- 🔥 CONTENT DINAMIS -->
<div class="pc-container">
    <div class="pc-content">
        @yield('content')
    </div>
</div>

<!-- JS -->
<script src="{{ asset('assets/js/script.js') }}"></script>

</body>
</html>