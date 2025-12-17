@extends('layout') 
<!-- Наслідуємо основний макет, щоб використовувати загальну структуру сторінки -->

@section('content') 
<!-- Визначаємо вміст для секції "content" у шаблоні -->

<div class="container"> 
    <!-- Контейнер для центрування та організації вмісту сторінки -->
    <h1>Редагувати гру</h1> 
    <!-- Заголовок сторінки -->

    <form action="{{ route('admin.update', $game->id) }}" method="POST"> 
        <!-- Форма для відправлення даних про редаговану гру. Метод PUT для оновлення ресурсу -->
        @csrf 
        <!-- Токен CSRF для захисту форми -->
        @method('PUT') 
        <!-- Вказуємо HTTP-метод PUT, оскільки HTML-форми не підтримують PUT напряму -->

        <!-- Поле для назви гри -->
        <div class="mb-3"> 
            <label for="title" class="form-label">Назва</label> 
            <!-- Мітка для поля вводу -->
            <input type="text" name="title" id="title" class="form-control" value="{{ $game->title }}" required> 
            <!-- Поле для введення назви гри -->
        </div>

        <!-- Поле для опису гри -->
        <div class="mb-3"> 
            <label for="description" class="form-label">Опис</label> 
            <!-- Мітка для текстового поля -->
            <textarea name="description" id="description" class="form-control" rows="5" required>{{ $game->description }}</textarea> 
            <!-- Текстове поле для введення опису гри -->
        </div>

        <!-- Поле для ціни гри -->
        <div class="mb-3"> 
            <label for="price" class="form-label">Ціна</label> 
            <!-- Мітка для поля ціни -->
            <input type="number" name="price" id="price" class="form-control" step="0.01" value="{{ $game->price }}" required> 
            <!-- Поле для введення ціни гри з підтримкою дробових значень -->
        </div>

        <!-- Поле для розробника гри -->
        <div class="mb-3"> 
            <label for="developer" class="form-label">Розробник</label> 
            <!-- Мітка для поля розробника -->
            <input type="text" name="developer" id="developer" class="form-control" value="{{ $game->developer }}" required> 
            <!-- Поле для введення назви розробника -->
        </div>

        <!-- Поле для жанру гри -->
        <div class="mb-3"> 
            <label for="genre" class="form-label">Жанр</label> 
            <!-- Мітка для поля жанру -->
            <input type="text" name="genre" id="genre" class="form-control" value="{{ $game->genre }}" required> 
            <!-- Поле для введення жанру гри -->
        </div>

        <!-- Поле для року випуску гри -->
        <div class="mb-3"> 
            <label for="release_year" class="form-label">Рік випуску</label> 
            <!-- Мітка для поля року випуску -->
            <input type="number" name="release_year" id="release_year" class="form-control" value="{{ $game->release_year }}" required> 
            <!-- Поле для введення року випуску гри -->
        </div>

        <!-- Поле для URL іконки гри -->
        <div class="mb-3"> 
            <label for="icon_url" class="form-label">URL Іконки</label> 
            <!-- Мітка для поля URL іконки -->
            <input type="text" name="icon_url" id="icon_url" class="form-control" value="{{ $game->icon_url }}"> 
            <!-- Поле для введення URL іконки гри (не обов'язкове) -->
        </div>

        <!-- Кнопка для відправлення форми -->
        <button type="submit" class="btn btn-warning">Зберегти зміни</button> 
        <!-- Кнопка для збереження внесених змін -->
    </form>
</div>

@endsection
<!-- Завершуємо секцію "content" -->
