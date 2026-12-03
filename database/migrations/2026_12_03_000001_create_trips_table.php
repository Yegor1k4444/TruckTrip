<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Міграція — опис структури таблиці в базі даних у вигляді PHP-коду.
// Запускається командою `php artisan migrate`, щоб створити таблицю без ручного SQL.
return new class extends Migration
{
    // Створює таблицю `trips` під час запуску міграції.
    public function up(): void
    {
        Schema::create('trips', function (Blueprint $table) {
            $table->id();                                     // Унікальний номер запису (автоінкремент)
            $table->string('truck_number', 20);               // Номер фури, напр. "AA 4820 BK"
            $table->decimal('distance_km', 8, 2);             // Дистанція рейсу, км
            $table->decimal('cargo_weight_tons', 6, 2);       // Вага вантажу, т
            $table->decimal('diesel_price', 8, 2);            // Ціна дизеля, грн/л
            $table->decimal('consumption_per_100km', 6, 2);   // Розрахункова норма витрати, л/100 км
            $table->decimal('fuel_liters', 8, 2);             // Загальна витрата палива, л
            $table->decimal('total_cost', 12, 2);             // Загальна вартість рейсу, грн
            $table->decimal('cost_per_km', 8, 2);             // Вартість 1 км пробігу, грн/км
            $table->timestamps();                             // Автоматичні колонки created_at і updated_at

            $table->index('created_at');                      // Індекс для швидкого сортування за датою
        });
    }

    // Видаляє таблицю, якщо потрібно відкотити міграцію (`php artisan migrate:rollback`).
    public function down(): void
    {
        Schema::dropIfExists('trips');
    }
};
