<?php

namespace App\Policies;

use App\Models\ReminderTemplate;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ReminderTemplatePolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, ReminderTemplate $template): bool
    {
        if ($user->is_admin) {
            return true;
        }
        return $template->user_id === null || $template->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, ReminderTemplate $template): bool
    {
        if ($user->is_admin) {
            return true;
        }
        return $template->user_id === $user->id;
    }

    public function delete(User $user, ReminderTemplate $template): bool
    {
        if ($user->is_admin) {
            return true;
        }
        return $template->user_id === $user->id;
    }
}
