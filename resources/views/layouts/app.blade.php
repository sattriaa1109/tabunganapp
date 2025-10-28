<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title','Tabungan')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container">
    <a class="navbar-brand" href="{{ route('dashboard') }}">Tabungan</a>
    <div>
      @auth
        <span class="me-2">{{ auth()->user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}" class="d-inline">@csrf <button class="btn btn-sm btn-outline-danger">Logout</button></form>
      @else
        <a class="btn btn-sm btn-outline-primary me-1" href="{{ route('login') }}">Login</a>
        <a class="btn btn-sm btn-primary" href="{{ route('register') }}">Register</a>
      @endauth
    </div>
  </div>
</nav>
<div class="container mt-4">
  @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
  @yield('content')
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
