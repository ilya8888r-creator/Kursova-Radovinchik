<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Визначення кодування та параметрів перегляду -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game Center</title>
    
    <!-- Встановлення іконки для сайту -->
    <link rel="icon" href="{{ asset('favicon.png') }}" type="image/x-icon">
    
    <!-- Підключення шрифтів Google -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    
    <!-- Підключення стилів для сайту -->
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet">
</head>

<body>
    <header>
        <div class="container header-content">
            <!-- Блок заголовку -->
            <div class="header-title">
                <img src="{{ asset('favicon.png') }}" alt="Chat Icon" class="header-icon">
                <h1>Game Center</h1>
            </div>
            
            <!-- Головне меню навігації -->
            <nav class="main-nav">
                <a href="{{ url('/') }}" class="btn">Головна</a>
                <a href="{{ url('/games') }}" class="btn">Каталог</a>
                <a href="{{ url('/about') }}" class="btn">Про нас</a>
                <a href="{{ url('/contact') }}" class="btn">Контакти</a>
            </nav>
            
            <!-- Пошукова форма для авторизованих користувачів -->
            @auth
            <form action="{{ route('games.search') }}" method="GET" id="search-form" style="display: flex; align-items: center;">
                <input type="text" id="search-input" name="query" placeholder="Пошук..." autocomplete="off">
                <button type="submit" class="search-btn">🔍</button>
                <ul id="suggestions" class="suggestion-list"></ul>
            </form>
            @endauth

            <!-- Кошик для авторизованих користувачів -->
            @auth
            <a href="{{ url('/cart') }}" class="cart">🛒</a>
            @endauth

            <!-- Кнопки для авторизації/реєстрації або адміністрування -->
            <div class="auth-buttons">
                @guest
                <a href="{{ url('/register') }}" class="auth1">Реєстрація</a>
                <a href="{{ url('/login') }}" class="auth1">Вхід</a>
                @endguest
                @adminauth
                <a href="{{ url('/admin') }}" class="btn_adm">Адмін панель</a>
                @endadminauth
                @auth
                <!-- Форма для виходу з системи -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="auth">Вийти</button>
                </form>
                @endauth
            </div>
        </div>
    </header>
    
    <main>
        <div class="container">
            <!-- Контент для кожної сторінки -->
            @yield('content')
        </div>

        <!-- Підключення JS скриптів -->
        <script src="{{ asset('js/app.js') }}"></script>
    </main>
    
    <footer>
        <div class="container">
            <!-- Копірайт для футера -->
            <p>&copy; 2024 Game Catalog. Усі права захищено. Усі ціни вказані з урахуванням ПДВ (за потреби)</p>
        </div>
    </footer>
</body>

</html>
