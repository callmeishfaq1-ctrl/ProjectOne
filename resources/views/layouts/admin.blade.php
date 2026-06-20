<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riyyan Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { min-height: 100vh; display: flex; }
        .sidebar { width: 250px; background: #212529; color: #fff; min-height: 100vh; padding-top: 20px; position: fixed; }
        .sidebar a { display: block; color: #adb5bd; padding: 10px 20px; text-decoration: none; border-bottom: 1px solid #343a40; transition: 0.3s; }
        .sidebar a:hover { background: #343a40; color: #fff; padding-left: 25px; }
        .content { flex: 1; padding: 20px; background: #f4f6f9; margin-left: 250px; }
        .sidebar h4 { font-weight: bold; letter-spacing: 1px; }
    </style>
</head>
<body>

<div class="sidebar">
    <h4 class="text-center text-white mb-4">Riyyan Admin</h4>
    
    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'bg-secondary text-white' : '' }}">
        <i class="fas fa-tachometer-alt me-2"></i> Dashboard
    </a>

    <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'bg-secondary text-white' : '' }}">
        <i class="fas fa-list me-2"></i> Categories
    </a>

    <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'bg-secondary text-white' : '' }}">
        <i class="fas fa-box me-2"></i> Products
    </a>
    
    <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'bg-secondary text-white' : '' }}">
        <i class="fas fa-shopping-cart me-2"></i> Orders
    </a>
    
    <a href="{{ route('welcome') }}" target="_blank" class="mt-5 text-warning">
        <i class="fas fa-globe me-2"></i> Visit Website
    </a>
    
    <a href="{{ route('logout') }}" class="text-danger">
        <i class="fas fa-sign-out-alt me-2"></i> Logout
    </a>
</div>

    <div class="content">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @yield('content')
    </div>

</body>
</html>