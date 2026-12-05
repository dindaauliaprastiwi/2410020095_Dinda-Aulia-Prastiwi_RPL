<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') - Halwa Bakery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{background:#f7f5f1;color:#332b25}.navbar{background:#4b3027}.navbar-brand,.navbar .nav-link{color:#fff}
        .navbar .nav-link:hover{color:#f2d6b8}.card{border:0;box-shadow:0 3px 16px #3c2c1d0d;border-radius:14px}
        .btn-primary{background:#8b553c;border-color:#8b553c}.btn-primary:hover{background:#6e402e;border-color:#6e402e}
        .page-title{font-weight:700;color:#4b3027}.table thead th{background:#f0e8df;color:#4b3027}
        .muted{color:#88796e}.money{font-variant-numeric:tabular-nums}
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg mb-4">
 <div class="container">
  <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">Halwa Bakery</a>
  @auth
  <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
  <div class="collapse navbar-collapse" id="nav">
   <ul class="navbar-nav me-auto">
    <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ route('sales.create') }}">Kasir / Transaksi</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ route('sales.index') }}">Riwayat</a></li>
    @if(auth()->user()->role === 'owner')
     <li class="nav-item"><a class="nav-link" href="{{ route('produk.index') }}">Produk</a></li>
     <li class="nav-item"><a class="nav-link" href="{{ route('kategori.index') }}">Kategori</a></li>
     <li class="nav-item"><a class="nav-link" href="{{ route('sales.report') }}">Laporan</a></li>
    @endif
   </ul>
   <div class="d-flex align-items-center gap-3 text-white">
    <small>{{ auth()->user()->name }} ({{ auth()->user()->role }})</small>
    <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-sm btn-outline-light">Keluar</button></form>
   </div>
  </div>
  @endauth
 </div>
</nav>
<main class="container pb-5">
 @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
 @if($errors->any())<div class="alert alert-danger"><strong>Periksa kembali:</strong><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
 @yield('content')
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
