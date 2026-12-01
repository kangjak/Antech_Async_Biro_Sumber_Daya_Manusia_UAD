<?php

namespace App\Policies;

use App\Models\Application;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ApplicationPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role_name, ['admin', 'hr']);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Application $application): bool
    {
        // Everyone can view their own application
        if ($user->employee_id && $application->employee_id === $user->employee_id) {
            return true;
        }

        // Admin & HR: all applications
        return in_array($user->role_name, ['admin', 'hr']);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Employee can apply to vacancy
        return $user->employee_id !== null;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Application $application): bool
    {
        // Employee can update own application if not decided
        if ($user->employee_id === $application->employee_id && $application->status !== 'decided') {
            return true;
        }

        // Admin & HR: all applications
        return in_array($user->role_name, ['admin', 'hr']);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Application $application): bool
    {
        // Employee can delete own application if not decided
        if ($user->employee_id === $application->employee_id && $application->status !== 'decided') {
            return true;
        }

        // Admin: all applications
        return $user->role_name === 'admin';
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Application $application): bool
    {
        return $user->role_name === 'admin';
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Application $application): bool
    {
        return false;
    }
}
