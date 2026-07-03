<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'App Penjualan' }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
</head>
<body>

<div class="wrapper">

    <aside class="sidebar">

        <div class="brand">
            <i class="fa-solid fa-store"></i> App Penjualan
        </div>

        <div class="user-panel">
            <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name ?? 'Admin') }}&background=ddd&color=555">
            <div>
                <strong>{{ auth()->user()->name ?? 'Admin' }}</strong><br>
                <small><span class="online-dot"></span> Online</small>
            </div>
        </div>

        <nav class="menu">

            <a href="{{ route('dashboard') }}"
                class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-gauge-high"></i>
                Dashboard
            </a>

            <div class="menu-title">
                <i class="fa-solid fa-layer-group"></i>
                MASTER DATA
            </div>

            <a href="{{ route('kategori.index') }}"
                class="{{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                <i class="fa-solid fa-tags"></i>
                Kategori
            </a>

            <a href="{{ route('produk.index') }}"
                class="{{ request()->routeIs('produk.*') ? 'active' : '' }}">
                <i class="fa-solid fa-box-open"></i>
                Produk
            </a>

            <a href="{{ route('supplier.index') }}"
                class="{{ request()->routeIs('supplier.*') ? 'active' : '' }}">
                <i class="fa-solid fa-truck"></i>
                Supplier
            </a>

            <div class="menu-title">
                <i class="fa-solid fa-cart-shopping"></i>
                TRANSAKSI
            </div>

            <a href="{{ route('penjualan.index') }}"
                class="{{ request()->routeIs('penjualan.*') ? 'active' : '' }}">
                <i class="fa-solid fa-cash-register"></i>
                Penjualan
            </a>

        </nav>

    </aside>

    <main class="main-content">

        <header class="topbar">

            <span class="hamburger">
                <i class="fa-solid fa-bars"></i>
            </span>

            <div class="ms-auto d-flex align-items-center gap-3">

                <img class="avatar"
                    src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name ?? 'Admin') }}&background=ddd&color=555">

                <span>{{ auth()->user()->name ?? 'Admin' }}</span>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button class="btn btn-sm btn-light">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        Logout
                    </button>

                </form>

            </div>

        </header>

        <section class="content">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <h3 class="page-title">
                    {{ $pageTitle ?? 'Dashboard' }}
                </h3>

                <div class="breadcrumb-small">
                    Home /
                    {{ $pageTitle ?? 'Dashboard' }}
                </div>

            </div>

            @if(session('success'))

            <div class="alert alert-success">
                {{ session('success') }}
            </div>

            @endif

            @if(session('error'))

            <div class="alert alert-danger">
                {{ session('error') }}
            </div>

            @endif

            @if($errors->any())

            <div class="alert alert-danger">

                <ul class="mb-0">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

            @endif

            @yield('content')

        </section>

    </main>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

<script>
$(function () {
    $('.datatable').DataTable();
});
</script>

@stack('scripts')

</body>
</html>