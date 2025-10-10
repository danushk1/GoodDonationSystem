<?php

namespace App\Http\Requests;

use App\Models\DonationItem;
use App\Models\DonationTransaction;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class DonationRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = Auth::user();
        $hasAdmin = $user ? $user->hasRole('admin') : false;
        $hasDonator = $user ? $user->hasRole('donator') : false;
        $result = $user && $user->hasAnyRole(['admin', 'donator']);

        Log::info('DonationRequest authorize', [
            'user_id' => $user ? $user->id : null,
            'has_admin' => $hasAdmin,
            'has_donator' => $hasDonator,
            'result' => $result,
        ]);

        return $result;
    }

    public function rules(): array
    {
        return [
             'items' => [
            'required',
            'array',
            'min:1',
            function ($attribute, $value, $fail) {
                // Get the selected user from the request
                $userId = $this->input('user_id');

                

               $transactionIds = DonationTransaction::where('user_id', $userId)->pluck('id');

$donationItemCount = DonationItem::whereIn('donation_transaction_id', $transactionIds)->count();


                if ($donationItemCount > 300) {
                    $fail('Monthly donation limit exceeded for this user (300 items). Current: ' . $donationItemCount);
                    return;
                }
            },
        ],
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'transaction_date' => 'required|date',
            'user_id' => 'required|exists:users,id',
        ];
    }

    public function messages(): array
    {
        return [
            'items.*.quantity.min' => 'Quantity must be at least 1.',
            'items.*.product_id.exists' => 'Selected product is invalid.',
        ];
    }
}