<?php

namespace App\Http\Controllers;

use App\Models\cart_items;
use App\Models\Game;
use Illuminate\Http\Request;

class GameController extends Controller
{
    // Метод для відображення списку ігор з можливістю фільтрації та сортування
    public function showGames(Request $request)
    {
        // Отримуємо фільтри з запиту
        $genre = $request->input('genre');
        $developer = $request->input('developer');
        $sortByPrice = $request->input('sort_price');

        // Базовий запит до бази даних
        $query = Game::query();

        // Застосовуємо фільтри
        if ($genre) {
            $query->where('genre', $genre); // Фільтрація за жанром
        }
        if ($developer) {
            $query->where('developer', $developer); // Фільтрація за розробником
        }

        // Сортування за ціною
        if ($sortByPrice) {
            $query->orderBy('price', $sortByPrice); // Сортування за ціною
        }

        // Отримуємо всі доступні ігри після застосування фільтрів
        $games = $query->get();

        // Додайте список ігор у кошику, якщо це необхідно
        $gamesInCart = Cart_items::where('user_id', auth()->id())->pluck('game_id')->toArray();

        // Повертаємо дані у представлення
        return view('games.catalog', [
            'games' => $games,
            'gamesInCart' => $gamesInCart,
            'genres' => Game::distinct('genre')->pluck('genre'), // Унікальні жанри
            'developers' => Game::distinct('developer')->pluck('developer'), // Унікальні розробники
        ]);
    }

    // Метод для відображення конкретної гри за ID
    public function showGames_sh($id)
    {
        $userId = auth()->id();

        // Отримуємо ID ігор у кошику для поточного користувача
        $gamesInCart = Cart_items::where('user_id', $userId)->pluck('game_id')->toArray();

        // Знаходимо гру за ID
        $game = Game::findOrFail($id);

        // Отримуємо всі ігри
        $games = Game::all();

        // Повертаємо вид з іграми та іграми в кошику
        return view('games.show', compact('games', 'gamesInCart', 'game'));
    }

    // Метод для відображення нових ігор
    public function showGames_ind()
    {
        // Отримуємо 5 нових ігор, відсортованих за роком випуску
        $NewGames = Game::orderBy('release_year', 'desc')->take(5)->get();
    
        $userId = auth()->id();
    
        // Отримуємо всі ідентифікатори ігор у кошику поточного користувача
        $gamesInCart = Cart_items::where('user_id', $userId)->pluck('game_id')->toArray();
    
        $game = Game::all();
        // Передаємо список нових ігор і додаткові дані у вигляд
        return view('games.index', compact('NewGames', 'gamesInCart', 'game'));
    }
    

    // Метод для відображення всіх ігор (можливо, для пошуку)
    public function showGames_search()
    {
        $userId = auth()->id();

        // Отримуємо всі ідентифікатори ігор у кошику поточного користувача
        $gamesInCart = Cart_items::where('user_id', $userId)->pluck('game_id')->toArray();

        // Передаємо список ігор і додаткові дані у вигляд
        $games = Game::all();
        return view('games.search', compact('games', 'gamesInCart'));
    }

    // Метод для пошуку ігор за запитом
    public function search(Request $request)
    {
        $query = $request->input('query');

        $userId = auth()->id();

        // Пошук у назві та описі ігор
        $games = Game::where('title', 'like', "%$query%")
            ->orWhere('description', 'like', "%$query%")
            ->get();

        // Передача результатів до представлення
        $gamesInCart = Cart_items::where('user_id', $userId)->pluck('game_id')->toArray();

        return view('games.search', compact('games', 'gamesInCart', 'query'));
    }

    // Метод для отримання пропозицій ігор на основі запиту
    public function suggestions(Request $request)
    {
        $query = $request->input('query');
        
        // Якщо запит порожній, повертаємо порожній масив
        if (!$query) {
            return response()->json([]);
        }

        // Пошук ігор за назвою
        $games = Game::where('title', 'LIKE', '%' . $query . '%')
            ->limit(10)
            ->pluck('title'); // Повертаємо лише назви ігор

        return response()->json($games);
    }
}