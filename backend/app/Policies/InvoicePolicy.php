<?php

namespace App\Policies;

use App\Models\Invoice;
use App\Models\User;

class InvoicePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view-any invoice');
    }

    public function view(User $user, Invoice $invoice): bool
    {
        return $user->can('view invoice');
    }

    public function create(User $user): bool
    {
        return $user->can('create invoice');
    }

    public function update(User $user, Invoice $invoice): bool
    {
        return $user->can('update invoice');
    }

    public function delete(User $user, Invoice $invoice): bool
    {
        return $user->can('delete invoice');
    }

    public function restore(User $user, Invoice $invoice): bool
    {
        return $user->can('restore invoice');
    }

    public function forceDelete(User $user, Invoice $invoice): bool
    {
        return $user->can('force-delete invoice');
    }
}
