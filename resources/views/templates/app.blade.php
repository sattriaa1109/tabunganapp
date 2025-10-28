<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title') - Savings App</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

  <div class="d-flex">
    <!-- Sidebar -->
    <div class="bg-success text-white p-3 vh-100" style="width: 250px;">
      <h4 class="fw-bold mb-4">💰 Savings</h4>
      <ul class="nav flex-column">
        <li class="nav-item"><a href="{{ route('dashboard.index') }}" class="nav-link text-white">🏠 Dashboard</a></li>
        <li class="nav-item"><a href="{{ route('savings.index') }}" class="nav-link text-white">💵 Transactions</a></li>
        <li class="nav-item"><a href="{{ route('users.index') }}" class="nav-link text-white">👥 Users</a></li>
        <li class="nav-item"><a href="/logout" class="nav-link text-white">🚪 Logout</a></li>
      </ul>
    </div>

    <!-- Main Content -->
    <div class="flex-grow-1 p-4">
      @yield('content')
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
