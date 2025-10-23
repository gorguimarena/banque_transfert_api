<?php

namespace App\Rules;

use App\Enums\MessageFr;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class EnumRule implements ValidationRule
{
    protected $enumClass;

    public function __construct(string $enumClass)
    {
        $this->enumClass = $enumClass;
    }

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $validValues = array_column($this->enumClass::cases(), 'value');

        if (!in_array($value, $validValues)) {
            $fail(MessageFr::ENUM_INVALID->replace(['attribute' => $attribute]));
        }
    }
}
