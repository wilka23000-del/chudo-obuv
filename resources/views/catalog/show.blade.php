@extends('layouts.app')
@section('title', $product->name)
@section('content')
<div class="row">
    <img src="{{ asset('images/products/'.$product->image) }}" alt="">
    <div style="flex:1;min-width:240px">
        <div class="mut">{{ $product->category }} · {{ $product->subcategory }} · {{ $product->manufacturer }}</div>
        <p>{{ $product->description }}</p>
        <p><b>Состав:</b> {{ $product->composition }}</p>
        <div class="price">{{ number_format($product->price, 0, ',', ' ') }} ₽</div>

        <b>Размеры (в наличии):</b>
        <div class="chips">
            @foreach($stock as $s)<span class="chip {{ $s->quantity < 1 ? 'off' : '' }}">{{ $s->size }}<br><small>{{ $s->quantity }} шт.</small></span>@endforeach
        </div>

        @auth
        <form class="sp" method="POST" action="{{ route('cart.add') }}">
            @csrf
            <select name="stock_item_id">
                <option value="">Размер</option>
                @foreach($stock->where('quantity', '>', 0) as $s)<option value="{{ $s->id }}">{{ $s->size }} ({{ $s->quantity }} шт.)</option>@endforeach
            </select>
            <input type="number" name="quantity" min="1" value="1" style="width:80px">
            <button class="btn pr">В корзину</button>
        </form>
        @else
        <p class="mut">Войдите, чтобы добавить товар в корзину.</p>
        @endauth
    </div>
</div>
<div class="sp"><a class="btn" href="{{ route('catalog') }}">← В каталог</a></div>
@endsection
