<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// Модель для таблиці cart_items
class cart_items extends Model
{
    use HasFactory; // Використання фабрики для створення моделей

    // Вказуємо назву таблиці в базі даних
    protected $table = 'cart_items';

    // Дозволені для масового заповнення поля
    protected $fillable = [
        'game_id',    // Ідентифікатор гри
        'user_id',    // Ідентифікатор користувача
        'created_at', // Дата створення запису
        'updated_at', // Дата останнього оновлення запису
    ];

    // Включаємо автоматичне управління часовими мітками
    public $timestamps = true;

    // Визначаємо зв'язок з моделлю Game
    public function game()
    {
        // Вказуємо, що cart_items належить до гри через game_id
        return $this->belongsTo(Game::class, 'game_id');
    }
}