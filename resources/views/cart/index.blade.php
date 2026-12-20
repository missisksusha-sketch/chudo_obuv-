@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1 class="mb-4">Ваша корзина</h1>

    <!-- Сообщения об успехе -->
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(count($cartItems) > 0)
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>Товар</th>
                    <th>Размер</th>
                    <th>Цена за ед.</th>
                    <th>Количество</th>
                    <th>Сумма</th>
                    <th>Действие</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cartItems as $item)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <img src="{{ asset($item->product->image) }}" style="height: 50px; margin-right: 15px;">
                                {{ $item->product->name }}
                            </div>
                        </td>
                        <td>{{ $item->size->value }}</td>
                        <td>{{ number_format($item->product->price, 0, '', ' ') }} ₽</td>
                        <td>
                            <!-- Форма для изменения количества -->
                            <form action="{{ route('cart.update', $item->id) }}" method="POST" class="d-flex align-items-center">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->quantity }}" class="form-control me-2" style="width: 80px;">
                                <button type="submit" class="btn btn-sm btn-outline-primary">Обн.</button>
                            </form>
                        </td>
                        <td>{{ number_format($item->product->price * $item->quantity, 0, '', ' ') }} ₽</td>
                        <td>
                            <!-- Форма для удаления -->
                            <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Удалить</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="d-flex justify-content-between align-items-center mt-4">
            <h3>Итого: {{ number_format($total, 0, '', ' ') }} ₽</h3>
            <div>
                <!-- Очистка корзины -->
                <form action="{{ route('cart.clear') }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger">Отказаться от заказа</button>
                </form>
                <form action="{{ route('cart.checkout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-success btn-lg ms-2">Оформить заказ</button>
                </form>
            </div>
        </div>
    @else
        <div class="alert alert-info">Ваша корзина пуста. <a href="{{ route('home') }}">Перейти в каталог</a></div>
    @endif
</div>
@endsection
