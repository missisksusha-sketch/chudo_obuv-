<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Чудо Обувь</title>
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body style="background-color: #f8f9fa;">
    <div id="app">
        @if(session('success'))
            <div class="alert alert-success text-center m-0">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger text-center m-0">{{ session('error') }}</div>
        @endif

        <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
            <div class="container">
                <!-- ТУТ ТЕПЕРЬ ЛОГОТИП ВМЕСТО ТЕКСТА -->
                <a class="navbar-brand" href="{{ url('/') }}">
                    <img src="{{ asset('images/logo.png') }}" alt="Чудо Обувь" style="height: 50px; max-width: 200px; object-fit: contain;">
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto">
                    </ul>

                    <ul class="navbar-nav ms-auto">
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">Вход</a>
                                </li>
                            @endif
                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">Регистрация</a>
                                </li>
                            @endif
                        @else
                            <!-- Ссылка на корзину -->
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('cart.index') }}">🛒 Корзина</a>
                            </li>
                            <!-- Ссылка на личный кабинет -->
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('profile.index') }}">Мои заказы</a>
                            </li>

                            <!-- Проверка на Админа -->
                            @if(Auth::user()->role === 'admin')
                                <li class="nav-item">
                                    <a class="nav-link text-danger fw-bold" href="{{ route('admin.orders') }}">Админ-панель</a>
                                </li>
                            @endif

                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }}
                                </a>
                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        Выйти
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
        </nav>

        <main class="py-4" style="background-color: #D2F6E7; min-height: 80vh;">
            @yield('content')
        </main>
    </div>
</body>
</html>
