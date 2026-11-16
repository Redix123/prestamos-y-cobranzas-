<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidRuc implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!is_string($value) || !preg_match('/^\d{11}$/', $value)) {
            $fail('El RUC debe tener 11 dígitos.');
            return;
        }

        $weights = [5, 4, 3, 2, 7, 6, 5, 4, 3, 2];
        $sum = 0;
        for ($i = 0; $i < 10; $i++) {
            $sum += (int) $value[$i] * $weights[$i];
        }
        $remainder = $sum % 11;
        $check = 11 - $remainder;
        if ($check === 10) {
            $check = 0;
        } elseif ($check === 11) {
            $check = 1;
        }

        if ((int) $value[10] !== $check) {
            $fail('El RUC no es válido.');
        }
    }
}