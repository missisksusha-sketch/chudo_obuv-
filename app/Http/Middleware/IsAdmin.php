<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        // Если пользователь не админ — выкидываем его на главную с ошибкой
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/')->with('error', 'У вас нет прав администратора!');
        }

        return $next($request);
    }
}
