<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// Клас Game представляє модель гри в базі даних
class Game extends Model
{
    use HasFactory; // Використовуємо фабрику для створення моделей

    protected $table = 'games'; // Вказуємо, що ця модель пов'язана з таблицею 'games'

    // Дозволяємо масове заповнення цих полів
    protected $fillable = [
        'title',        // Назва гри
        'description',  // Опис гри
        'price',        // Ціна гри
        'developer',    // Розробник гри
        'genre',        // Жанр гри
        'release_year', // Рік випуску гри
        'icon_url',     // URL-адреса іконки гри
    ];
    
}