@extends('layout')

@section('content')

<!-- Блок популярних ігор -->
<div class="popular-games">
    <h2>Нові ігри</h2>
    <div class="catalog">
        <!-- Перебір нових ігор із колекції $NewGames -->
        @foreach ($NewGames as $game)
        <div class="game-card">
            <img src="{{ asset($game->icon_url) }}" alt="{{ $game->title }} icon">
            <div>
                <h3>{{ $game->title }}</h3>
                <p>{{ Str::limit($game->description, 100) }}</p>
                <p>Price: ${{ $game->price }}</p>
                <div class="button-group">
                    <a href="/games/{{ $game->id }}" class="vdb">Детальніше</a>

                    @if (in_array($game->id, $gamesInCart))
                    <button class="btn-secondary" disabled>Вже в кошику</button>
                    @else
                    <form action="{{ route('cart.add') }}" method="POST" style="display: inline;">
                        @csrf
                        <input type="hidden" name="game_id" value="{{ $game->id }}">
                        <button class="add-to-cart-btn">Додати в кошик</button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<div class="catalog">
    <a href="{{ url('/games') }}" class="ag">Усі ігри</a>
</div>

@endsection
