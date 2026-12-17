<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SIBAS - Sistem Informasi Bank Sampah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f7f6; }
        .sidebar { min-height: 100vh; background-color: #006837; color: white; width: 240px; }
        .sidebar a { color: #e2e8f0; text-decoration: none; padding: 12px 20px; display: block; border-radius: 8px; margin: 4px 10px; }
        .sidebar a:hover, .sidebar a.active { background-color: #009245; color: white; font-weight: bold; }
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body>
<div class="d-flex">
    <!-- Sidebar -->
    <div class="sidebar d-flex flex-column p-2 no-print">
        <div class="text-center py-4">
            <i class="bi bi-recycle fs-1"></i>
            <h4 class="fw-bold mt-1">SIBAS</h4>
        </div>
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="bi bi-house-door me-2"></i> Dashboard</a>
        <a href="{{ route('sampah.index') }}" class="{{ request()->routeIs('sampah.*') ? 'active' : '' }}"><i class="bi bi-recycle me-2"></i> Jenis Sampah</a>
        <a href="{{ route('warga.index') }}" class="{{ request()->routeIs('warga.*') ? 'active' : '' }}"><i class="bi bi-people me-2"></i> Data Warga</a>
        <a href="{{ route('transaksi.create') }}" class="{{ request()->routeIs('transaksi.*') ? 'active' : '' }}"><i class="bi bi-arrow-left-right me-2"></i> Transaksi</a>
        <a href="{{ route('laporan.index') }}" class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}"><i class="bi bi-bar-chart me-2"></i> Laporan</a>
        <form action="{{ route('logout') }}" method="POST" class="mt-auto p-2">
            @csrf
            <button type="submit" class="btn btn-outline-light w-100"><i class="bi bi-box-arrow-right me-2"></i> Logout</button>
        </form>
    </div>

    <!-- Main Content -->
    <div class="flex-grow-1">
        <nav class="navbar bg-white shadow-sm px-4 py-3 no-print">
            <span class="fw-bold fs-5">@yield('title', 'Dashboard')</span>
            <div><i class="bi bi-person-circle me-1"></i> {{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})</div>
        </nav>
        <div class="p-4">
            @if(session('success'))
                <div class="alert alert-success no-print">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger no-print">
                    <ul class="mb-0">@foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul>
                </div>
            @endif
            @yield('content')
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>