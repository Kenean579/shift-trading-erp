<?php

namespace App\Policies;

use App\Models\PurchaseOrder;
use App\Models\User;

class PurchaseOrderPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view-any purchase order');
    }

    public function view(User $user, PurchaseOrder $purchaseOrder): bool
    {
        return $user->can('view purchase order');
    }

    public function create(User $user): bool
    {
        return $user->can('create purchase order');
    }

    public function update(User $user, PurchaseOrder $purchaseOrder): bool
    {
        return $user->can('update purchase order');
    }

    public function delete(User $user, PurchaseOrder $purchaseOrder): bool
    {
        return $user->can('delete purchase order');
    }

    public function restore(User $user, PurchaseOrder $purchaseOrder): bool
    {
        return $user->can('restore purchase order');
    }

    public function forceDelete(User $user, PurchaseOrder $purchaseOrder): bool
    {
        return $user->can('force-delete purchase order');
    }
}
