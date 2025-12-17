<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Показати форму для входу
    public function showLoginForm()
    {
        return view('auth.login'); // Повертаємо вигляд форми входу
    }

    // Обробка запиту на вхід
    public function login(Request $request)
    {
        // Отримуємо облікові дані (електронну пошту та пароль) з запиту
        $credentials = $request->only('email', 'password');

        // Спробувати аутентифікувати користувача з наданими обліковими даними
        if (Auth::attempt($credentials)) {
            // Якщо аутентифікація успішна, перенаправляємо на сторінку 'dashboard'
            return redirect()->intended('dashboard');
        }

        // Аутентифікація не вдалася
        return back()->withErrors([
            'email' => 'Невірний логін або пароль', // Повертаємо помилку, якщо логін або пароль невірні
        ]);
    }

    // Вихід з системи
    public function logout(Request $request)
    {
        Auth::logout(); // Виходимо з системи
        return redirect('/'); // Перенаправляємо на головну сторінку
    }
}