<?php

namespace App\Policies;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class EmployeePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role_name, ['admin', 'hr', 'supervisor', 'unit_head']);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Employee $employee): bool
    {
        // Admin & HR: all employees
        if (in_array($user->role_name, ['admin', 'hr'])) {
            return true;
        }

        // Supervisor/Unit head: same unit or subordinates
        if (in_array($user->role_name, ['supervisor', 'unit_head'])) {
            return $employee->unit_id === $user->role_unit_id 
                || $employee->supervisor_id === $user->employee_id;
        }

        // Employee: own record only
        return $user->employee_id === $employee->id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return in_array($user->role_name, ['admin', 'hr']);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Employee $employee): bool
    {
        // Admin & HR: all employees
        if (in_array($user->role_name, ['admin', 'hr'])) {
            return true;
        }

        // Supervisor/Unit head: same unit only
        if (in_array($user->role_name, ['supervisor', 'unit_head'])) {
            return $employee->unit_id === $user->role_unit_id;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Employee $employee): bool
    {
        return $user->role_name === 'admin';
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Employee $employee): bool
    {
        return $user->role_name === 'admin';
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Employee $employee): bool
    {
        return false; // ponytail: never allow hard delete, add soft delete when audit requires it
    }
}
