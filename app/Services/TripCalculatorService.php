<?php

namespace App\Services;

use App\Models\Trip;

// Сервіс — тут живе бізнес-логіка (формула розрахунку), окремо від контролера і HTML.
// Завдяки цьому формулу легко змінювати в одному місці й перевіряти юніт-тестами.
class TripCalculatorService
{
    // Базова витрата порожньої фури на 100 км.
    public const float BASE_CONSUMPTION_PER_100KM = 25.0;

    // Додаткова витрата на 100 км за кожну тонну вантажу.
    public const float WEIGHT_SURCHARGE_PER_TON = 0.5;

    /**
     * Рахує всі показники рейсу без звернення до бази даних.
     *
     * @return array{
     *     consumption_per_100km: float,
     *     fuel_liters: float,
     *     total_cost: float,
     *     cost_per_km: float
     * }
     */
    public function calculate(float $distanceKm, float $cargoWeightTons, float $dieselPrice): array
    {
        $consumptionPer100Km = round(
            self::BASE_CONSUMPTION_PER_100KM + ($cargoWeightTons * self::WEIGHT_SURCHARGE_PER_TON),
            2
        );

        $fuelLiters = round(($distanceKm * $consumptionPer100Km) / 100, 2);
        $totalCost = round($fuelLiters * $dieselPrice, 2);
        $costPerKm = round($totalCost / $distanceKm, 2);

        return [
            'consumption_per_100km' => $consumptionPer100Km,
            'fuel_liters' => $fuelLiters,
            'total_cost' => $totalCost,
            'cost_per_km' => $costPerKm,
        ];
    }

    // Обчислює показники рейсу та створює новий рядок у таблиці trips через модель Trip.
    public function createTrip(array $validated): Trip
    {
        $distanceKm = (float) $validated['distance_km'];
        $cargoWeightTons = (float) $validated['cargo_weight_tons'];
        $dieselPrice = (float) $validated['diesel_price'];

        $metrics = $this->calculate($distanceKm, $cargoWeightTons, $dieselPrice);

        return Trip::create([
            'truck_number' => $validated['truck_number'],
            'distance_km' => $distanceKm,
            'cargo_weight_tons' => $cargoWeightTons,
            'diesel_price' => $dieselPrice,
            ...$metrics,
        ]);
    }
}
