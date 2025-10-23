<?php

namespace App\Http\Requests;

use App\Enums\StatutCompte;
use App\Enums\TypeCompte;
use App\Rules\EnumRule;
use App\Rules\TelephoneValide;
use Illuminate\Foundation\Http\FormRequest;

class StoreCompteRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'solde' => ['required', 'numeric', 'min:0'],
            'type_compte' => ['required', new EnumRule(TypeCompte::class)],
            'status_compte' => ['required', new EnumRule(StatutCompte::class)],
            'telephone' => ['required', new TelephoneValide()],
        ];
    }

    
}
