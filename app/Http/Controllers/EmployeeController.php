<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\ActivityLog;
use App\Models\Employee;
use App\Models\Unit;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Employee::class);

        $employees = Employee::with('unit')
            ->when(!in_array(auth()->user()->role_name, ['admin', 'hr']), function ($query) {
                $user = auth()->user();
                if (in_array($user->role_name, ['supervisor', 'unit_head'])) {
                    $query->where(function ($q) use ($user) {
                        $q->where('unit_id', $user->role_unit_id)
                          ->orWhere('supervisor_id', $user->employee_id);
                    });
                } else {
                    $query->where('id', $user->employee_id);
                }
            })
            ->paginate(15);

        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        $this->authorize('create', Employee::class);

        $units = Unit::where('is_active', true)->get();

        return view('employees.create', compact('units'));
    }

    public function store(StoreEmployeeRequest $request)
    {
        $employee = Employee::create($request->validated());
        ActivityLog::create([
            'actor_id' => auth()->id(),
            'action' => 'created',
            'entity_type' => Employee::class,
            'entity_id' => $employee->id,
            'details' => 'Employee created',
            'ip_address' => $request->ip(),
            'created_at' => now(),
        ]);

        return redirect()->route('employees.index')
            ->with('success', 'Employee created successfully.');
    }

    public function show(Employee $employee)
    {
        $this->authorize('view', $employee);

        $employee->load('unit', 'supervisor');

        return view('employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        $this->authorize('update', $employee);

        $units = Unit::where('is_active', true)->get();

        return view('employees.edit', compact('employee', 'units'));
    }

    public function update(UpdateEmployeeRequest $request, Employee $employee)
    {
        $employee->update($request->validated());
        ActivityLog::create([
            'actor_id' => auth()->id(),
            'action' => 'updated',
            'entity_type' => Employee::class,
            'entity_id' => $employee->id,
            'details' => 'Employee updated',
            'ip_address' => $request->ip(),
            'created_at' => now(),
        ]);

        return redirect()->route('employees.index')
            ->with('success', 'Employee updated successfully.');
    }

    public function destroy(Employee $employee)
    {
        $this->authorize('delete', $employee);

        $entityId = $employee->id;
        $employee->delete();
        ActivityLog::create([
            'actor_id' => auth()->id(),
            'action' => 'deleted',
            'entity_type' => Employee::class,
            'entity_id' => $entityId,
            'details' => 'Employee deleted',
            'ip_address' => request()->ip(),
            'created_at' => now(),
        ]);

        return redirect()->route('employees.index')
            ->with('success', 'Employee deleted successfully.');
    }
}
