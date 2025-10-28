<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ShortenUrlValidationRule implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!is_string($value)) {
            $fail('Посилання має бути текстовим рядком.');
            return;
        }

        if (strlen($value) > 2048) {
            $fail('Посилання занадто довге. Максимальна довжина - 2048 символів.');
            return;
        }

        if (strlen($value) < 10) {
            $fail('Посилання занадто коротке.');
            return;
        }

        if (!filter_var($value, FILTER_VALIDATE_URL)) {
            $fail('Неправильний формат посилання. Перевірте правильність введення.');
            return;
        }

        $parsedUrl = parse_url($value);

        if (!isset($parsedUrl['scheme'])) {
            $fail('Посилання має починатися з http:// або https://');
            return;
        }

        $allowedSchemes = ['http', 'https'];
        if (!in_array($parsedUrl['scheme'], $allowedSchemes)) {
            $fail('Дозволені тільки HTTP та HTTPS посилання.');
            return;
        }

        if (!isset($parsedUrl['host'])) {
            $fail('Посилання має містити доменне імʼя.');
            return;
        }

        if (!$this->isDomainAccessible($parsedUrl['host'])) {
            $fail('Вказаний веб-сайт не існує або недоступний.');
        }
    }

    private function isDomainAccessible(string $host): bool
    {
        if (filter_var($host, FILTER_VALIDATE_IP)) {
            return true;
        }

        return checkdnsrr($host, 'A') || checkdnsrr($host, 'AAAA');
    }
}
