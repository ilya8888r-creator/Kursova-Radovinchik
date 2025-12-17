<!-- Наслідування шаблону layout -->
@extends('layout')

<!-- Початок секції контенту -->
@section('content')

<!-- Контейнер для кошика -->
<div class="container">
    <!-- Заголовок для кошика -->
    <h1>Кошик</h1>

    <!-- Перевірка наявності товарів у кошику -->
    @if($cartItems->isEmpty())
    <!-- Якщо кошик порожній, відображається повідомлення -->
    <p>Це ваш кошик. Поки що він пустий, але ще не пізно додати.</p>
    @else
    <!-- Відображення каталогу товарів у кошику -->
    <div class="catalog">
        <!-- Перебір усіх товарів у кошику -->
        @foreach($cartItems as $item)
        <div class="game-card">
            <!-- Відображення іконки гри, якщо іконка не задана - використовується стандартне зображення -->
            <img src="{{ asset($item->game->icon_url ?? 'default-image.png') }}" alt="{{ $item->game->title ?? 'No Title' }} icon">
            <div>
                <!-- Назва гри -->
                <h3>{{ $item->game->title ?? 'No Title' }}</h3>
                <!-- Опис гри (обмежений до 100 символів) -->
                <p>{{ Str::limit($item->game->description ?? 'No Description', 100) }}</p>
                <!-- Вартість гри -->
                <p>Price: ${{ $item->game->price ?? '0.00' }}</p>
                <!-- Посилання для переходу до детальнішої інформації про гру -->
                <a href="/games/{{ $item->game->id }}" class="vdb">Детальніше</a>
                <!-- Форма для видалення гри з кошика -->
                <form action="{{ route('cart.remove', $item->id) }}" method="POST" style="display: inline-block;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="remove-from-cart-btn">Видалити</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
    <!-- Загальна сума кошика -->
    <div class="cart-total-panel">
        <div class="cart-total-content">
            <h3>Загальна сума: <span class="total-amount">${{ $cartItems->sum(function($item) { return $item->game->price ?? 0; }) }}</span></h3>
            <a href class="btn checkout-btn">Оформити замовлення</a>
        </div>
    </div>
    @endif
</div>

@endsection