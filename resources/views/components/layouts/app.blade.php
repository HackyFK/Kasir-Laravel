<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Scripts -->
    <!-- Latest compiled and minified CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Latest compiled JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>
    <div id="app">
        {{-- <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    {{ config('app.name', 'Laravel') }}
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">

                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        <!-- Authentication Links -->
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav> --}}
        {{-- Pake Nav --}}

        {{-- <main class="py-4">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <a href="{{ route('home') }}" wire:navigate class="btn {{ request()->routeIs('home') ? 'btn-primary' : 'btn-outline-primary'}}">
                            Beranda
                        </a>
                        @if(Auth::user()->role=='admin')
                        <a href="{{ route('user') }}" wire:navigate class="btn {{ request()->routeIs('user') ? 'btn-primary' : 'btn-outline-primary'}}">
                            Pengguna
                        </a>

                        <a href="{{ route('produk') }}" wire:navigate class="btn {{ request()->routeIs('produk') ? 'btn-primary' : 'btn-outline-primary'}}">
                            Produk
                        </a>
                        @endif
                        <a href="{{ route('transaksi') }}" wire:navigate class="btn {{ request()->routeIs('transaksi') ? 'btn-primary' : 'btn-outline-primary'}}">
                            Transaksi
                        </a>

                        <a href="{{ route('laporan') }}" wire:navigate class="btn {{ request()->routeIs('laporan') ? 'btn-primary' : 'btn-outline-primary'}}">
                            Laporan
                        </a>

                    </div>
                </div>
            </div>
            {{ $slot }}
        </main> --}}



        <div class="d-flex">
    <!-- Sidebar -->
    <div class="sidebar d-flex flex-column p-3 bg-light border-end" style="width: 220px; height: 100vh;">
        <h4 class="text-center mb-4 border-bottom pb-3">{{ config('app.name', 'Laravel') }}</h4>

        <a href="{{ route('home') }}" class="mb-2 {{ request()->routeIs('home') ? 'active bg-success text-white' : 'text-dark' }} p-2 rounded text-decoration-none">
            <i class="fas fa-home me-2"></i> Beranda
        </a>

        @if(Auth::user() && Auth::user()->role == 'admin')
            <a href="{{ route('user') }}" class="mb-2 {{ request()->routeIs('user') ? 'active bg-success text-white' : 'text-dark' }} p-2 rounded text-decoration-none">
                <i class="fas fa-users me-2"></i> Pengguna
            </a>
        @endif
            <a href="{{ route('produk') }}" class="mb-2 {{ request()->routeIs('produk') ? 'active bg-success text-white' : 'text-dark' }} p-2 rounded text-decoration-none">
                <i class="fas fa-boxes me-2"></i> Produk
            </a>


        <a href="{{ route('transaksi') }}" class="mb-2 {{ request()->routeIs('transaksi') ? 'active bg-success text-white' : 'text-dark' }} p-2 rounded text-decoration-none">
            <i class="fas fa-cash-register me-2"></i> Transaksi
        </a>

        <a href="{{ route('laporan') }}" class="mb-2 {{ request()->routeIs('laporan') ? 'active bg-success text-white' : 'text-dark' }} p-2 rounded text-decoration-none">
            <i class="fas fa-file-alt me-2"></i> Laporan
        </a>

        <div class="mt-auto">
            <a href="{{ route('logout') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
               class="text-danger p-2 rounded text-decoration-none d-block">
                <i class="fas fa-sign-out-alt me-2"></i> Logout
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-grow-1 p-4">
        {{ $slot }}
    </div>
</div>



    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
