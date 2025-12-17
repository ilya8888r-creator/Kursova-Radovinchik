@extends('layout')
<!-- Наслідуємо основний макет, щоб використовувати загальну структуру сторінки -->

<!-- Початок секції контенту -->
@section('content')
<div class="container"> <!-- Контейнер для оформлення вмісту -->
    <h1>Додати нову гру</h1> <!-- Заголовок сторінки -->

    <!-- Форма для додавання нової гри -->
    <form action="{{ route('admin.store') }}" method="POST">
        @csrf <!-- Додаємо токен CSRF для захисту від атак -->

        <!-- Блок для введення назви гри -->
        <div class="mb-3">
            <label for="title" class="form-label">Назва</label> <!-- Підпис для поля -->
            <input type="text" name="title" id="title" class="form-control" required> <!-- Поле введення назви -->
        </div>

        <!-- Блок для введення опису гри -->
        <div class="mb-3">
            <label for="description" class="form-label">Опис</label> <!-- Підпис для поля -->
            <textarea name="description" id="description" class="form-control" rows="5" required></textarea> <!-- Поле для введення опису -->
        </div>

        <!-- Блок для введення ціни гри -->
        <div class="mb-3">
            <label for="price" class="form-label">Ціна</label> <!-- Підпис для поля -->
            <input type="number" name="price" id="price" class="form-control" step="0.01" required> <!-- Поле для введення ціни -->
        </div>

        <!-- Блок для введення розробника гри -->
        <div class="mb-3">
            <label for="developer" class="form-label">Розробник</label> <!-- Підпис для поля -->
            <input type="text" name="developer" id="developer" class="form-control" required> <!-- Поле для введення розробника -->
        </div>

        <!-- Блок для введення жанру гри -->
        <div class="mb-3">
            <label for="genre" class="form-label">Жанр</label> <!-- Підпис для поля -->
            <input type="text" name="genre" id="genre" class="form-control" required> <!-- Поле для введення жанру -->
        </div>

        <!-- Блок для введення року випуску гри -->
        <div class="mb-3">
            <label for="release_year" class="form-label">Рік випуску</label> <!-- Підпис для поля -->
            <input type="number" name="release_year" id="release_year" class="form-control" required> <!-- Поле для введення року випуску -->
        </div>

        <!-- Блок для введення URL іконки гри -->
        <div class="mb-3">
            <label for="icon_url" class="form-label">URL Іконки</label> <!-- Підпис для поля -->
            <input type="text" name="icon_url" id="icon_url" class="form-control"> <!-- Поле для введення URL іконки (необов'язкове) -->
        </div>

        <!-- Кнопка для відправки форми -->
        <button type="submit" class="btn-success">Додати гру</button>
    </form>
</div>
<!-- Кінець секції контенту -->
@endsection