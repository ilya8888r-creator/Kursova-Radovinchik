@extends('layout') 
<!-- Наслідуємо основний макет, щоб використовувати загальну структуру сторінки -->

@section('content') 
<!-- Визначаємо вміст для секції "content" у шаблоні -->

<h2>Авторизація</h2> 
<!-- Заголовок сторінки авторизації -->

<form method="POST" action="{{ route('login') }}"> 
    <!-- Форма для авторизації користувача -->
    @csrf 
    <!-- Токен CSRF для захисту форми -->

    <div>
        <!-- Поле для введення email -->
        <label for="email">Email</label> 
        <!-- Мітка для поля email -->
        <input id="email" type="email" name="email" required autofocus> 
        <!-- Поле для введення email користувача, з автозосередженням -->
    </div>

    <div>
        <!-- Поле для введення пароля -->
        <label for="password">Пароль</label> 
        <!-- Мітка для поля пароля -->
        <input id="password" type="password" name="password" required> 
        <!-- Поле для введення пароля -->
    </div>

    @error('email') 
    <!-- Відображення помилки, якщо є помилка в полі email -->
    <div class="error">{{ $message }}</div> 
    <!-- Блок для відображення повідомлення про помилку -->
    @enderror

    <button type="submit" class="auth1">Вхід</button> 
    <!-- Кнопка для відправлення форми авторизації -->
</form>

<p>Немає акаунту? <a href="{{ route('register') }}" class="">Зареєструватися</a></p> 
<!-- Посилання на сторінку реєстрації -->

@endsection 
<!-- Завершуємо секцію "content" -->
