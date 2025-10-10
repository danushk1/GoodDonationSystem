<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $user_id
 * @property int $total_items
 * @property string $transaction_date
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\DonationItem> $items
 * @property-read int|null $items_count
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DonationTransaction newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DonationTransaction newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DonationTransaction query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DonationTransaction whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DonationTransaction whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DonationTransaction whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DonationTransaction whereTotalItems($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DonationTransaction whereTransactionDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DonationTransaction whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DonationTransaction whereUserId($value)
 * @mixin \Eloquent
 */
class DonationTransaction extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'total_items', 'transaction_date', 'status'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(DonationItem::class);
    }
}