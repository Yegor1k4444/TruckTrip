<?php

namespace App\Validators;

use Illuminate\Contracts\Validation\Validator as ValidatorContract;
use Illuminate\Support\Facades\Validator;

// Валідатор — окреме місце для правил перевірки вхідних даних і зрозумілих повідомлень про помилки.
class TripValidator
{
    // Правила Laravel: required (обов'язково), numeric (число), gt:0 (більше нуля), min/max (межі).
    public static function rules(): array
    {
        return [
            'truck_number' => ['required', 'string', 'min:3', 'max:20', 'regex:/^[\p{L}\p{N}\s\-]+$/u'],
            'distance_km' => ['required', 'numeric', 'gt:0', 'max:50000'],
            'cargo_weight_tons' => ['required', 'numeric', 'min:0', 'max:100'],
            'diesel_price' => ['required', 'numeric', 'gt:0', 'max:500'],
        ];
    }

    // Власні повідомлення українською, які користувач побачить під полями форми.
    public static function messages(): array
    {
        return [
            'truck_number.required' => 'Вкажіть номер фури.',
            'truck_number.min' => 'Номер фури має містити щонайменше 3 символи.',
            'truck_number.max' => 'Номер фури не може бути довшим за 20 символів.',
            'truck_number.regex' => 'Номер фури може містити лише літери, цифри, пробіли та дефіс.',
            'distance_km.required' => 'Вкажіть дистанцію рейсу.',
            'distance_km.numeric' => 'Дистанція має бути числом.',
            'distance_km.gt' => 'Дистанція має бути більшою за 0 км.',
            'distance_km.max' => 'Дистанція не може перевищувати 50 000 км.',
            'cargo_weight_tons.required' => 'Вкажіть вагу вантажу (0 для порожнього рейсу).',
            'cargo_weight_tons.numeric' => 'Вага вантажу має бути числом.',
            'cargo_weight_tons.min' => 'Вага вантажу не може бути від’ємною.',
            'cargo_weight_tons.max' => 'Вага вантажу не може перевищувати 100 тонн.',
            'diesel_price.required' => 'Вкажіть ціну дизеля.',
            'diesel_price.numeric' => 'Ціна дизеля має бути числом.',
            'diesel_price.gt' => 'Ціна дизеля має бути більшою за 0 грн/л.',
            'diesel_price.max' => 'Ціна дизеля не може перевищувати 500 грн/л.',
        ];
    }

    // Людські назви полів (використовуються, якщо спрацює стандартне повідомлення Laravel).
    public static function attributes(): array
    {
        return [
            'truck_number' => 'номер фури',
            'distance_km' => 'дистанція',
            'cargo_weight_tons' => 'вага вантажу',
            'diesel_price' => 'ціна дизеля',
        ];
    }

    // Дозволяє вручну провалідувати масив даних поза HTTP-запитом (наприклад, у тестах або консолі).
    public function make(array $data): ValidatorContract
    {
        return Validator::make($data, self::rules(), self::messages(), self::attributes());
    }
}
