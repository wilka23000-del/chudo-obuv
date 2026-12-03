@extends('layouts.app')
@section('title', 'Заказ №'.$order->id)
@section('content')
<p>Дата: {{ $order->ordered_at->format('d.m.Y') }}<br>Клиент: {{ $order->customer_name }}</p>
<div class="wrap"><table>
    <tr><th>Товар</th><th>Размер</th><th>Кол-во</th><th>Цена</th><th>Сумма</th></tr>
    @foreach($order->items as $i)
    <tr>
        <td>{{ $i->stockItem->product->name }}</td><td>{{ $i->stockItem->size }}</td><td>{{ $i->quantity }}</td>
        <td>{{ number_format($i->price, 0, ',', ' ') }} ₽</td><td>{{ number_format($i->quantity * $i->price, 0, ',', ' ') }} ₽</td>
    </tr>
    @endforeach
</table></div>
<h3>Итого: {{ number_format($order->total, 0, ',', ' ') }} ₽</h3>
<a class="btn" href="{{ url()->previous() }}">← Назад</a>
@endsection
