@extends('layouts.app')
@section('title', 'Заказы')
@section('content')
<div class="sp" style="margin:0 0 12px"><a class="btn pr" href="{{ route('catalog') }}">Добавить заказ</a></div>
<div class="wrap"><table>
    <tr><th>№</th><th>Дата заказа</th><th>ФИО клиента</th><th>Сумма</th><th></th></tr>
    @foreach($orders as $o)
    <tr>
        <td>{{ $o->id }}</td>
        <td>{{ $o->ordered_at->format('d.m.Y') }}</td>
        <td>{{ $o->customer_name }}</td>
        <td>{{ number_format($o->total, 0, ',', ' ') }} ₽</td>
        <td><div class="sp" style="margin:0">
            <a class="btn" href="{{ route('orders.show', $o) }}">Состав</a>
            @if(auth()->user()->isAdmin())<a class="btn" href="{{ route('orders.edit', $o) }}">Редактировать</a>@endif
            <form method="POST" action="{{ route('orders.destroy', $o) }}" onsubmit="return confirm('Удалить заказ №{{ $o->id }}?')">@csrf @method('DELETE')<button class="btn">Удалить</button></form>
        </div></td>
    </tr>
    @endforeach
</table></div>
@endsection
