<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart_items;
use App\Models\Game; // Модель гри

class CartController extends Controller
{
    // Метод для відображення кошика користувача
    public function index()
    {
        // Отримуємо ID поточного користувача
        $userId = auth()->id();

        // Завантажуємо ігри в кошику користувача
        $cartItems = Cart_items::where('user_id', $userId)->get();

        // Повертаємо вид з іграми в кошику
        return view('cart', compact('cartItems'));
    }

    // Метод для додавання гри до кошика
    public function addToCart(Request $request)
    {
        // Перевірка, чи користувач автентифікований
        $userId = auth()->id();
        if (!$userId) {
            // Якщо користувач не автентифікований, перенаправляємо на сторінку входу
            return redirect()->route('login')->with('error', 'Please log in to add items to your cart.');
        }

        // Перевірка, чи гра вже в кошику
        $exists = Cart_items::where('user_id', $userId)
            ->where('game_id', $request->game_id)
            ->exists();

        if ($exists) {
            // Якщо гра вже є в кошику, повертаємо повідомлення
            return back()->with('info', 'This game is already in your cart.');
        }

        // Додавання гри до кошика
        Cart_items::create([
            'game_id' => $request->game_id,
            'user_id' => $userId,
        ]);

        // Повертаємо повідомлення про успішне додавання
        return redirect()->back()->with('success', 'Гра додана до кошика!');
    }

    // Метод для видалення гри з кошика
    public function removeFromCart($id)
    {
        // Знаходимо товар у кошику за його ID
        $cartItem = Cart_items::findOrFail($id);

        // Перевірка, чи цей товар належить поточному користувачеві
        if ($cartItem->user_id !== auth()->id()) {
            // Якщо товар не належить користувачу, повертаємо повідомлення про помилку
            return back()->with('error', 'You are not authorized to remove this item.');
        }

        // Видаляємо товар з кошика
        $cartItem->delete();

        // Повертаємо повідомлення про успішне видалення
        return back()->with('success', 'Item removed from cart.');
    }

    // Метод для відображення всіх ігор та ігор у кошику
    public function showGames_sh()
    {
        // Отримуємо ID поточного користувача
        $userId = auth()->id();

        // Отримуємо ID ігор у кошику для поточного користувача
        $gamesInCart = Cart_items::where('user_id', $userId)->pluck('game_id')->toArray();

        // Отримуємо всі ігри
        $games = Game::all();

        // Повертаємо вид з усіма іграми та іграми в кошику
        return view('games.show', compact('games', 'gamesInCart'));
    }
}