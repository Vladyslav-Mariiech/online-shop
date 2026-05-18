<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'MyWebSite') }}</title>

    <!-- Fonts -->
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">

</head>
<body>
    <div id="app">
        <nav class="navigation">
            <div class="container">
                <a class="navigation-logo" href="{{ route('admin.index') }}">
                    {{ config('app.name', 'MyWebSite') }}
                </a>
                <div class="navigation-list">
                    <!-- Left Side Of Navbar -->
                    <ul class="navigation-leftSide">
                        <li><a href="{{ route('admin.categories.index')  }}">Categories</a></li>
                        <li><a href="{{ route('admin.products.index') }}">Products</a></li>
                        <li><a href="{{ route('admin.orders.index') }}">Orders</a></li>
                        <li><a href="">About</a></li>
                        <li><a href="">Contacts</a></li>
                    </ul>
                    <!-- Right Side Of Navbar -->
                    <ul class="navigation-rightSide">
                        <!-- Authentication Links -->
                        @guest
                        @else
                            <li class="nav-item">
                                <span class="nav-link">{{ Auth::user()->name }}</span>
                            </li>
                            <li class="nav-item">
                                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="nav-link btn btn-link">
                                        {{ __('Logout') }}
                                    </button>
                                </form>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>
        <main class="py-4">
            @yield('content')
        </main>
    </div>
</body>
</html>
