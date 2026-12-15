<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sederhana Kito')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background:#faf7f0; color:#35251b; }
        .navbar { background:#422b1c; }
        .navbar-brand { color:#ffc36a!important; font-weight:800; letter-spacing:.5px; }
        .nav-link { color:#fff!important; }
        .hero { background:linear-gradient(120deg,#422b1c,#96633b); color:white; padding:58px 20px; border-radius:0 0 30px 30px; }
        .hero span { color:#ffc36a; }
        .card { border:0; border-radius:16px; }
        .food-icon { background:#f2e5d2; text-align:center; padding:22px; font-size:52px; }
        .price { color:#a45d24; font-weight:800; }
        .btn-kito { background:#a45d24; color:white; border:0; }
        .btn-kito:hover { background:#75401e; color:white; }
        .section-title { font-weight:800; }
        footer { background:#422b1c; color:white; margin-top:55px; padding:24px; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">SEDERHANA KITO</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navKito">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navKito">
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="{{ route('home') }}">Beranda</a>
                <a class="nav-link" href="{{ route('menu.index') }}">Kelola Menu</a>
                <a class="nav-link" href="{{ route('pesanan.index') }}">Pesanan</a>
                <a class="nav-link" href="{{ route('pembayaran.index') }}">Pembayaran</a>
            </div>
        </div>
    </div>
</nav>

@if(session('success'))
<div class="container mt-3"><div class="alert alert-success">{{ session('success') }}</div></div>
@endif
@if(session('error'))
<div class="container mt-3"><div class="alert alert-danger">{{ session('error') }}</div></div>
@endif
@if($errors->any())
<div class="container mt-3"><div class="alert alert-danger"><strong>Periksa kembali:</strong><ul class="mb-0">
@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
</ul></div></div>
@endif

<main>
    @yield('content')
</main>
<footer class="text-center">
    <strong>Rumah Makan Sederhana Kito</strong>
    <div>Rasa Nikmat, Harga Bersahabat.</div>
    <small>© {{ date('Y') }} Sederhana Kito</small>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
