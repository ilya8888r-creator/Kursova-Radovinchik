<!-- Наслідування шаблону layout -->
@extends('layout')

<!-- Початок секції контенту -->
@section('content')

<!-- Заголовок із запитом пошуку -->
<h2>Результати пошуку для: "{{ $query }}"</h2>

<!-- Перевірка наявності результатів пошуку -->
@if ($games->isEmpty())
<!-- Повідомлення, якщо ігор не знайдено -->
<p>Нічого не знайдено.</p>
@else
<!-- Відображення каталогу ігор -->
<div class="catalog">
    <!-- Перебір знайдених ігор -->
    @foreach ($games as $game)
    <div class="game-card">
        <!-- Відображення іконки гри -->
        <img src="{{ asset($game->icon_url) }}" alt="{{ $game->title }} icon">
        <div>
            <!-- Назва гри -->
            <h3>{{ $game->title }}</h3>
            <!-- Короткий опис гри, обмежений 100 символами -->
            <p>{{ Str::limit($game->description, 100) }}</p>
            <!-- Відображення ціни гри -->
            <p>Price: ${{ $game->price }}</p>
            <div class="button-group">
                <!-- Кнопка для переходу на сторінку гри -->
                <a href="/games/{{ $game->id }}" class="vdb">Детальніше</a>

                <!-- Перевірка: чи гра в кошику -->
                @if (in_array($game->id, $gamesInCart))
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
    </div>
    @endforeach
</div>
@endif
@endsection
