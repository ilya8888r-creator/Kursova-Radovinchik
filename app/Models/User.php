<?php
namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';

    // Масив, що містить атрибути, які можуть бути масово призначені
    protected $fillable = [
        'name', 'email', 'password',
    ];

    // Масив, що містить атрибути, які повинні бути приховані при серіалізації (наприклад, при перетворенні в JSON)
    protected $hidden = [
        'password', 'remember_token',
    ];

    // Масив, що визначає, як атрибути повинні бути перетворені при отриманні з бази даних
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
}