<?php

namespace App\Policies;

use App\Models\Supplier;
use App\Models\User;

class SupplierPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view-any supplier');
    }

    public function view(User $user, Supplier $supplier): bool
    {
        return $user->can('view supplier');
    }

    public function create(User $user): bool
    {
        return $user->can('create supplier');
    }

    public function update(User $user, Supplier $supplier): bool
    {
        return $user->can('update supplier');
    }

    public function delete(User $user, Supplier $supplier): bool
    {
        return $user->can('delete supplier');
    }

    public function restore(User $user, Supplier $supplier): bool
    {
        return $user->can('restore supplier');
    }

    public function forceDelete(User $user, Supplier $supplier): bool
    {
        return $user->can('force-delete supplier');
    }
}
