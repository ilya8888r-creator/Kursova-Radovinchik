@extends('layout') 
<!-- Наслідуємо основний макет, щоб використовувати загальну структуру сторінки -->

@section('content') 
<!-- Визначаємо вміст для секції "content" у шаблоні -->

<div class="container"> 
    <!-- Контейнер для центрування та організації вмісту сторінки -->
    <h1>Список ігор</h1> 
    <!-- Заголовок сторінки -->

    <a href="{{ route('admin.create') }}" class="btn1-primary">Додати гру</a> 
    <!-- Посилання для переходу на сторінку додавання нової гри -->

    <table class="table table-striped"> 
        <!-- Таблиця з класами для стилізації -->
        <thead>
            <tr>
                <!-- Заголовок таблиці -->
                <th>ID</th>
                <th></th>
                <th>Назва</th>
                <th>Опис</th>
                <th>Ціна</th>
                <th>Розробник</th>
                <th>Жанр</th>
                <th>Рік випуску</th>
                <th>Дії</th>
            </tr>
        </thead>
        <tbody>
            <!-- Тіло таблиці -->
            @if($games->isEmpty()) 
            <!-- Перевіряємо, чи список ігор порожній -->
            <tr>
                <td colspan="8" class="text-center">Немає жодної гри в списку.</td> 
                <!-- Повідомлення, якщо ігор немає -->
            </tr>
            @else 
            <!-- Якщо є ігри -->
            @foreach ($games as $game) 
            <!-- Проходимося циклом по кожній грі -->
            <tr>
                <td>{{ $game->id }}</td> 
                <!-- Відображаємо ID гри -->
                <td>
                    @if ($game->icon_url) 
                    <!-- Перевіряємо, чи є URL іконки -->
                    <img src="{{ $game->icon_url }}" alt="Іконка" style="width: 50px; height: auto;"> 
                    <!-- Відображаємо іконку гри -->
                    @else
                    <span>Немає іконки</span> 
                    <!-- Повідомлення, якщо іконки немає -->
                    @endif
                </td>
                <td>{{ $game->title }}</td> 
                <!-- Відображаємо назву гри -->
                <td>{{ $game->description }}</td> 
                <!-- Відображаємо опис гри -->
                <td>{{ $game->price }}</td> 
                <!-- Відображаємо ціну гри -->
                <td>{{ $game->developer }}</td> 
                <!-- Відображаємо розробника гри -->
                <td>{{ $game->genre }}</td> 
                <!-- Відображаємо жанр гри -->
                <td>{{ $game->release_year }}</td> 
                <!-- Відображаємо рік випуску гри -->
                <td>
                    <dev class btn-admin>
                    <!-- Блок кнопок адміністративних дій -->
                    <a href="{{ route('admin.edit', $game->id) }}" class="btn-warning">Змінити</a> 
                    <!-- Кнопка для переходу на сторінку редагування гри -->
                    <form action="{{ route('admin.destroy', $game->id) }}" method="POST" style="display:inline;"> 
                        <!-- Форма для видалення гри -->
                        @csrf 
                        <!-- Токен CSRF для захисту -->
                        @method('DELETE') 
                        <!-- Вказуємо метод DELETE -->
                        <button type="submit" class="btn-danger">Видалити</button> 
                        <!-- Кнопка для видалення гри -->
                    </form>
                    <dev>
                </td>
            </tr>
            @endforeach
            <!-- Кінець циклу -->
            @endif
            <!-- Кінець перевірки -->
        </tbody>
    </table>
</div>

@endsection
<!-- Завершуємо секцію "content" -->
