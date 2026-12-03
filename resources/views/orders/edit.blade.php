@extends('layouts.app')
@section('title', 'Редактирование заказа №'.$order->id)
@section('content')
<form method="POST" action="{{ route('orders.update', $order) }}">
    @csrf @method('PUT')
    <label class="mut">Клиент
        <select name="customer_id">@foreach($users as $u)<option value="{{ $u->id }}" @selected($u->id==$order->user_id)>{{ $u->full_name }}</option>@endforeach</select>
    </label>
    <div class="wrap"><table>
        <tr><th>Товар</th><th>Размер</th><th>Кол-во</th><th>Цена</th><th>Убрать</th></tr>
        @foreach($order->items as $i)
        <tr>
            <td>{{ $i->stockItem->product->name }}</td><td>{{ $i->stockItem->size }}</td>
            <td><input type="number" min="1" name="qty[{{ $i->id }}]" value="{{ $i->quantity }}" style="width:70px"></td>
            <td>{{ number_format($i->price, 0, ',', ' ') }} ₽</td>
            <td><input type="checkbox" name="remove[{{ $i->id }}]" value="1"></td>
        </tr>
        @endforeach
    </table></div>
    <div class="sp"><button class="btn pr">Сохранить</button><a class="btn" href="{{ route('orders.index') }}">Отмена</a></div>
</form>
@endsection
