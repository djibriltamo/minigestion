<?php

namespace App\Policies;

use App\Enums\OrderStatus;
use App\Enums\Role;
use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(Role::User, Role::Admin);
    }

    public function create(User $user): bool
    {
        return $user->can('place-orders'); // on réutilise la Gate de l'étape 2
    }

    public function update(User $user, Order $order): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->hasRole(Role::User)
            && $order->user_id === $user->id
            && $order->status === OrderStatus::Pending;
    }

    public function cancel(User $user, Order $order): bool
    {
        return $this->update($user, $order);
    }

    public function delete(User $user, Order $order): bool
    {
        return $user->isAdmin();
    }
}
