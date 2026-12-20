@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="my-4 text-center">Каталог обуви</h1>

    <!-- Панель фильтров и поиска -->
    <div class="card mb-4 bg-light">
        <div class="card-body">
            <form action="{{ route('home') }}" method="GET" class="row g-3 align-items-end">
                <!-- Поиск -->
                <div class="col-md-4">
                    <label class="form-label">Поиск по названию</label>
                    <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Например, Air Max">
                </div>

                <!-- Категория -->
                <div class="col-md-3">
                    <label class="form-label">Категория</label>
                    <select name="category" class="form-select">
                        <option value="">Все категории</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Сортировка -->
                <div class="col-md-3">
                    <label class="form-label">Сортировка по цене</label>
                    <select name="sort" class="form-select">
                        <option value="asc" {{ request('sort') == 'asc' ? 'selected' : '' }}>Сначала дешевле</option>
                        <option value="desc" {{ request('sort') == 'desc' ? 'selected' : '' }}>Сначала дороже</option>
                    </select>
                </div>

                <!-- Кнопки -->
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Применить</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Сетка товаров -->
    <div class="row">
        @foreach($products as $product)
            <div class="col-md-12 mb-3">
                <div class="card">
                    <div class="row g-0">
                        <!-- Картинка -->
                        <div class="col-md-3 d-flex align-items-center justify-content-center p-2">
                            <img src="{{ asset($product->image) }}" class="img-fluid rounded-start" alt="{{ $product->name }}" style="max-height: 150px;">
                        </div>

                        <!-- Информация -->
                        <div class="col-md-6">
                            <div class="card-body">
                                <!-- Ссылка на страницу товара -->
                                <h5 class="card-title">
                                    <a href="{{ route('product.show', $product->id) }}" class="text-decoration-none text-dark">
                                        {{ $product->manufacturer->name }} | {{ $product->name }}
                                    </a>
                                </h5>
                                <p class="card-text mb-1">Категория: {{ $product->category->name }}</p>
                                <p class="card-text mb-1">Количество: {{ $product->quantity }}</p>
                                <p class="card-text mb-1">Состав: {{ $product->composition }}</p>
                            </div>
                        </div>

                        <!-- Цена -->
                        <div class="col-md-3 d-flex align-items-center justify-content-end p-4">
                            <h4 class="text-end">{{ number_format($product->price, 0, '', ' ') }} ₽</h4>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
