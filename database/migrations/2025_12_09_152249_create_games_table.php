<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
    {
        Schema::create('games', function (Blueprint $table) {
            $table->id();
            
            // Поля, які ви вказали у моделі Game:
            $table->string('title');                   // title
            $table->text('description');               // description
            $table->decimal('price', 8, 2);            // price
            $table->string('developer')->nullable();   // developer
            $table->string('genre')->nullable();       // genre
            $table->integer('release_year')->nullable(); // release_year
            $table->string('icon_url')->nullable();    // icon_url
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
