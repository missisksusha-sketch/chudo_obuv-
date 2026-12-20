<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        // 1. Начинаем строить запрос к базе
        $query = Product::query();

        // 2. Поиск по названию (если введен)
        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // 3. Фильтрация по категории (если выбрана)
        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }

        // 4. Сортировка по цене (по умолчанию - по возрастанию)
        $sort = $request->input('sort', 'asc');
        $query->orderBy('price', $sort);

        // Получаем отфильтрованные товары
        $products = $query->get();

        // Получаем все категории для выпадающего списка фильтра
        $categories = Category::all();

        return view('products.index', compact('products', 'categories'));

    }
        public function show($id)
        {
            // Находим товар по ID вместе с его размерами
            $product = Product::with('sizes')->findOrFail($id);

            return view('products.show', compact('product'));
        }
}
