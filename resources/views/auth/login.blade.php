@extends('layouts.app')
@section('title', 'Авторизация')
@section('content')
<form class="f" method="POST" action="{{ url('/login') }}">
    @csrf
    <label>Логин, телефон или e-mail <input name="login" value="{{ old('login') }}" autofocus></label>
    <label>Пароль <input type="password" name="password"></label>
    <div class="sp">
        <button class="btn pr">Войти</button>
        <a class="btn" href="{{ route('catalog') }}">Продолжить как гость</a>
    </div>
    <div class="mut">Пароль по умолчанию для всех пользователей: 123456</div>
</form>

<p class="mut">Если забыли пароль, обратитесь к администратору магазина.</p>
@endsection
