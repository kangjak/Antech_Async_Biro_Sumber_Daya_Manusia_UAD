<?php

namespace App\Policies;

use App\Models\Employee;
use App\Models\EmployeeRequest;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class EmployeeRequestPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role_name, ['admin', 'hr', 'supervisor', 'unit_head', 'employee']);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, EmployeeRequest $request): bool
    {
        // Admin & HR: all requests
        if (in_array($user->role_name, ['admin', 'hr'])) {
            return true;
        }

        $employee = $request->employee;

        // Supervisor/Unit head: subordinates or same unit
        if (in_array($user->role_name, ['supervisor', 'unit_head'])) {
            return $employee->unit_id === $user->role_unit_id
                || $employee->supervisor_id === $user->employee_id;
        }

        // Employee: own request only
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
    public function update(User $user, EmployeeRequest $request): bool
    {
        // Admin & HR only
        return in_array($user->role_name, ['admin', 'hr']);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, EmployeeRequest $request): bool
    {
        return $user->role_name === 'admin';
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, EmployeeRequest $request): bool
    {
        return $user->role_name === 'admin';
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, EmployeeRequest $request): bool
    {
        return false;
    }
}
