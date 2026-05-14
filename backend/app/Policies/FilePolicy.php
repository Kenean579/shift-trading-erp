<?php

namespace App\Policies;

use App\Models\File;
use App\Models\User;

class FilePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view-any file');
    }

    public function view(User $user, File $file): bool
    {
        return $user->can('view file');
    }

    public function create(User $user): bool
    {
        return $user->can('create file');
    }

    public function update(User $user, File $file): bool
    {
        return $user->can('update file');
    }

    public function delete(User $user, File $file): bool
    {
        return $user->can('delete file');
    }

    public function restore(User $user, File $file): bool
    {
        return $user->can('restore file');
    }

    public function forceDelete(User $user, File $file): bool
    {
        return $user->can('force-delete file');
    }
}
