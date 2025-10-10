<?php

namespace App\Policies;

use App\Models\DonationTransaction;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class DonationTransactionPolicy
{
    use HandlesAuthorization;

    public function before(User $user, $ability)
    {
        if ($user->hasRole('admin')) {
            return true;
        }
    }

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view-donations');
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'donator']) || $user->hasPermissionTo('create-donations');
    }

    public function view(User $user, DonationTransaction $donationTransaction): bool
    {
        return $user->hasPermissionTo('view-donations') || $user->id === $donationTransaction->user_id;
    }

    public function update(User $user, DonationTransaction $donationTransaction): bool
    {
        return $user->hasPermissionTo('edit-donations');
    }

    public function delete(User $user, DonationTransaction $donationTransaction): bool
    {
        return $user->hasPermissionTo('delete-donations');
    }
}