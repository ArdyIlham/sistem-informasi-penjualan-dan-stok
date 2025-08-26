<body>
    <div id="app">
        <div id="sidebar" class='active'>
            <div class="sidebar-wrapper active">
                <div class="sidebar-header">
                    <!-- <img src="/front/dist/assets/images/logo.svg" alt="" srcset=""> -->
                    <a href="/"><h4 style="font-weight: bold">SIPS</h4></a>
                </div>
                <div class="sidebar-menu">
                    <ul class="menu">
                        <li class='sidebar-title'>Main Menu</li>
                        <li class="sidebar-item {{ Request::is('stock-prediction') ? 'active' : ''}}">
                            <a href="{{ route('stock-prediction.index') }}" class='sidebar-link'>
                                <i data-feather="trending-down"></i>
                                <span>Prediksi Stok</span>
                                @if(isset($urgentStockCount) && $urgentStockCount > 0)
                                    <span class="badge bg-danger rounded-pill">{{ $urgentStockCount }}</span>
                                @endif
                            </a>
                        </li>
                        @role('admin')
                        <li class="sidebar-item {{ Request::is('/') ? 'active' : ''}}">
                            <a href="/" class='sidebar-link'>
                                <i data-feather="home"></i><span>Dashboard</span>
                            </a>
                        </li>
                        <li class="sidebar-item {{ Request::is('users') ? 'active' : ''}}">
                            <a href="/users" class='sidebar-link'>
                                <i data-feather="users"></i><span>Manajemen Pengguna</span>
                            </a>
                        </li>
                        <li class='sidebar-title'>Produksi</li>
                        <li class="sidebar-item {{ Request::is('raw-materials') ? 'active' : ''}}">
                            <a href="/raw-materials" class='sidebar-link'>
                                <i data-feather="pie-chart"></i><span>Manajemen Bahan Baku</span>
                            </a>
                        </li>
                        <li class="sidebar-item {{ Request::is('products') ? 'active' : ''}}">
                            <a href="/products" class='sidebar-link'>
                                <i data-feather="box"></i><span>Manajemen Produk</span>
                            </a>
                        </li>
                        <li class="sidebar-item {{ Request::is('production-batches') ? 'active' : ''}}">
                            <a href="/production-batches" class='sidebar-link'>
                                <i data-feather="layers"></i><span>Manajemen Produksi</span>
                            </a>
                        </li>
                        <!-- <li class='sidebar-title'>Transaksi</li>
                        <li class="sidebar-item {{ Request::is('/transactions') ? 'active' : ''}}">
                            <a href="/transactions" class='sidebar-link'>
                                <i data-feather="shopping-cart"></i><span>Transaksi</span>
                            </a>
                        </li> -->
                        <li class='sidebar-title'>Laporan</li>
                        <li class="sidebar-item {{ Request::is('raw-materials/report') ? 'active' : ''}}">
                            <a href="/raw-materials/report" class='sidebar-link'>
                                <i data-feather="layers"></i><span>Laporan Bahan Baku</span>
                            </a>
                        </li>
                        <li class="sidebar-item {{ Request::is('reports') ? 'active' : ''}}">
                            <a href="/reports" class='sidebar-link'>
                                <i data-feather="layers"></i><span>Laporan Penjualan</span>
                            </a>
                        </li>
                        @endrole

                        @role('kasir')
                        <li class="sidebar-item {{ Request::is('/') ? 'active' : ''}}">
                            <a href="/" class='sidebar-link'>
                                <i data-feather="home"></i><span>Dashboard</span>
                            </a>
                        </li>
                        <li class="sidebar-item {{ Request::is('transactions') ? 'active' : ''}}">
                            <a href="/transactions" class='sidebar-link'>
                                <i data-feather="shopping-cart"></i><span>Transaksi</span>
                            </a>
                        </li>
                        @endrole

                        @role('dapur')
                        <li class="sidebar-item {{ Request::is('/   ') ? 'active' : ''}}">
                            <a href="/" class='sidebar-link'>
                                <i data-feather="home"></i><span>Dashboard</span>
                            </a>
                        </li>
                        <li class="sidebar-item {{ Request::is('raw-materials') ? 'active' : ''}}">
                            <a href="/raw-materials" class='sidebar-link'>
                                <i data-feather="layers"></i><span>Manajemen Bahan Baku</span>
                            </a>
                        </li>
                        <li class="sidebar-item {{ Request::is('products') ? 'active' : ''}}">
                            <a href="/products" class='sidebar-link'>
                                <i data-feather="box"></i><span>Manajemen Produk</span>
                            </a>
                        </li>
                        <li class="sidebar-item {{ Request::is('production-batches') ? 'active' : ''}}">
                            <a href="/production-batches" class='sidebar-link'>
                                <i data-feather="layers"></i><span>Manajemen Produksi</span>
                            </a>
                        </li>
                        @endrole

                        @role('owner')
                        <li class="sidebar-item {{ Request::is('/') ? 'active' : ''}}">
                            <a href="/" class='sidebar-link'>
                                <i data-feather="home"></i><span>Dashboard</span>
                            </a>
                        </li>
                        <li class="sidebar-item {{ Request::is('raw-materials/report') ? 'active' : ''}}">
                            <a href="/raw-materials/report" class='sidebar-link'>
                                <i data-feather="layers"></i><span>Laporan Bahan Baku</span>
                            </a>
                        </li>
                        <li class="sidebar-item {{ Request::is('reports') ? 'active' : ''}}">
                            <a href="/reports" class='sidebar-link'>
                                <i data-feather="bar-chart-2"></i><span>Laporan Penjualan</span>
                            </a>
                        </li>
                        @endrole
                    </ul>

                </div>
                <button class="sidebar-toggler btn x"><i data-feather="x"></i></button>
            </div>
        </div>
        <div id="main">
            <nav class="navbar navbar-header navbar-expand navbar-light">
                <a class="sidebar-toggler" href="#"><span class="navbar-toggler-icon"></span></a>
                <button class="btn navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
                    aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav d-flex align-items-center navbar-light ms-auto">
                        <li class="dropdown nav-icon">
                            @php
                                $notificationCount = $criticalProducts->count() + $criticalMaterials->count();
                            @endphp
                            <a href="#" data-bs-toggle="dropdown" class="nav-link dropdown-toggle nav-link-lg nav-link-user position-relative">
                                <div class="d-lg-inline-block">
                                    <i data-feather="bell"></i>
                                    @if($notificationCount > 0)
                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                            {{ $notificationCount }}
                                            <span class="visually-hidden">unread alerts</span>
                                        </span>
                                    @endif
                                </div>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end dropdown-menu-large">
                                <h6 class='py-2 px-4'>Notifications</h6>
                                <ul class="list-group rounded-none">
                                @foreach($criticalProducts as $product)
                                    <li class="list-group-item border-0 align-items-start">
                                        <div class="avatar bg-danger me-3">
                                            <span class="avatar-content"><i data-feather="box"></i></span>
                                        </div>
                                        <div>
                                            <h6 class='text-bold'>Stok Habis: {{ $product->nama_produk }}</h6>
                                            <p class='text-xs'>Stok: {{ $product->jumlah }}</p>
                                        </div>
                                    </li>
                                @endforeach

                                @foreach($criticalMaterials as $material)
                                    <li class="list-group-item border-0 align-items-start">
                                        <div class="avatar bg-warning me-3">
                                            <span class="avatar-content"><i data-feather="alert-triangle"></i></span>
                                        </div>
                                        <div>
                                            <h6 class='text-bold'>Bahan Baku Menipis: {{ $material->nama_bahan_baku }}</h6>
                                            <p class='text-xs'>Stok: {{ $material->jumlah }} {{ $material->satuan }}</p>
                                        </div>
                                    </li>
                                @endforeach
                                </ul>
                            </div>
                        </li>
                        <li class="dropdown">
                            <a href="#" data-bs-toggle="dropdown" class="nav-link dropdown-toggle nav-link-lg nav-link-user">
                                <div class="avatar me-1">
                                    <img src="{{ asset ('/_voler/dist/assets/images/avatar/avatar-s-1.png') }}" alt="" srcset="">
                                </div>
                                {{-- logic --}}
                                <div class="d-none d-md-block d-lg-inline-block">
                                    Hi,  {{ auth()->user()->getRoleNames()->first() }}!
                                </div>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end">
                                <div class="dropdown-divider"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i data-feather="log-out"></i> Logout
                                    </button>
                                </form>
                            </div>
                        </li>
                    </ul>
                </div>
            </nav>
        <div class="main-content container-fluid">
