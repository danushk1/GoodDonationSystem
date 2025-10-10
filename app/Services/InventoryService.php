<?php

namespace App\Services;

use App\Models\Product;
use Exception;
use Illuminate\Support\Facades\Log;

class InventoryService
{
    public function getStock(int $productId): ?int
    {
        $product = Product::with('inventory')->find($productId);
        if (!$product) {
            throw new Exception("Product ID {$productId} not found.");
        }
        return $product->inventory->quantity ?? null;
    }

    public function updateStock(int $productId, int $quantity, string $operation): void
    {
        $product = Product::with('inventory')->find($productId);
        if (!$product) {
            throw new Exception("Product ID {$productId} not found.");
        }
        if (!$product->inventory) {
            throw new Exception("No inventory record for product ID {$productId}.");
        }

        $newQuantity = $operation === 'subtract'
            ? $product->inventory->quantity - $quantity
            : $product->inventory->quantity + $quantity;

        if ($newQuantity < 0) {
            throw new Exception("Cannot reduce stock below 0 for product ID {$productId}.");
        }

        $product->inventory->update(['quantity' => $newQuantity]);
        Log::info('Stock updated', [
            'product_id' => $productId,
            'operation' => $operation,
            'quantity' => $quantity,
            'new_quantity' => $newQuantity,
        ]);
    }
public function getLowStockProducts(int $threshold = 5): array
    {
        return Product::whereHas('inventory', function ($query) use ($threshold) {
            $query->where('quantity', '<', $threshold);
        })->with('inventory')->get()->toArray();
    }
}