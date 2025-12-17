<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    // Показує форму реєстрації
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    // Обробляє запит на реєстрацію нового користувача
    public function register(Request $request)
    {
        // Валідація даних, отриманих з форми
        $validator = $this->validator($request->all());

        // Якщо валідація не пройшла, перенаправляє назад з помилками
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Створює нового користувача
        $user = $this->create($request->all());

        // Логінить нового користувача
        auth()->login($user);

        // Перенаправляє на сторінку панелі управління
        return redirect()->route('home');
    }

    // Валідує дані реєстрації
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => "Поле ім'я є обов'язковим.",
            'email.required' => 'Поле email є обов’язковим.',
            'email.email' => 'Невірний формат email.',
            'email.unique' => 'Цей email вже використовується.',
            'password.required' => 'Поле пароль є обов’язковим.',
            'password.min' => 'Пароль повинен містити щонайменше 8 символів.',
            'password.confirmed' => 'Паролі не співпадають.',
        ]);
    }
    
    // Створює нового користувача в базі даних
    protected function create(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
    }
}