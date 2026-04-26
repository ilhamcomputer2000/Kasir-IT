<?php

namespace App\Policies;

use App\Models\Sale;
use App\Models\User;

class SalePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['super_user', 'super_admin', 'user']);
    }

    public function view(User $user, Sale $sale): bool
    {
        if ($user->hasAnyRole(['super_user', 'super_admin'])) {
            return true;
        }

        return (int) $sale->user_id === (int) $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['super_user', 'super_admin', 'user']);
    }

    public function update(User $user, Sale $sale): bool
    {
        if ($sale->status === 'paid') {
            return $user->hasRole('super_user');
        }

        if ($user->hasAnyRole(['super_user', 'super_admin'])) {
            return true;
        }

        return (int) $sale->user_id === (int) $user->id;
    }

    public function delete(User $user, Sale $sale): bool
    {
        return $user->hasAnyRole(['super_user', 'super_admin']);
    }
}
