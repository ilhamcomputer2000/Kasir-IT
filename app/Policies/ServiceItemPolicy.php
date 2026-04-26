<?php

namespace App\Policies;

use App\Models\ServiceItem;
use App\Models\User;

class ServiceItemPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['super_user', 'super_admin']);
    }

    public function view(User $user, ServiceItem $serviceItem): bool
    {
        return $user->hasAnyRole(['super_user', 'super_admin']);
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['super_user', 'super_admin']);
    }

    public function update(User $user, ServiceItem $serviceItem): bool
    {
        return $user->hasAnyRole(['super_user', 'super_admin']);
    }

    public function delete(User $user, ServiceItem $serviceItem): bool
    {
        return $user->hasAnyRole(['super_user', 'super_admin']);
    }
}
