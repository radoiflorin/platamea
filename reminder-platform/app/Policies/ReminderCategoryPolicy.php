<?php

namespace App\Policies;

use App\Models\ReminderCategory;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ReminderCategoryPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, ReminderCategory $category): bool
    {
        if ($user->is_admin) {
            return true;
        }
        return $category->user_id === null || $category->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, ReminderCategory $category): bool
    {
        if ($user->is_admin) {
            return true;
        }
        return $category->user_id === $user->id && ! $category->is_system;
    }

    public function delete(User $user, ReminderCategory $category): bool
    {
        if ($user->is_admin) {
            return true;
        }
        return $category->user_id === $user->id && ! $category->is_system;
    }
}
