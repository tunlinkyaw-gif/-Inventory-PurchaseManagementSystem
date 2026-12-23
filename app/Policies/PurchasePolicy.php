<?php

namespace App\Policies;

use App\Enums\PurchaseStatus;
use App\Enums\UserRole;
use App\Models\Purchase;
use App\Models\User;

class PurchasePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function update(User $user, Purchase $purchase): bool
    {
        return $purchase->status === PurchaseStatus::Draft
            && ($user->role === UserRole::Owner || $purchase->created_by === $user->id);
    }

    public function receive(User $user, Purchase $purchase): bool
    {
        return $purchase->status === PurchaseStatus::Draft
            && ($user->role === UserRole::Owner || $purchase->created_by === $user->id);
    }

    public function cancel(User $user, Purchase $purchase): bool
    {
        return $this->update($user, $purchase);
    }
}
