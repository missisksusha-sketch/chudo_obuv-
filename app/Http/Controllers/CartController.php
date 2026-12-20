<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // Показать корзину
    public function index()
    {
        // Получаем товары корзины текущего пользователя
        $cartItems = CartItem::with(['product', 'size'])->where('user_id', Auth::id())->get();

        // Считаем итоговую сумму
        $total = 0;
        foreach ($cartItems as $item) {
            $total += $item->product->price * $item->quantity;
        }

        return view('cart.index', compact('cartItems', 'total'));
    }

    // Добавить в корзину
    public function add(Request $request, $id)
    {
        // Валидация данных
        $request->validate([
            'size_id' => 'required|exists:sizes,id',
            'quantity' => 'required|integer|min:1'
        ]);

        // Проверяем, есть ли уже такой товар с таким размером в корзине
        $cartItem = CartItem::where('user_id', Auth::id())
                            ->where('product_id', $id)
                            ->where('size_id', $request->size_id)
                            ->first();

        if ($cartItem) {
            // Если есть, просто прибавляем количество
            $cartItem->quantity += $request->quantity;
            $cartItem->save();
        } else {
            // Если нет, создаем новую запись
            CartItem::create([
                'user_id' => Auth::id(),
                'product_id' => $id,
                'size_id' => $request->size_id,
                'quantity' => $request->quantity,
            ]);
        }

        return redirect()->back()->with('success', 'Товар добавлен в корзину!');
    }

    // Обновить количество
    public function update(Request $request, $id)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);

        $cartItem = CartItem::where('user_id', Auth::id())->findOrFail($id);
        $cartItem->quantity = $request->quantity;
        $cartItem->save();

        return redirect()->route('cart.index')->with('success', 'Количество обновлено!');
    }

    // Удалить позицию
    public function remove($id)
    {
        $cartItem = CartItem::where('user_id', Auth::id())->findOrFail($id);
        $cartItem->delete();

        return redirect()->route('cart.index')->with('success', 'Товар удален из корзины!');
    }

    // Очистить всю корзину
    public function clear()
    {
        CartItem::where('user_id', Auth::id())->delete();
        return redirect()->route('cart.index')->with('success', 'Корзина очищена!');
    }
        public function checkout()
        {
            $userId = Auth::id();
            $cartItems = CartItem::with('product')->where('user_id', $userId)->get();

            // Если корзина пуста, не даем оформить
            if ($cartItems->isEmpty()) {
                return redirect()->back()->with('error', 'Корзина пуста!');
            }

            // Считаем итоговую сумму
            $total = 0;
            foreach ($cartItems as $item) {
                $total += $item->product->price * $item->quantity;
            }

            // Получаем данные пользователя для чека
            $user = Auth::user();

            // Создаем заказ
            $order = \App\Models\Order::create([
                'user_id' => $userId,
                'surname' => $user->surname,
                'name' => $user->name,
                'patronymic' => $user->patronymic,
                'total' => $total,
            ]);

            // Переносим товары из корзины в позиции заказа
            foreach ($cartItems as $item) {
                \App\Models\OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'size_id' => $item->size_id,
                    'price' => $item->product->price,
                    'quantity' => $item->quantity,
                    'sum' => $item->product->price * $item->quantity,
                ]);
            }

            // Очищаем корзину
            CartItem::where('user_id', $userId)->delete();

            // Перенаправляем в личный кабинет (пока на главную)
            return redirect()->route('home')->with('success', 'Заказ успешно оформлен!');
        }
}
