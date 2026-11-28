<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Belajar Laravel 12')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-md navbar-dark bg-primary">
    <div class="container-fluid px-4">
        <a class="navbar-brand" href="/">Belajar Laravel 12</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="menuUtama">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" href="/">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="/about">Tentang Kami</a></li>
                <li class="nav-item"><a class="nav-link" href="/contact">Kontak</a></li>
                <li class="nav-item"><a class="nav-link" href="/product">Produk Kami</a></li>
                <li class="nav-item"><a class="nav-link" href="/category">Kategori Produk</a></li>
            </ul>
        </div>
    </div>
</nav>

<main class="container-fluid px-4 py-3">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @yield('content')
</main>

<footer class="text-center py-3 mt-auto" style="background-color: aqua;">
    Copyright S1TRM
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
