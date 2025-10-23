<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Compte extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'numero_compte',
        'solde',
        'status_compte',
        'type_compte',
        'telephone'
    ];

    protected $keyType = 'string';

    public $incrementing = false;

    const CREATE_AT = 'date_creation';

    function user() {
        return $this->belongsTo(User::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($compte) {
            if (empty($compte->numero_compte)) {
                $compte->numero_compte = self::generateAccountNumber();
            }
        });
    }

    public static function generateAccountNumber(): string
    {
        $prefix = 'CPT-';
        $date = now()->format('Ymd');
        $count = self::count() + 1;
        $number = str_pad($count, 4, '0', STR_PAD_LEFT);
        return "{$prefix}{$date}{$number}";
    }
}
