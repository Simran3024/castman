<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') - Castman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        #sidebar { width: 240px; min-height: 100vh; background-color: #1e2a38; }
        #sidebar .nav-link { color: #c9d1d9; padding: 10px 16px; border-radius: 6px; margin: 2px 8px; }
        #sidebar .nav-link:hover, #sidebar .nav-link.active { background-color: #33455c; color: #fff; }
        #sidebar .sidebar-brand { color: #fff; font-weight: 600; padding: 18px 16px; border-bottom: 1px solid #33455c; }
        #main-content { flex: 1; min-width: 0; }
        .topbar { background: #fff; border-bottom: 1px solid #e3e6ea; }
        .thumb { width: 56px; height: 42px; object-fit: cover; border-radius: 4px; }
        @media (max-width: 991px) { #sidebar { width: 200px; } }
    </style>
    @stack('styles')
</head>
<body>
<div id="app" class="d-flex">
    <nav id="sidebar" class="d-flex flex-column flex-shrink-0">
        <div class="sidebar-brand">Castman Admin</div>
        <ul class="nav nav-pills flex-column mb-auto pt-2">
            @php
                $menu = [
                    ['admin.index', 'admin.index', 'bi-speedometer2', 'Dashboard'],
                    ['admin.products.index', 'admin.products.*', 'bi-box-seam', 'Products'],
                    ['admin.productCategories.index', 'admin.productCategories.*', 'bi-tags', 'Product Categories'],
                    ['admin.services.index', 'admin.services.*', 'bi-gear', 'Services'],
                    ['admin.blogs.index', 'admin.blogs.*', 'bi-journal-text', 'Blogs'],
                    ['admin.banners.index', 'admin.banners.*', 'bi-image', 'Banners'],
                    ['admin.galleries.index', 'admin.galleries.*', 'bi-images', 'Gallery / Projects'],
                    ['admin.testimonials.index', 'admin.testimonials.*', 'bi-chat-quote', 'Testimonials'],
                    ['admin.enquiries.index', 'admin.enquiries.*', 'bi-envelope', 'Enquiries'],
                ];
            @endphp
            @foreach($menu as [$r, $pattern, $icon, $text])
                <li class="nav-item">
                    <a href="{{ route($r) }}" class="nav-link {{ request()->routeIs($pattern) ? 'active' : '' }}">
                        <i class="bi {{ $icon }} me-2"></i> {{ $text }}
                    </a>
                </li>
            @endforeach
            <hr class="text-secondary mx-3">
            <li class="nav-item">
                <a href="{{ route('admin.password') }}" class="nav-link {{ request()->routeIs('admin.password') ? 'active' : '' }}">
                    <i class="bi bi-key me-2"></i> Change Password
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ url('/') }}" target="_blank" class="nav-link"><i class="bi bi-box-arrow-up-right me-2"></i> View Website</a>
            </li>
        </ul>
    </nav>

    <div id="main-content">
        <nav class="navbar topbar px-4 py-2">
            <span class="fw-semibold">@yield('page-title', 'Dashboard')</span>
            <div class="ms-auto d-flex align-items-center">
                <span class="me-3 text-muted small">{{ auth()->user()->name ?: auth()->user()->email }}</span>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-box-arrow-right"></i> Logout</button>
                </form>
            </div>
        </nav>

        <main class="p-4">
            @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
            @if (session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
            @if ($errors->any())
                <div class="alert alert-danger mb-3">
                    <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('click', function (e) {
    if (e.target.id === 'select-all') {
        document.querySelectorAll('.item-checkbox').forEach(function (c) { c.checked = e.target.checked; });
    }
});
document.addEventListener('submit', function (e) {
    var f = e.target;
    if (f.classList.contains('js-delete')) {
        if (!confirm('Are you sure you want to delete this item?')) e.preventDefault();
    }
    if (f.id === 'multiple-delete') {
        var n = f.querySelectorAll('.item-checkbox:checked').length;
        if (!n) { e.preventDefault(); alert('Please select the item(s) to delete.'); }
        else if (!confirm('Delete ' + n + ' selected item(s)?')) e.preventDefault();
    }
});
</script>
@stack('scripts')
</body>
</html>
