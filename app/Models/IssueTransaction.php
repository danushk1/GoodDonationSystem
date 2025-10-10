<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IssueTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'total_items',
        'transaction_date',
        'status',
    ];

    protected $casts = [
        'transaction_date' => 'date',
        'total_items' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(IssueItem::class, 'issue_transaction_id');
    }
}