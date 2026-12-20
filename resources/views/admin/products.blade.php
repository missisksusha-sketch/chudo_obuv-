@extends('layouts.app')
@section('content')
<div class="container mt-5">
    <h1>Управление товарами</h1>
    <a href="{{ route('admin.orders') }}" class="btn btn-secondary mb-3">К заказам</a>
    <a href="{{ route('admin.products.create') }}" class="btn btn-success mb-3">Добавить товар</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th><th>Название</th><th>Цена</th><th>Кол-во</th><th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->price }} ₽</td>
                    <td>{{ $product->quantity }}</td>
                    <td>
                        <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Удалить товар?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Удалить</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
