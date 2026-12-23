<?php

namespace App\Models;

use App\Enums\MovementDirection;
use App\Enums\MovementSourceType;
use App\Enums\MovementType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovement extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = [
        'product_id',
        'purchase_id',
        'type',
        'direction',
        'source_type',
        'quantity',
        'movement_date',
        'posted_by',
        'reason',
    ];

    protected function casts(): array
    {
        return [
            'type' => MovementType::class,
            'direction' => MovementDirection::class,
            'source_type' => MovementSourceType::class,
            'quantity' => 'integer',
            'movement_date' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::updating(function (): never {
            throw new \LogicException('Stock movements are immutable.');
        });

        static::deleting(function (): never {
            throw new \LogicException('Stock movements are immutable.');
        });
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function purchase(): BelongsTo
    {
        return $this->belongsTo(Purchase::class);
    }

    public function poster(): BelongsTo
    {
        return $this->belongsTo(User::class, 'posted_by');
    }
}
