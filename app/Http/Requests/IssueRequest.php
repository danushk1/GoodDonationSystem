<?php

namespace App\Http\Requests;

use App\Models\IssueItem;
use App\Models\IssueTransaction;
use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class IssueRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = Auth::user();
        $hasAdmin = $user ? $user->hasRole('admin') : false;
        $hasIssuer = $user ? $user->hasRole('issuer') : false;
        $result = $user && $user->hasAnyRole(['admin', 'issuer']);

        Log::info('IssueRequest authorize', [
            'user_id' => $user ? $user->id : null,
            'has_admin' => $hasAdmin,
            'has_issuer' => $hasIssuer,
            'result' => $result,
        ]);

        return $result;
    }

    public function rules(): array
{
    return [
        'items' => 'required|array|min:1|max:3',
        'items.*.product_id' => 'required|exists:products,id',
        'items.*.quantity' => [
            'required',
            'integer',
            'min:1',
            
            function ($attribute, $value, $fail) {
                $index = explode('.', $attribute)[1];
                $productId = $this->input("items.$index.product_id");

                if ($productId) {
                    $product = Product::with('inventory')->find($productId);
                    $availableStock = $product->inventory->quantity ?? 0;

                    // Stock check
                    if ($value > $availableStock) {
                        $fail("The quantity for product ID {$productId} exceeds available stock ({$availableStock}).");
                    }
                }
            },
        ],
        'transaction_date' => 'required|date',
'user_id' => 'required|exists:users,id',
        // Monthly limit check
        function ($attribute, $value, $fail) {
            $userId = $this->input('user_id');
            $transactionIds = IssueTransaction::where('user_id', $userId)->pluck('id');

$issueItemCount = IssueItem::whereIn('issue_transaction_id', $transactionIds)->count();

            if (($issueItemCount) > 100) {
                $fail("Monthly issue limit exceeded for this user (100 items). Current: " . $issueItemCount);
                return;
               
            }
        },
    ];
}

}