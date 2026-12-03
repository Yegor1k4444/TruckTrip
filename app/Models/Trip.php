<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

// Модель Eloquent — PHP-представлення таблиці `trips` у базі даних.
// Один об'єкт Trip = один рядок (один рейс) у таблиці.
class Trip extends Model
{
    // Список колонок, які дозволено масово заповнювати через Trip::create([...]) (захист від підміни полів).
    protected $fillable = [
        'truck_number',
        'distance_km',
        'cargo_weight_tons',
        'diesel_price',
        'consumption_per_100km',
        'fuel_liters',
        'total_cost',
        'cost_per_km',
    ];

    // Автоматично перетворює числові колонки з БД у тип float у PHP.
    protected function casts(): array
    {
        return [
            'distance_km' => 'float',
            'cargo_weight_tons' => 'float',
            'diesel_price' => 'float',
            'consumption_per_100km' => 'float',
            'fuel_liters' => 'float',
            'total_cost' => 'float',
            'cost_per_km' => 'float',
        ];
    }

    // Скоуп (готовий фрагмент запиту): дозволяє писати Trip::recent(10)->get() замість повторення orderBy/limit.
    public function scopeRecent(Builder $query, int $limit = 10): Builder
    {
        return $query->orderByDesc('id')->limit($limit);
    }
}
