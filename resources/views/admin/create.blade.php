@extends('layouts.app')
@section('content')
<div class="container mt-5">
    <h1>Добавить товар</h1>
    <form action="{{ route('admin.products.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Название</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Категория</label>
            <select name="category_id" class="form-select" required>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Производитель</label>
            <select name="manufacturer_id" class="form-select" required>
                @foreach($manufacturers as $man)
                    <option value="{{ $man->id }}">{{ $man->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Цена</label>
            <input type="number" name="price" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Количество</label>
            <input type="number" name="quantity" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Описание</label>
            <textarea name="description" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label>Состав</label>
            <input type="text" name="composition" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Сохранить</button>
    </form>
</div>
@endsection
