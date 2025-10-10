<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IssueItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'issue_transaction_id',
        'product_id',
        'quantity',
    ];

    protected $casts = [
        'quantity' => 'integer',
    ];

    public function issueTransaction()
    {
        return $this->belongsTo(IssueTransaction::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}