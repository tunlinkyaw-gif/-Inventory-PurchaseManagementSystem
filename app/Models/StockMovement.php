<?php

namespace App\Models;

use App\Enums\MovementDirection;
use App\Enums\MovementSourceType;
use App\Enums\MovementType;
use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    public $timestamps = false;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'type' => MovementType::class,
            'direction' => MovementDirection::class,
            'source_type' => MovementSourceType::class,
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

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
