<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTripRequest;
use App\Models\Trip;
use App\Services\TripCalculatorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Контролер — "диспетчер" між браузером, бізнес-логікою (сервісом) і сторінкою (Blade).
class TripController extends Controller
{
    // Laravel автоматично створює і передає TripCalculatorService (Dependency Injection).
    public function __construct(private readonly TripCalculatorService $calculator) {}

    // Відповідає за GET / — дістає дані з БД і передає їх у HTML-шаблон.
    public function index(Request $request): View
    {
        // Завантажуємо останні 10 рейсів із бази даних (через скоуп recent у моделі Trip).
        $recentTrips = Trip::recent(10)->get();

        // Якщо користувач щойно відправив форму, у тимчасовій сесії лежить ID нового рейсу.
        $calculatedTripId = $request->session()->get('calculated_trip_id');
        $activeTrip = $calculatedTripId
            ? $recentTrips->firstWhere('id', $calculatedTripId) ?? Trip::find($calculatedTripId)
            : $recentTrips->first();

        // Повертаємо шаблон resources/views/trips/index.blade.php і передаємо змінні для показу.
        return view('trips.index', [
            'recentTrips' => $recentTrips,
            'activeTrip' => $activeTrip,
            'justCalculated' => $calculatedTripId !== null,
            'baseConsumption' => TripCalculatorService::BASE_CONSUMPTION_PER_100KM,
            'weightSurcharge' => TripCalculatorService::WEIGHT_SURCHARGE_PER_TON,
        ]);
    }

    // Відповідає за POST /trips — перед викликом методу Laravel сам запускає перевірку в StoreTripRequest.
    public function store(StoreTripRequest $request): RedirectResponse
    {
        // Передаємо вже перевірені поля в сервіс, який робить розрахунок і зберігає запис у БД.
        $trip = $this->calculator->createTrip($request->validated());

        // Перенаправляємо назад на головну (PRG-патерн), щоб оновлення сторінки F5 не створювало дублікат.
        return redirect()
            ->route('trips.index')
            ->with('calculated_trip_id', $trip->id);
    }
}
