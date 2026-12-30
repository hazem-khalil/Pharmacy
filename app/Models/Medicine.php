<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class Medicine extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'generic_name',
        'brand',
        'category',
        'barcode',
        'unit',
        'price',
        'reorder_level',
        'description',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'reorder_level' => 'integer',
    ];

    /**
     * Batches (stock entries) recorded for this medicine.
     */
    public function batches(): HasMany
    {
        return $this->hasMany(Batch::class);
    }

    /**
     * Incoming/outgoing stock movements for this medicine.
     */
    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    /**
     * Total quantity currently in stock across all batches.
     */
    public function totalStock(): int
    {
        return (int) $this->batches()->sum('quantity');
    }

    /**
     * Whether the current stock is at or below the reorder level.
     */
    public function isLowStock(): bool
    {
        return $this->totalStock() <= $this->reorder_level;
    }

    /**
     * Add stock to this medicine by receiving a package.
     * Tops up the batch when the number already exists, otherwise creates it.
     */
    public function receiveBatch(string $batchNumber, int $quantity, string $expiryDate, ?float $purchasePrice = null): Batch
    {
        return DB::transaction(function () use ($batchNumber, $quantity, $expiryDate, $purchasePrice) {
            $batch = $this->batches()->firstOrNew(['batch_number' => $batchNumber]);
            $batch->quantity = ($batch->quantity ?? 0) + $quantity;
            $batch->expiry_date = $expiryDate;
            $batch->purchase_price = $purchasePrice ?? $batch->purchase_price;
            $batch->save();

            $this->stockMovements()->create([
                'batch_id' => $batch->id,
                'type' => StockMovement::TYPE_IN,
                'quantity' => $quantity,
                'unit_price' => $purchasePrice,
                'reference' => $batchNumber,
            ]);

            return $batch;
        });
    }

    /**
     * Sell stock for this medicine, deducting from the earliest expiring
     * batches first unless a specific batch is given.
     *
     * @throws ValidationException when there is not enough stock.
     */
    public function sell(int $quantity, ?int $batchId = null, ?float $unitPrice = null): void
    {
        DB::transaction(function () use ($quantity, $batchId, $unitPrice) {
            $remaining = $quantity;
            $price = $unitPrice ?? $this->price;

            $batches = $this->batches()
                ->when($batchId, fn ($query, $id) => $query->where('id', $id))
                ->where('quantity', '>', 0)
                ->orderBy('expiry_date')
                ->lockForUpdate()
                ->get();

            $available = (int) $batches->sum('quantity');

            if ($available < $remaining) {
                throw ValidationException::withMessages([
                    'quantity' => __('app.error.not_enough_stock', [
                        'name' => $this->name,
                        'available' => $available,
                        'requested' => $remaining,
                    ]),
                ]);
            }

            foreach ($batches as $batch) {
                if ($remaining <= 0) {
                    break;
                }

                $deducted = min($batch->quantity, $remaining);
                $batch->decrement('quantity', $deducted);
                $remaining -= $deducted;

                $this->stockMovements()->create([
                    'batch_id' => $batch->id,
                    'type' => StockMovement::TYPE_OUT,
                    'quantity' => $deducted,
                    'unit_price' => $price,
                    'reference' => $batch->batch_number,
                ]);
            }
        });
    }
}
