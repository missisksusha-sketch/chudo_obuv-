@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1 class="mb-4">Мои заказы</h1>

    @if($orders->isEmpty())
        <div class="alert alert-info">У вас пока нет заказов. <a href="{{ route('home') }}">Перейти в каталог</a></div>
    @else
        @foreach($orders as $order)
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><strong>Заказ №{{ $order->id }}</strong> от {{ $order->created_at->format('d.m.Y H:i') }}</span>
                    <span class="badge bg-success fs-6">Итого: {{ number_format($order->total, 0, '', ' ') }} ₽</span>
                </div>
                <div class="card-body">
                    <p><strong>ФИО:</strong> {{ $order->surname }} {{ $order->name }} {{ $order->patronymic }}</p>
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Товар</th>
                                <th>Размер</th>
                                <th>Цена</th>
                                <th>Кол-во</th>
                                <th>Сумма</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td>{{ $item->product->name }}</td>
                                    <td>{{ $item->size->value }}</td>
                                    <td>{{ number_format($item->price, 0, '', ' ') }} ₽</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>{{ number_format($item->sum, 0, '', ' ') }} ₽</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach
    @endif
</div>
@endsection
