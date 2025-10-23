<?php

namespace App\Enums;

enum MessageFr: string
{
    // Error messages
    case TELEPHONE_INVALID = 'Le numéro de téléphone doit être un numéro sénégalais valide (ex: +221771234567).';
    case ENUM_INVALID = 'La valeur sélectionnée pour {attribute} n\'est pas valide.';

    // Success messages
    case COMPTE_CREATED = 'Compte créé avec succès';
    case COMPTE_UPDATED = 'Compte modifié avec succès';
    case COMPTE_RETRIEVED = 'Compte récupéré avec succès';
    case COMPTES_RETRIEVED = 'Comptes récupérés avec succès';

    public function replace(array $replacements = []): string
    {
        $message = $this->value;
        foreach ($replacements as $key => $value) {
            $message = str_replace('{' . $key . '}', $value, $message);
        }
        return $message;
    }
}
