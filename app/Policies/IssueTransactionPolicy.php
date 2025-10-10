<?php

namespace App\Policies;

use App\Models\IssueTransaction;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class IssueTransactionPolicy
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
        return $user->hasPermissionTo('view-issues');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create-issues');
    }

    public function view(User $user, IssueTransaction $issueTransaction): bool
    {
        return $user->hasPermissionTo('view-issues') || $user->id === $issueTransaction->user_id;
    }

    public function update(User $user, IssueTransaction $issueTransaction): bool
    {
        return $user->hasPermissionTo('edit-issues');
    }

    public function delete(User $user, IssueTransaction $issueTransaction): bool
    {
        return $user->hasPermissionTo('delete-issues');
    }
}