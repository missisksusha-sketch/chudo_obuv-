@extends('layouts.app')
@section('content')
<div class="container mt-5">
    <h1>Все заказы (Админ-панель)</h1>
    <a href="{{ route('admin.products') }}" class="btn btn-primary mb-3">Управление товарами</a>

    @foreach($orders as $order)
        <div class="card mb-3">
            <div class="card-header bg-dark text-white">
                Заказ №{{ $order->id }} | Клиент: {{ $order->surname }} {{ $order->name }} ({{ $order->user->email }}) | Сумма: {{ number_format($order->total, 0, '', ' ') }} ₽
            </div>
            <div class="card-body">
                <ul>
                    @foreach($order->items as $item)
                        <li>{{ $item->product->name }} (Размер: {{ $item->size->value }}) - {{ $item->quantity }} шт. = {{ $item->sum }} ₽</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endforeach
</div>
@endsection
