<?php

namespace App\Policies;

use App\Models\Batch;
use App\Models\User;

class BatchPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('view-any batch');
    }

    public function view(User $user, Batch $batch): bool
    {
        return $user->can('view batch');
    }

    public function create(User $user): bool
    {
        return $user->can('create batch');
    }

    public function update(User $user, Batch $batch): bool
    {
        return $user->can('update batch');
    }

    public function delete(User $user, Batch $batch): bool
    {
        return $user->can('delete batch');
    }
}
