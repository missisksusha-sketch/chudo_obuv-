<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
    {
        // Получаем заказы текущего пользователя вместе с их позициями и товарами
        $orders = Auth::user()->orders()->with('items.product', 'items.size')->orderBy('created_at', 'desc')->get();

        return view('profile.index', compact('orders'));
    }
}
