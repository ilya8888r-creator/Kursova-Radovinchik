<!-- Наслідування шаблону layout -->
@extends('layout')

<!-- Початок секції контенту -->
@section('content')

<!-- Контейнер для інформації про гру -->
<div class="game-container">
    <!-- Відображення іконки гри -->
    <img src="{{ asset($game->icon_url) }}" alt="{{ $game->title }} icon" class="game-icon">
    
    <!-- Блок деталей про гру -->
    <div class="game-details">
        <!-- Назва гри -->
        <h2>{{ $game->title }}</h2>
        
        <!-- Опис гри -->
        <p>Опис: {{ $game->description }}</p>
        
        <!-- Відображення ціни гри -->
        <p>Ціна: {{ $game->price }}</p>
        
        <!-- Відображення розробника гри -->
        <p>Розробник: {{ $game->developer }}</p>
        
        <!-- Відображення жанру гри -->
        <p>Жанр: {{ $game->genre }}</p>
        
        <!-- Відображення року випуску гри -->
        <p>Рік виходу: {{ $game->release_year }}</p>
        
        @csrf
        <!-- Перевірка: чи гра в кошику -->
        @if(in_array($game->id, $gamesInCart))
        <!-- Якщо гра в кошику, кнопка неактивна -->
        <button class="btn-secondary" disabled>Вже в кошику</button>
        @else
        <!-- Форма для додавання гри в кошик -->
        <form action="{{ route('cart.add') }}" method="POST" style="display: inline;">
            @csrf
            <!-- Приховане поле для передачі ID гри -->
            <input type="hidden" name="game_id" value="{{ $game->id }}">
            <button class="add-to-cart-btn">Додати в кошик</button>
        </form>
        @endif
    </div>
</div>

@endsection
