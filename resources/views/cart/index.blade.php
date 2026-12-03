@extends('layouts.app')
@section('title', 'Корзина')
@section('content')
@if($items->isEmpty())
    <p>Корзина пуста.</p>
    <a class="btn pr" href="{{ route('catalog') }}">В каталог</a>
@else
<div class="wrap"><table>
    <tr><th>Товар</th><th>Размер</th><th>Цена</th><th>Кол-во</th><th>Сумма</th><th></th></tr>
    @foreach($items as $i)
    <tr>
        <td>{{ $i->stock->product->name }}</td>
        <td>{{ $i->stock->size }}</td>
        <td>{{ number_format($i->stock->product->price, 0, ',', ' ') }} ₽</td>
        <td>
            <form class="sp" style="margin:0" method="POST" action="{{ route('cart.update', $i->stock) }}">
                @csrf @method('PATCH')
                <input type="number" name="quantity" min="1" max="{{ $i->stock->quantity }}" value="{{ $i->qty }}" style="width:70px">
                <button class="btn">Обновить</button>
            </form>
        </td>
        <td>{{ number_format($i->qty * $i->stock->product->price, 0, ',', ' ') }} ₽</td>
        <td><form method="POST" action="{{ route('cart.destroy', $i->stock) }}">@csrf @method('DELETE')<button class="btn">Удалить</button></form></td>
    </tr>
    @endforeach
</table></div>
<h3>Итого: {{ number_format($total, 0, ',', ' ') }} ₽</h3>

<form class="sp" method="POST" action="{{ route('cart.checkout') }}">
    @csrf
    @if($users->isNotEmpty())
        <label class="mut">Клиент:
            <select name="customer_id">@foreach($users as $u)<option value="{{ $u->id }}" @selected($u->id==auth()->id())>{{ $u->full_name }}</option>@endforeach</select>
        </label>
    @endif
    <button class="btn pr">Оформить заказ</button>
    <a class="btn" href="{{ route('catalog') }}">В каталог</a>
</form>
@endif
@endsection
