<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use App\Models\Manufacturer;
use App\Models\Size;

class AdminController extends Controller
{
    // Список ВСЕХ заказов для админа
    public function orders()
    {
        $orders = Order::with('items.product', 'items.size', 'user')->orderBy('created_at', 'desc')->get();
        return view('admin.orders', compact('orders'));
    }

    // Список товаров (для управления)
    public function products()
    {
        $products = Product::with('category', 'manufacturer')->get();
        return view('admin.products', compact('products'));
    }

    // Форма добавления товара
    public function create()
    {
        $categories = Category::all();
        $manufacturers = Manufacturer::all();
        return view('admin.create', compact('categories', 'manufacturers'));
    }

    // Сохранение товара
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'manufacturer_id' => 'required|exists:manufacturers,id',
            'price' => 'required|numeric',
            'quantity' => 'required|integer',
        ]);

        Product::create([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'manufacturer_id' => $request->manufacturer_id,
            'price' => $request->price,
            'quantity' => $request->quantity,
            'description' => $request->description,
            'composition' => $request->composition,
            'image' => 'images/picture.png', // Заглушка по умолчанию
        ]);

        return redirect()->route('admin.products')->with('success', 'Товар добавлен!');
    }

    // Удаление товара
    public function destroy($id)
    {
        Product::findOrFail($id)->delete();
        return redirect()->route('admin.products')->with('success', 'Товар удален!');
    }
}
