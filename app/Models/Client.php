<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'laundry_id',
        'name',
        'phone',
        'email',
        'address',
    ];

    public function laundry()
    {
        return $this->belongsTo(Laundry::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Numéro au format international attendu par wa.me (chiffres seuls, sans +).
     * Les numéros marocains locaux (06…, 07…, 05…) sont convertis en 212….
     * Exemples : "0612345678" → "212612345678", "+212 633-220047" → "212633220047".
     */
    public function whatsappNumber(): ?string
    {
        $digits = preg_replace('/\D/', '', (string) $this->phone);

        if (str_starts_with($digits, '00')) {
            $digits = substr($digits, 2);
        }

        if (strlen($digits) === 10 && str_starts_with($digits, '0')) {
            $digits = '212' . substr($digits, 1);
        }

        // Variante fréquente : +212 suivi du 0 local (ex. +212 0612345678).
        if (strlen($digits) === 13 && str_starts_with($digits, '2120')) {
            $digits = '212' . substr($digits, 4);
        }

        return $digits !== '' ? $digits : null;
    }
}