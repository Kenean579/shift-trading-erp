<?php

namespace App\Policies;

use App\Models\SalesOrder;
use App\Models\User;

class SalesOrderPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view-any sales order');
    }

    public function view(User $user, SalesOrder $salesOrder): bool
    {
        return $user->can('view sales order');
    }

    public function create(User $user): bool
    {
        return $user->can('create sales order');
    }

    public function update(User $user, SalesOrder $salesOrder): bool
    {
        return $user->can('update sales order');
    }

    public function delete(User $user, SalesOrder $salesOrder): bool
    {
        return $user->can('delete sales order');
    }

    public function restore(User $user, SalesOrder $salesOrder): bool
    {
        return $user->can('restore sales order');
    }

    public function forceDelete(User $user, SalesOrder $salesOrder): bool
    {
        return $user->can('force-delete sales order');
    }
}
