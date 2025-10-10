<?php

namespace App\Services;

use App\Models\DonationTransaction;
use App\Models\DonationItem;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DonationService
{
    public function __construct(private InventoryService $inventoryService)
    {
    }

    public function createDonation(array $data, User $user): DonationTransaction
    {
        DB::beginTransaction();
        try {
            $totalItems = array_sum(array_column($data['items'], 'quantity'));
            Log::info('Creating donation transaction', [
                'user_id' => $user->id,
                'total_items' => $totalItems,
                'items' => $data['items'],
                'transaction_date' => $data['transaction_date'],
                'status' => 'completed',
            ]);

            $transaction = DonationTransaction::create([
                'user_id' => $data['user_id'],
                'total_items' => $totalItems,
                'transaction_date' => $data['transaction_date'],
                'status' => 'completed', // Added to match potential schema
            ]);

            foreach ($data['items'] as $index => $item) {
                Log::info('Creating donation item', [
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'item_index' => $index,
                ]);

                DonationItem::create([
                    'donation_transaction_id' => $transaction->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                ]);
                $this->inventoryService->updateStock($item['product_id'], $item['quantity'], 'add');
            }

            DB::commit();
            Log::info("Donation transaction {$transaction->id} created successfully for user {$user->id}");
            return $transaction;
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Donation creation failed', [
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
        $total = DonationTransaction::where('user_id', $userId)
            ->whereMonth('transaction_date', now()->month)
            ->whereYear('transaction_date', now()->year)
            ->sum('total_items');

        Log::info('Calculated monthly total', [
            'user_id' => $userId,
            'month' => now()->month,
            'year' => now()->year,
            'total' => $total,
        ]);

        return $total;
    }

    public function getTopDonators(): \Illuminate\Support\Collection
{
    return User::whereHas('donationTransactions', function ($query) {
            $query->whereMonth('transaction_date', now()->month)
                  ->whereYear('transaction_date', now()->year);
        })
        ->withSum(['donationTransactions' => function ($query) {
            $query->whereMonth('transaction_date', now()->month)
                  ->whereYear('transaction_date', now()->year);
        }], 'total_items')
        ->orderByDesc('donation_transactions_sum_total_items')
        ->take(5)
        ->get()
        ->map(fn($user) => (object)[
            'donator' => $user,
            'total' => $user->donation_transactions_sum_total_items
        ]);
}



 public function getTopDonatedProducts(): \Illuminate\Support\Collection
{
    return DonationItem::selectRaw('product_id, sum(quantity) as total')
        ->groupBy('product_id')
        ->orderByDesc('total')
        ->with('product')
        ->take(5)
        ->get()
        ->map(fn($item) => (object)[
            'label' => $item->product->name,
            'data' => $item->total
        ]);
}




}