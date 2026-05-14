<?php

namespace App\Policies;

use App\Models\Customer;
use App\Models\User;

class CustomerPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view-any customer');
    }

    public function view(User $user, Customer $customer): bool
    {
        return $user->can('view customer');
    }

    public function create(User $user): bool
    {
        return $user->can('create customer');
    }

    public function update(User $user, Customer $customer): bool
    {
        return $user->can('update customer');
    }

    public function delete(User $user, Customer $customer): bool
    {
        return $user->can('delete customer');
    }

    public function restore(User $user, Customer $customer): bool
    {
        return $user->can('restore customer');
    }

    public function forceDelete(User $user, Customer $customer): bool
    {
        return $user->can('force-delete customer');
    }
}
