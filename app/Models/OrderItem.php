<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'service',        // ← ajouté
        'pieces_type',
        'pieces_color',
        'dimensions',
        'quantity',
        'unit_price',
        'total_price',
    ];

    public const CARPET_SERVICE = 'أفرشة';

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /** Les tapis (أفرشة) sont facturés et comptés au mètre, pas à la pièce. */
    public function isCarpet(): bool
    {
        return str_contains((string) $this->service, self::CARPET_SERVICE);
    }
}