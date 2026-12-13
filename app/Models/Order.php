<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    /** Libellés arabes des statuts, utilisés dans toute l'application. */
    public const STATUS_LABELS = [
        'received'  => 'تم الاستلام',
        'cleaning'  => 'قيد الغسيل',
        'ready'     => 'جاهز للاستلام',
        'delivered' => 'تم التسليم',
    ];

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? (string) $this->status;
    }

    /** Nombre de pièces (hors tapis comptés au mètre). */
    public function piecesCount(): int
    {
        return (int) $this->items->reject->isCarpet()->sum('quantity');
    }

    /** Métrage total des tapis (أفرشة). */
    public function carpetMeters(): float
    {
        return (float) $this->items->filter->isCarpet()->sum('quantity');
    }

    /** Résumé lisible des quantités, ex. « 3 قطع · 4.5 متر ». */
    public function quantitySummary(): string
    {
        $parts = array_filter([
            $this->piecesCount() > 0 ? $this->piecesCount() . ' قطع' : null,
            $this->carpetMeters() > 0 ? self::formatMeters($this->carpetMeters()) . ' متر' : null,
        ]);

        return $parts ? implode(' · ', $parts) : '-';
    }

    /** 4.50 → « 4.5 », 3.00 → « 3 ». */
    public static function formatMeters(float $meters): string
    {
        return rtrim(rtrim(number_format($meters, 1, '.', ''), '0'), '.');
    }

    protected $fillable = [
        'laundry_id',
        'client_id',
        'order_number',
        'service',
        'price',
        'received_at',
        'status',
        'payment_status',
        'delivery_required',
        'delivery_address',
        'tracking_token',
        'notes',
    ];

    protected $casts = [
        'received_at' => 'date',
        'price'       => 'decimal:2',
        'delivery_required' => 'boolean',
    ];

    public function laundry()
    {
        return $this->belongsTo(Laundry::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
