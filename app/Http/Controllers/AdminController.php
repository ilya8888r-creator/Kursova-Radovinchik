<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Відображає список усіх ігор
    public function index()
    {
        $games = Game::all();
        return view('admin.index', compact('games'));
    }

    // Показує форму для створення нової гри
    public function create()
    {
        return view('admin.create');
    }

    // Зберігає нову гру в базі даних
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'developer' => 'required|string|max:255',
            'genre' => 'required|string|max:255',
            'release_year' => 'required|integer',
        ]);

        Game::create($request->all()); // Створюємо нову гру з вхідних даних

        return redirect()->route('admin.index')->with('success', 'Гру успішно додано!');
    }

    // Показує форму для редагування існуючої гри
    public function edit($id)
    {
        $game = Game::findOrFail($id); // Знаходимо гру за ID або генеруємо помилку 404
        return view('admin.edit', compact('game'));
    }

    // Оновлює дані гри в базі даних
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'developer' => 'required|string|max:255',
            'genre' => 'required|string|max:255',
            'release_year' => 'required|integer',
        ]);

        $game = Game::findOrFail($id); // Знаходимо гру за ID або генеруємо помилку 404
        $game->update($request->all()); // Оновлюємо дані гри з вхідних даних

        return redirect()->route('admin.index')->with('success', 'Дані гри успішно оновлено!'); // Перенаправляємо з повідомленням про успіх
    }

    // Видаляє гру з бази даних
    public function destroy($id)
    {
        $game = Game::findOrFail($id); // Знаходимо гру за ID або генеруємо помилку 404
        $game->delete(); // Видаляємо гру

        return redirect()->route('admin.index')->with('success', 'Гру успішно видалено!'); // Перенаправляємо з повідомленням про успіх
    }
}