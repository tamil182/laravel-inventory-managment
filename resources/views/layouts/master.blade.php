<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Inventory System')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .nav-link { cursor: pointer; }
    </style>
</head>
<body>

{{-- Navbar --}}
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="">Inventory System</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">

                {{-- Common links for all users --}}
                <li class="nav-item"><a class="nav-link" href="{{ route('invent.about') }}">About Us</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('invent.contact') }}">Contact</a></li>

                {{-- Role-based Nav --}}
                @if(session()->has('loginId'))
                    {{-- USER Navbar --}}
                    @if(session('role') == 'user')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('invent.dashboard') }}">Dashboard</a>
                        </li>

                        {{-- Cart Button for Users --}}
                        <li class="nav-item ms-2">
                            <a href="{{ route('cart.show') }}" class="btn btn-light position-relative">
                                <i class="bi bi-cart3"></i> Cart
                                @php $cartCount = session('cart') ? count(session('cart')) : 0; @endphp
                                @if($cartCount > 0)
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                        {{ $cartCount }}
                                    </span>
                                @endif
                            </a>
                        </li>
                    @endif

                    {{-- ADMIN Navbar --}}
                    @if(session('role') == 'admin')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('invent.dashboard') }}">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.orders') }}">
                                <i class="bi bi-bag-check"></i> Orders
                                @if(isset($newOrdersCount) && $newOrdersCount > 0)
                                    <span class="badge bg-danger">{{ $newOrdersCount }}</span>
                                @endif
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.contact.messages') }}">
                                <i class="bi bi-envelope-fill"></i> Messages
                                @if(isset($unreadCount) && $unreadCount > 0)
                                    <span class="badge bg-danger">{{ $unreadCount }}</span>
                                @endif
                            </a>
                        </li>
                    @endif

                    {{-- Logout --}}
                    <li class="nav-item ms-3">
                        <form action="{{ route('invent.logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-sm nav-link border-0 bg-transparent">
                                Logout
                            </button>
                        </form>
                    </li>
                @endif
            </ul>
        </div>
    </div>
</nav>

{{-- Page Content --}}
@yield('content')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
