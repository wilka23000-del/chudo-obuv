<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') — Чудо Обувь</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<header>
    <img src="{{ asset('logo.png') }}" alt="Чудо Обувь">
    <h1>Чудо Обувь</h1>
    <nav>
        <a class="btn {{ request()->routeIs('catalog','products.show') ? 'on' : '' }}" href="{{ route('catalog') }}">Каталог</a>
        @auth
            <a class="btn {{ request()->routeIs('cart.*') ? 'on' : '' }}" href="{{ route('cart.index') }}">Корзина@if(session('cart')) ({{ count(session('cart')) }})@endif</a>
            @if(auth()->user()->isStaff())
                <a class="btn {{ request()->routeIs('orders.*') ? 'on' : '' }}" href="{{ route('orders.index') }}">Заказы</a>
            @endif
            <a class="btn {{ request()->routeIs('profile*') ? 'on' : '' }}" href="{{ route('profile') }}">Профиль</a>
            <span class="mut">{{ auth()->user()->last_name }} {{ auth()->user()->first_name }} · {{ auth()->user()->role_label }}</span>
            <form method="POST" action="{{ route('logout') }}">@csrf <button class="btn">Выйти</button></form>
        @else
            <a class="btn pr" href="{{ route('login') }}">Войти</a>
        @endauth
    </nav>
</header>
<main>
    <h2>@yield('title')</h2>
    @if(session('ok'))<div class="ok">{{ session('ok') }}</div>@endif
    @if($errors->any())<div class="err">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
    @yield('content')
</main>
</body>
</html>
