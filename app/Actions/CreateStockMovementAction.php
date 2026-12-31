<?php

namespace App\Actions;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;


class CreateStockMovementAction
{
    public function execute(
        Product $product,
        int $quantity
    ): StockMovement {
        return DB::transaction(function () use ($product, $quantity) {
            Product::whereKey($product->id)
                ->lockForUpdate()
                ->firstOrFail();

            $stocks = $product->stockMovements()->sum('quantity');

            if ($stocks + $quantity < 0) {
                throw ValidationException::withMessages([
                    'quantity' => 'Brak wystarczającej ilości sztuk.',
                ]);
            }

            $stockMovement = $product->stockMovements()->create([
                'quantity' => $quantity,
            ]);

            return $stockMovement;
        }, 3);
    }
}
