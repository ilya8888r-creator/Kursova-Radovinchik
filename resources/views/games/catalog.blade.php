@extends('layout') 
<!-- Наслідуємо основний макет, щоб використовувати загальну структуру сторінки -->

@section('content') 
<!-- Визначаємо вміст для секції "content" у шаблоні -->

<h2>Game Catalog</h2> 
<!-- Заголовок сторінки каталогу ігор -->

<form action="{{ route('games.catalog') }}" method="GET" class="filter-form"> 
    <!-- Форма для фільтрації ігор -->

    <div class="form-group"> 
        <!-- Поле для вибору жанру -->
        <label for="genre">Жанр:</label> 
        <!-- Мітка для поля жанру -->
        <select name="genre" id="genre" class="form-control"> 
            <!-- Випадаючий список жанрів -->
            <option value="">Усі жанри</option> 
            <!-- Значення за замовчуванням -->
            @foreach ($genres as $availableGenre) 
            <!-- Проходимося по всіх доступних жанрах -->
            <option value="{{ $availableGenre }}" {{ request('genre') == $availableGenre ? 'selected' : '' }}> 
                <!-- Перевіряємо, чи вибрано жанр -->
                {{ $availableGenre }} 
                <!-- Назва жанру -->
            </option>
            @endforeach
        </select>
    </div>

    <div class="form-group"> 
        <!-- Поле для вибору розробника -->
        <label for="developer">Розробник:</label> 
        <!-- Мітка для поля розробника -->
        <select name="developer" id="developer" class="form-control"> 
            <!-- Випадаючий список розробників -->
            <option value="">Усі розробники</option> 
            <!-- Значення за замовчуванням -->
            @foreach ($developers as $availableDeveloper) 
            <!-- Проходимося по всіх доступних розробниках -->
            <option value="{{ $availableDeveloper }}" {{ request('developer') == $availableDeveloper ? 'selected' : '' }}> 
                <!-- Перевіряємо, чи вибрано розробника -->
                {{ $availableDeveloper }} 
                <!-- Ім'я розробника -->
            </option>
            @endforeach
        </select>
    </div>

    <div class="form-group"> 
        <!-- Поле для сортування за ціною -->
        <label for="sort_price">Сортувати за ціною:</label> 
        <!-- Мітка для поля сортування -->
        <select name="sort_price" id="sort_price" class="form-control"> 
            <!-- Випадаючий список сортування -->
            <option value="">Не сортувати</option> 
            <!-- Значення за замовчуванням -->
            <option value="asc" {{ request('sort_price') == 'asc' ? 'selected' : '' }}>Від дешевших до дорожчих</option> 
            <!-- Варіант сортування від дешевших -->
            <option value="desc" {{ request('sort_price') == 'desc' ? 'selected' : '' }}>Від дорожчих до дешевших</option> 
            <!-- Варіант сортування від дорожчих -->
        </select>
    </div>

    <div class="filter-buttons"> 
        <!-- Блок кнопок для фільтрації -->
        <button type="submit" class="btn-primary">Застосувати</button> 
        <!-- Кнопка для застосування фільтрів -->
        <a href="{{ route('games.catalog') }}" class="btn-primary">Скинути фільтри</a> 
        <!-- Кнопка для скидання фільтрів -->
    </div>
</form>

<div class="catalog"> 
    <!-- Секція для відображення списку ігор -->
    @foreach ($games as $game) 
    <!-- Проходимося по всіх іграх -->
    <div class="game-card"> 
        <!-- Карточка гри -->

        <img src="{{ asset($game->icon_url) }}" alt="{{ $game->title }} icon"> 
        <!-- Іконка гри -->

        <div>
            <!-- Інформація про гру -->
            <h3>{{ $game->title }}</h3> 
            <!-- Назва гри -->
            <p>{{ Str::limit($game->description, 10) }}</p> 
            <!-- Короткий опис гри -->
            <p>Price: ${{ $game->price }}</p> 
            <!-- Ціна гри -->

            <div class="button-group"> 
                <!-- Група кнопок -->
                <a href="/games/{{ $game->id }}" class="vdb">Детальніше</a> 
                <!-- Посилання для переходу на сторінку гри -->

                @if (in_array($game->id, $gamesInCart)) 
                <!-- Перевіряємо, чи гра вже в кошику -->
                <button class="btn-secondary" disabled>Вже в кошику</button> 
                <!-- Деактивована кнопка -->
                @else
                <form action="{{ route('cart.add') }}" method="POST" style="display: inline;"> 
                    <!-- Форма для додавання гри в кошик -->
                    @csrf 
                    <!-- Токен CSRF для захисту -->
                    <input type="hidden" name="game_id" value="{{ $game->id }}"> 
                    <!-- Сховане поле з ID гри -->
                    <button class="add-to-cart-btn">Додати в кошик</button> 
                    <!-- Кнопка додавання в кошик -->
                </form>
                @endif
            </div>
        </div>
    </div>
    @endforeach
</div>

@endsection 
<!-- Завершуємо секцію "content" -->
