<?php
// app/Models/DonationItem.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class DonationItem extends Model
{
    use HasFactory;

    protected $fillable = ['donation_transaction_id', 'product_id', 'quantity'];

    public function donationTransaction()
    {
        return $this->belongsTo(DonationTransaction::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}