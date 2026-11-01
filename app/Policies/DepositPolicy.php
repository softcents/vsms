<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Deposit;
use App\Models\User;

final class DepositPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Deposit $deposit): bool
    {
        return $user->isAdmin()
            || $user->id === $deposit->user_id
            || ($user->isSp() && ($deposit->sp_id === $user->id || $deposit->user?->parent_id === $user->id));
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Deposit $deposit): bool
    {
        return $user->isAdmin() || $user->id === $deposit->user_id;
    }

    public function delete(User $user, Deposit $deposit): bool
    {
        return $user->isAdmin() || $user->id === $deposit->user_id;
    }
}
