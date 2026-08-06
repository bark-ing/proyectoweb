<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('title', config('app.name', 'Vexia Deluxe')) - {{ config('app.name') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <nav class="navbar navbar-expand-lg navbar-vexia navbar-dark sticky-top">
            <div class="container">
                <a class="navbar-brand brand-logo" href="{{ route('home') }}">Vexia Deluxe</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="mainNavbar">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <x-nav-link :href="route('products.index')" :active="request()->routeIs('products.index')">
                                Productos
                            </x-nav-link>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Categorías
                            </a>
                            <ul class="dropdown-menu">
                                @foreach ($navCategories as $navCategory)
                                    <li>
                                        <x-dropdown-link
                                            :href="route('categories.show', $navCategory)"
                                            :label="$navCategory->name"
                                        />
                                    </li>
                                @endforeach
                            </ul>
                        </li>
                    </ul>

                    <form class="d-flex me-3 mb-2 mb-lg-0" action="{{ route('products.index') }}" method="GET">
                        <input class="form-control form-control-sm me-2" type="search" name="search" placeholder="Buscar productos..." value="{{ request('search') }}" aria-label="Buscar">
                        <button class="btn btn-sm btn-outline-light" type="submit">Buscar</button>
                    </form>

                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('cart.index') }}">
                                Carrito
                                @if ($cartCount > 0)
                                    <span class="badge text-bg-warning rounded-pill">{{ $cartCount }}</span>
                                @endif
                            </a>
                        </li>

                        @auth
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    {{ auth()->user()->name }}
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <x-dropdown-link :href="route('profile.index')" label="Mi perfil" icon="person" />
                                    <x-dropdown-link :href="route('orders.index')" label="Mis pedidos" icon="bag" />
                                    @if (auth()->user()->is_admin)
                                        <li><hr class="dropdown-divider"></li>
                                        <x-dropdown-link :href="route('admin.reports')" label="Reportes" icon="bar-chart" />
                                    @endif
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="dropdown-item text-danger">
                                                <i class="bi bi-box-arrow-right me-1"></i> Cerrar sesión
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('login') }}">Iniciar sesión</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('register') }}">Registrarse</a>
                            </li>
                        @endauth
                    </ul>
                </div>
            </div>
        </nav>

        <main class="container py-4">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="bg-dark text-light py-4 mt-5">
            <div class="container text-center">
                <p class="mb-1 fw-semibold">Vexia Deluxe</p>
                <p class="mb-0 small text-secondary">
                    &copy; {{ date('Y') }} Vexia Deluxe - Tienda virtual de moda. Proyecto educativo Laravel.
                </p>
            </div>
        </footer>
    </body>
</html>
