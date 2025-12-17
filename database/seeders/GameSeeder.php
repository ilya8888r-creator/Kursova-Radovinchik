<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GameSeeder extends Seeder
{
    public function run(): void
    {
        // Очищаємо таблицю перед наповненням
        DB::table('games')->truncate();

        DB::table('games')->insert([
            [
                'title' => 'The Witcher 3: Wild Hunt',
                'description' => 'Шедевральна рольова гра про відьмака Геральта.',
                'price' => 1199.00,
                'developer' => 'CD Projekt Red',
                'genre' => 'RPG',
                'release_year' => 2015,
                'icon_url' => 'images/witcher3.jpg',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'title' => 'Grand Theft Auto V',
                'description' => 'Відкритий світ, пограбування та повна свобода дій.',
                'price' => 950.00,
                'developer' => 'Rockstar Games',
                'genre' => 'Action',
                'release_year' => 2013,
                'icon_url' => 'images/gta5.jpg',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'title' => 'Cyberpunk 2077',
                'description' => 'Пригоди найманця V у мегаполісі майбутнього Найт-Сіті.',
                'price' => 2199.00,
                'developer' => 'CD Projekt Red',
                'genre' => 'RPG',
                'release_year' => 2020,
                'icon_url' => 'images/cyberpunk.jpg',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'title' => 'Minecraft',
                'description' => 'Будуйте, досліджуйте та виживайте у блоковому світі.',
                'price' => 850.00,
                'developer' => 'Mojang',
                'genre' => 'Survival',
                'release_year' => 2011,
                'icon_url' => 'images/minecraft.jpg',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'title' => 'Red Dead Redemption 2',
                'description' => 'Епічна сага про життя бандита Артура Моргана.',
                'price' => 2399.00,
                'developer' => 'Rockstar Games',
                'genre' => 'Action',
                'release_year' => 2018,
                'icon_url' => 'images/rdr2.jpg',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'title' => 'Counter-Strike 2',
                'description' => 'Найпопулярніший командний шутер у світі.',
                'price' => 0.00,
                'developer' => 'Valve',
                'genre' => 'Shooter',
                'release_year' => 2023,
                'icon_url' => 'images/cs2.jpg',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'title' => 'Hollow Knight',
                'description' => 'Атмосферна метроідванія про пригоди у підземному королівстві.',
                'price' => 549.00,
                'developer' => 'Team Cherry',
                'genre' => 'Metroidvania',
                'release_year' => 2017,
                'icon_url' => 'images/hollowknight.jpg',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'title' => 'EA SPORTS FC 24',
                'description' => 'Нова ера футбольного симулятора (колишня FIFA).',
                'price' => 2799.00,
                'developer' => 'EA Sports',
                'genre' => 'Sport',
                'release_year' => 2023,
                'icon_url' => 'images/fc24.jpg',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'title' => 'The Elder Scrolls V: Skyrim',
                'description' => 'Легендарна RPG, в яку грають навіть через 10 років.',
                'price' => 1599.00,
                'developer' => 'Bethesda',
                'genre' => 'RPG',
                'release_year' => 2011,
                'icon_url' => 'images/skyrim.jpg',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'title' => 'Among Us',
                'description' => 'Знайди зрадника на космічному кораблі.',
                'price' => 149.00,
                'developer' => 'Innersloth',
                'genre' => 'Party',
                'release_year' => 2018,
                'icon_url' => 'images/amongus.jpg',
                'created_at' => now(), 'updated_at' => now()
            ]
        ]);
    }
}