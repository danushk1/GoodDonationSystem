<?php

namespace App\Services;

use App\Models\IssueTransaction;
use App\Models\IssueItem;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class IssueService
{
    public function __construct(private InventoryService $inventoryService)
    {
    }

    public function createIssue(array $data, User $user): IssueTransaction
    {

        DB::beginTransaction();
        try {
            $totalItems = array_sum(array_column($data['items'], 'quantity'));
            Log::info('Creating issue transaction', [
                'user_id' => $user->id,
                'total_items' => $totalItems,
                'items' => $data['items'],
                'transaction_date' => $data['transaction_date'],
            ]);

            // Check monthly limit
            $monthlyTotal = $this->getMonthlyTotal($data['user_id']);

            if ($monthlyTotal > 100) {
                throw new Exception('Monthly issue limit exceeded (100 items). Current: ' . $monthlyTotal);
            }

            // Create transaction
            $transaction = IssueTransaction::create([
                'user_id' => $data['user_id'],
                'total_items' => $totalItems,
                'transaction_date' => $data['transaction_date'],
                'status' => 'completed',
            ]);

            // Process each item
            foreach ($data['items'] as $index => $item) {
                $productId = $item['product_id'];
                $quantity = $item['quantity'];

                // Check stock
                $availableStock = $this->inventoryService->getStock($productId);
                Log::info('Checking stock for item', [
                    'product_id' => $productId,
                    'requested_quantity' => $quantity,
                    'available_stock' => $availableStock,
                    'item_index' => $index,
                ]);

                if ($availableStock === null) {
                    throw new Exception("No inventory record found for product ID {$productId}.");
                }

                if ($availableStock < $quantity) {
                    throw new Exception("Insufficient stock for product ID {$productId}. Available: {$availableStock}, Requested: {$quantity}");
                }

                // Create issue item
                IssueItem::create([
                    'issue_transaction_id' => $transaction->id,
                    'product_id' => $productId,
                    'quantity' => $quantity,
                ]);

                // Update inventory
                $this->inventoryService->updateStock($productId, $quantity, 'subtract');
            }

            DB::commit();
            Log::info("Issue transaction {$transaction->id} created successfully for user {$user->id}");
            return $transaction;

        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Issue creation failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => $user->id,
                'data' => $data,
            ]);
            throw $e;
        }
    }

    private function getMonthlyTotal(int $userId): int
    {

$transactionIds = IssueTransaction::where('user_id', $userId)->pluck('id');

$issueItemCount = IssueItem::whereIn('issue_transaction_id', $transactionIds)->count();

        
        return $issueItemCount;
    }

    public function getUserHistory(int $userId)
    {
        return IssueTransaction::where('user_id', $userId)
            ->with(['items.product', 'user'])
            ->orderBy('transaction_date', 'desc')
            ->paginate(10);
    }
}