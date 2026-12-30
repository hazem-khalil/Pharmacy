<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovement extends Model
{
    use HasFactory;

    public const TYPE_IN = 'in';
    public const TYPE_OUT = 'out';

    protected $fillable = [
        'medicine_id',
        'batch_id',
        'type',
        'quantity',
        'unit_price',
        'reference',
        'note',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
    ];

    public function medicine(): BelongsTo
    {
        return $this->belongsTo(Medicine::class);
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }

    /**
     * Only incoming movements (stock added).
     */
    public function scopeIncoming(Builder $query): Builder
    {
        return $query->where('type', self::TYPE_IN);
    }

    /**
     * Only outgoing movements (stock sold).
     */
    public function scopeOutgoing(Builder $query): Builder
    {
        return $query->where('type', self::TYPE_OUT);
    }
}
