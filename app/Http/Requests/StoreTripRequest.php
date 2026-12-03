<?php

namespace App\Http\Requests;

use App\Validators\TripValidator;
use Illuminate\Foundation\Http\FormRequest;

// FormRequest — спеціальний клас Laravel, який перехоплює дані форми до контролера
// і автоматично повертає користувача назад із помилками, якщо щось заповнено неправильно.
class StoreTripRequest extends FormRequest
{
    // Дозволяємо будь-якому користувачу відправляти цю форму (авторизація тут не потрібна).
    public function authorize(): bool
    {
        return true;
    }

    // Виконується ДО перевірки: чистимо пробіли, робимо номер фури великими літерами
    // і замінюємо кому на крапку (щоб працювало і "54,5", і "54.5").
    protected function prepareForValidation(): void
    {
        $truckNumber = is_string($this->input('truck_number'))
            ? mb_strtoupper(preg_replace('/\s+/', ' ', trim($this->input('truck_number'))))
            : $this->input('truck_number');

        $normalizeNumber = static fn (mixed $value): mixed => is_string($value)
            ? str_replace(',', '.', trim($value))
            : $value;

        $this->merge([
            'truck_number' => $truckNumber,
            'distance_km' => $normalizeNumber($this->input('distance_km')),
            'cargo_weight_tons' => $normalizeNumber($this->input('cargo_weight_tons')),
            'diesel_price' => $normalizeNumber($this->input('diesel_price')),
        ]);
    }

    // Беремо правила, тексти помилок і назви полів з окремого класу TripValidator.
    public function rules(): array
    {
        return TripValidator::rules();
    }

    public function messages(): array
    {
        return TripValidator::messages();
    }

    public function attributes(): array
    {
        return TripValidator::attributes();
    }
}
