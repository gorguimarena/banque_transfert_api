<?php

namespace App\Rules;

use App\Enums\MessageFr;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class TelephoneValide implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $pattern = '/^\+221[678]\d{7}$/';

        if (!preg_match($pattern, $value)) {
            $fail(MessageFr::TELEPHONE_INVALID->value);
        }
    }
}
