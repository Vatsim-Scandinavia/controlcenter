<?php

namespace App\Rules;

use App\Models\User;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

class ControllerIsAllowedToControlOnline implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $controller = User::find($value);

        if ($controller !== null && ! $controller->isAllowedToControlOnline()) {
            $fail('This controller is not currently eligible to receive feedback.');
        }
    }
}
