@extends('layouts.app')
@section('title', 'Профиль')
@section('content')
<div class="row">
    <form class="f" method="POST" action="{{ route('profile.update') }}">
        @csrf @method('PUT')
        <label>Фамилия <input name="last_name" value="{{ old('last_name', auth()->user()->last_name) }}"></label>
        <label>Имя <input name="first_name" value="{{ old('first_name', auth()->user()->first_name) }}"></label>
        <label>Отчество <input name="middle_name" value="{{ old('middle_name', auth()->user()->middle_name) }}"></label>
        <label>Логин <input value="{{ auth()->user()->login }}" disabled></label>
        <button class="btn pr">Сохранить данные</button>
    </form>
    <form class="f" method="POST" action="{{ route('profile.password') }}">
        @csrf @method('PUT')
        <label>Текущий пароль <input type="password" name="current"></label>
        <label>Новый пароль <input type="password" name="new"></label>
        <button class="btn pr">Изменить пароль</button>
    </form>
</div>

<h2 style="margin-top:28px">История заказов</h2>
@if($orders->isEmpty())
    <p>Заказов пока нет.</p>
@else
<div class="wrap"><table>
    <tr><th>№</th><th>Дата</th><th>Сумма</th><th></th></tr>
    @foreach($orders as $o)
    <tr><td>{{ $o->id }}</td><td>{{ $o->ordered_at->format('d.m.Y') }}</td><td>{{ number_format($o->total, 0, ',', ' ') }} ₽</td>
        <td><a class="btn" href="{{ route('orders.show', $o) }}">Состав</a></td></tr>
    @endforeach
</table></div>
@endif
@endsection
