<?php

namespace App\Http\Requests;

use App\Enums\StatutCompte;
use App\Enums\TypeCompte;
use App\Rules\EnumRule;
use App\Rules\TelephoneValide;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCompteRequest extends FormRequest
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
        $compteId = $this->route('compte')?->id ?? $this->route('compte');

        return [
            'numero_compte' => ['sometimes', 'string', 'unique:comptes,numero_compte,' . $compteId],
            'solde' => ['sometimes', 'numeric', 'min:0'],
            'type_compte' => ['sometimes', new EnumRule(TypeCompte::class)],
            'status_compte' => ['sometimes', new EnumRule(StatutCompte::class)],
            'telephone' => ['sometimes', new TelephoneValide()],
        ];
    }
}
