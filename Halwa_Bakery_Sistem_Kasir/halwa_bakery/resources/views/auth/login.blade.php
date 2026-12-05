<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login - Halwa Bakery</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>body{background:#f4eee7}.login{max-width:420px;margin:9vh auto}.card{border:0;border-radius:18px;box-shadow:0 8px 30px #0001}.btn-primary{background:#8b553c;border-color:#8b553c}</style></head>
<body><div class="login card p-4 p-md-5"><h2 class="fw-bold text-center" style="color:#4b3027">Halwa Bakery</h2><p class="text-center text-muted">Sistem Informasi Kasir</p>
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<form method="POST" action="{{ route('login.store') }}">@csrf
<div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" value="{{ old('email') }}" required autofocus></div>
<div class="mb-3"><label class="form-label">Kata sandi</label><input class="form-control" type="password" name="password" required></div>
<button class="btn btn-primary w-100">Masuk</button></form>
<div class="small text-muted mt-4">Demo owner: owner@halwa.test / password<br>Demo kasir: kasir@halwa.test / password</div></div></body></html>
