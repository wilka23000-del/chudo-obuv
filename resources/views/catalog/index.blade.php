@extends('layouts.app')
@section('title', 'Каталог обуви')
@section('content')
@auth
<form class="bar" method="GET" action="{{ route('catalog') }}">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Поиск по названию, описанию, производителю">
    <select name="category"><option value="">Все категории</option>@foreach($categories as $c)<option @selected(request('category')==$c)>{{ $c }}</option>@endforeach</select>
    <select name="subcategory"><option value="">Все подкатегории</option>@foreach($subcategories as $c)<option @selected(request('subcategory')==$c)>{{ $c }}</option>@endforeach</select>
    <select name="manufacturer"><option value="">Все производители</option>@foreach($manufacturers as $c)<option @selected(request('manufacturer')==$c)>{{ $c }}</option>@endforeach</select>
    <select name="sort">
        <option value="">Без сортировки</option>
        <option value="price_asc" @selected(request('sort')=='price_asc')>Цена: по возрастанию</option>
        <option value="price_desc" @selected(request('sort')=='price_desc')>Цена: по убыванию</option>
        <option value="name" @selected(request('sort')=='name')>По названию</option>
    </select>
    <button class="btn pr">Применить</button>
    <a class="btn" href="{{ route('catalog') }}">Сбросить</a>
</form>
@else
<p class="mut">Для поиска, фильтрации и оформления заказов войдите в систему.</p>
@endauth

<div class="grid">
@forelse($products as $p)
    <div class="card {{ $p->total_stock <= 3 ? 'low' : '' }}">
        <img src="{{ asset('images/products/'.$p->image) }}" alt="">
        <h3>{{ $p->name }}</h3>
        <div class="mut">{{ $p->category }} · {{ $p->subcategory }}</div>
        <div class="price">{{ number_format($p->price, 0, ',', ' ') }} ₽</div>
        <div class="mut">Доступно: {{ $p->total_stock }} шт.</div>
        <a class="btn pr" href="{{ route('products.show', $p) }}">Подробнее</a>
    </div>
@empty
    <p>Ничего не найдено</p>
@endforelse
</div>
@endsection
