@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row">
        <!-- Блок с картинкой -->
        <div class="col-md-5">
            <img src="{{ asset($product->image) }}" class="img-fluid rounded border" alt="{{ $product->name }}">
        </div>

        <!-- Блок с информацией -->
        <div class="col-md-7">
            <h2>{{ $product->manufacturer->name }} | {{ $product->name }}</h2>
            <h3 class="text-success my-3">{{ number_format($product->price, 0, '', ' ') }} ₽</h3>

            <p><strong>Категория:</strong> {{ $product->category->name }}</p>
            <p><strong>Состав:</strong> {{ $product->composition }}</p>
            <p><strong>Описание:</strong> {{ $product->description }}</p>
            <p><strong>Доступно на складе:</strong> {{ $product->quantity }} шт.</p>

            <hr>

            <!-- Форма добавления в корзину (пока без логики) -->
            <form action="{{ route('cart.add', $product->id) }}" method="POST"> method="POST">
                @csrf
                <div class="row align-items-end">
                    <div class="col-md-4 mb-3">
                        <label for="size" class="form-label">Выберите размер</label>
                        <select name="size_id" id="size" class="form-select" required>
                            <option value="">-- Размер --</option>
                            @foreach($product->sizes as $size)
                                <option value="{{ $size->id }}">{{ $size->value }} (в наличии: {{ $size->pivot->quantity }} шт.)</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="quantity" class="form-label">Количество</label>
                        <input type="number" name="quantity" id="quantity" class="form-control" value="1" min="1" required>
                    </div>
                    <div class="col-md-5 mb-3">
                        <button type="submit" class="btn btn-success w-100">Добавить в корзину</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
