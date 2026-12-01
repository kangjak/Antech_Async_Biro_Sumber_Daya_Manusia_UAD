<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmployeeRequestRequest;
use App\Http\Requests\UpdateEmployeeRequestRequest;
use App\Models\ActivityLog;
use App\Models\Employee;
use App\Models\EmployeeRequest;
use App\Models\RequestType;

class EmployeeRequestController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', EmployeeRequest::class);

        $requests = EmployeeRequest::with('employee', 'requestType')
            ->when(!in_array(auth()->user()->role_name, ['admin', 'hr']), function ($query) {
                $user = auth()->user();
                if (in_array($user->role_name, ['supervisor', 'unit_head'])) {
                    $query->whereHas('employee', function ($q) use ($user) {
                        $q->where(function ($inner) use ($user) {
                            $inner->where('unit_id', $user->role_unit_id)
                                  ->orWhere('supervisor_id', $user->employee_id);
                        });
                    });
                } else {
                    $query->where('employee_id', $user->employee_id);
                }
            })
            ->paginate(15);

        return view('employee_requests.index', compact('requests'));
    }

    public function create()
    {
        $this->authorize('create', EmployeeRequest::class);

        $employees = Employee::where('employment_status', 'active')
            ->get(['id', 'full_name']);
        $requestTypes = RequestType::where('is_active', true)->get(['id', 'name']);

        return view('employee_requests.create', compact('employees', 'requestTypes'));
    }

    public function store(StoreEmployeeRequestRequest $request)
    {
        $employeeRequest = EmployeeRequest::create($request->validated());
        ActivityLog::create([
            'actor_id' => auth()->id(),
            'action' => 'created',
            'entity_type' => EmployeeRequest::class,
            'entity_id' => $employeeRequest->id,
            'details' => 'Employee request created',
            'ip_address' => $request->ip(),
            'created_at' => now(),
        ]);

        return redirect()->route('employee_requests.index')
            ->with('success', 'Request created successfully.');
    }

    public function show(EmployeeRequest $employeeRequest)
    {
        $this->authorize('view', $employeeRequest);

        $employeeRequest->load('employee', 'requestType', 'approver');

        return view('employee_requests.show', compact('employeeRequest'));
    }

    public function edit(EmployeeRequest $employeeRequest)
    {
        $this->authorize('update', $employeeRequest);

        $employees = Employee::where('employment_status', 'active')->get(['id', 'full_name']);
        $requestTypes = RequestType::where('is_active', true)->get(['id', 'name']);

        return view('employee_requests.edit', compact('employeeRequest', 'employees', 'requestTypes'));
    }

    public function update(UpdateEmployeeRequestRequest $request, EmployeeRequest $employeeRequest)
    {
        $employeeRequest->update($request->validated());
        ActivityLog::create([
            'actor_id' => auth()->id(),
            'action' => 'updated',
            'entity_type' => EmployeeRequest::class,
            'entity_id' => $employeeRequest->id,
            'details' => 'Employee request updated',
            'ip_address' => $request->ip(),
            'created_at' => now(),
        ]);

        return redirect()->route('employee_requests.index')
            ->with('success', 'Request updated successfully.');
    }

    public function destroy(EmployeeRequest $employeeRequest)
    {
        $this->authorize('delete', $employeeRequest);

        $entityId = $employeeRequest->id;
        $employeeRequest->delete();
        ActivityLog::create([
            'actor_id' => auth()->id(),
            'action' => 'deleted',
            'entity_type' => EmployeeRequest::class,
            'entity_id' => $entityId,
            'details' => 'Employee request deleted',
            'ip_address' => request()->ip(),
            'created_at' => now(),
        ]);

        return redirect()->route('employee_requests.index')
            ->with('success', 'Request deleted successfully.');
    }
}
