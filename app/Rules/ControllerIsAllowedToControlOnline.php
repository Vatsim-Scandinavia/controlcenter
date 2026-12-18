<?php

namespace App\Rules;

use App\Models\User;
use App\Services\AtcActivityService;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

/**
 * The value names a user who is allowed to control online. Feedback may
 * only be filed against such a controller.
 */
class ControllerIsAllowedToControlOnline implements ValidationRule
{
    public function __construct(private AtcActivityService $atcActivityService) {}

    /**
     * Run the validation rule. An unknown user is left to the exists rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_int($value) && ! is_string($value)) {
            $fail('The controller field must be a valid VATSIM CID (numeric).');

            return;
        }

        $controller = User::find($value);

        if ($controller !== null && ! $this->atcActivityService->isAllowedToControlOnline($controller)) {
            $fail('This controller is not currently allowed to control online.');
        }
    }
}
