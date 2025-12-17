@extends('layout') 
<!-- Наслідуємо основний макет, щоб використовувати загальну структуру сторінки -->

@section('content') 
<!-- Визначаємо вміст для секції "content" у шаблоні -->

<h2>Реєстрація</h2> 
<!-- Заголовок сторінки реєстрації -->

<form method="POST" action="{{ route('register') }}"> 
    <!-- Форма для реєстрації користувача -->
    @csrf 
    <!-- Токен CSRF для захисту форми -->

    <div>
        <!-- Поле для введення імені -->
        <label for="name">Ім'я</label> 
        <!-- Мітка для поля імені -->
        <input id="name" type="text" name="name" required autofocus> 
        <!-- Поле для введення імені користувача з автозосередженням -->
    </div>

    <div>
        <!-- Поле для введення email -->
        <label for="email">Email</label> 
        <!-- Мітка для поля email -->
        <input id="email" type="email" name="email" required> 
        <!-- Поле для введення email користувача -->
    </div>

    <div>
        <!-- Поле для введення пароля -->
        <label for="password">Пароль</label> 
        <!-- Мітка для поля пароля -->
        <input id="password" type="password" name="password" required> 
        <!-- Поле для введення пароля -->
    </div>

    <div>
        <!-- Поле для підтвердження пароля -->
        <label for="password-confirm">Підтвердіть пароль</label> 
        <!-- Мітка для поля підтвердження пароля -->
        <input id="password-confirm" type="password" name="password_confirmation" required> 
        <!-- Поле для повторного введення пароля -->
    </div>

    @if ($errors->any()) 
    <!-- Перевіряємо, чи є помилки валідації -->
    <div>
        <!-- Блок для відображення списку помилок -->
        <ul>
            @foreach ($errors->all() as $error) 
            <!-- Проходимся по всіх помилках -->
                <li>{{ $error }}</li> 
                <!-- Відображаємо кожну помилку -->
            @endforeach
        </ul>
    </div>
    @endif

    <button type="submit" class="auth1">Реєстрація</button> 
    <!-- Кнопка для відправлення форми реєстрації -->
</form>

@endsection 
<!-- Завершуємо секцію "content" -->
