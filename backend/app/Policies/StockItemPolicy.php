<?php

namespace App\Policies;

use App\Models\StockItem;
use App\Models\User;

class StockItemPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('view-any stock item');
    }

    public function view(User $user, StockItem $stockItem): bool
    {
        return $user->can('view stock item');
    }

    public function create(User $user): bool
    {
        return $user->can('create stock item');
    }

    public function update(User $user, StockItem $stockItem): bool
    {
        return $user->can('update stock item');
    }

    public function delete(User $user, StockItem $stockItem): bool
    {
        return $user->can('delete stock item');
    }
}
