<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\EmployeeRequest;
use App\Models\RequestType;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeRequestControllerTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role, array $attributes = []): User
    {
        return User::factory()->create(array_merge(['role_name' => $role], $attributes));
    }

    private function createRequest(array $attributes = []): EmployeeRequest
    {
        $unit = Unit::factory()->create();
        $employee = Employee::factory()->create(['unit_id' => $unit->id]);
        $requestType = RequestType::factory()->create();

        return EmployeeRequest::factory()->create(array_merge([
            'employee_id' => $employee->id,
            'request_type_id' => $requestType->id,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDay()->toDateString(),
            'total_hours' => 8,
            'reason' => 'Test reason',
            'approver_id' => null,
            'status' => 'Menunggu',
            'submitted_at' => now(),
            'decided_at' => null,
            'decision_note' => null,
        ], $attributes));
    }

    public function test_admin_can_view_all_requests(): void
    {
        $request1 = $this->createRequest();
        $request2 = $this->createRequest();

        $this->actingAs($this->user('admin'))
            ->get('/employee_requests')
            ->assertOk()
            ->assertSee($request1->employee->full_name)
            ->assertSee($request2->employee->full_name);
    }

    public function test_hr_can_view_all_requests(): void
    {
        $request1 = $this->createRequest();
        $request2 = $this->createRequest();

        $this->actingAs($this->user('hr'))
            ->get('/employee_requests')
            ->assertOk()
            ->assertSee($request1->employee->full_name)
            ->assertSee($request2->employee->full_name);
    }

    public function test_supervisor_can_view_own_unit_requests(): void
    {
        $ownUnit = Unit::factory()->create();
        $otherUnit = Unit::factory()->create();

        $ownEmployee = Employee::factory()->create(['unit_id' => $ownUnit->id]);
        $otherEmployee = Employee::factory()->create(['unit_id' => $otherUnit->id]);

        $requestType = RequestType::factory()->create();

        $ownRequest = $this->createRequest([
            'employee_id' => $ownEmployee->id,
            'request_type_id' => $requestType->id,
        ]);

        $otherRequest = $this->createRequest([
            'employee_id' => $otherEmployee->id,
            'request_type_id' => $requestType->id,
        ]);

        $supervisor = $this->user('supervisor', [
            'role_unit_id' => $ownUnit->id,
            'employee_id' => $ownEmployee->id,
        ]);

        $this->actingAs($supervisor)
            ->get('/employee_requests')
            ->assertOk()
            ->assertSee($ownRequest->employee->full_name)
            ->assertDontSee($otherRequest->employee->full_name);
    }

    public function test_employee_can_view_own_request(): void
    {
        $unit = Unit::factory()->create();
        $ownEmployee = Employee::factory()->create(['unit_id' => $unit->id]);
        $otherEmployee = Employee::factory()->create(['unit_id' => $unit->id]);

        $requestType = RequestType::factory()->create();

        $ownRequest = $this->createRequest([
            'employee_id' => $ownEmployee->id,
            'request_type_id' => $requestType->id,
        ]);

        $otherRequest = $this->createRequest([
            'employee_id' => $otherEmployee->id,
            'request_type_id' => $requestType->id,
        ]);

        $employeeUser = $this->user('employee', ['employee_id' => $ownEmployee->id]);

        $this->actingAs($employeeUser)
            ->get('/employee_requests')
            ->assertOk()
            ->assertSee($ownRequest->employee->full_name)
            ->assertDontSee($otherRequest->employee->full_name);
    }

    public function test_employee_can_view_own_request_detail(): void
    {
        $unit = Unit::factory()->create();
        $ownEmployee = Employee::factory()->create(['unit_id' => $unit->id]);
        $requestType = RequestType::factory()->create();

        $request = $this->createRequest([
            'employee_id' => $ownEmployee->id,
            'request_type_id' => $requestType->id,
            'reason' => 'Special reason',
        ]);

        $employeeUser = $this->user('employee', ['employee_id' => $ownEmployee->id]);

        $this->actingAs($employeeUser)
            ->get('/employee_requests/'.$request->id)
            ->assertOk()
            ->assertSee('Special reason');
    }

    public function test_unauthorized_access_returns_403(): void
    {
        $this->actingAs($this->user('guest'))
            ->get('/employee_requests')
            ->assertForbidden();
    }

    public function test_non_admin_cannot_create_request(): void
    {
        $unit = Unit::factory()->create();
        $employee = Employee::factory()->create(['unit_id' => $unit->id]);

        $this->actingAs($this->user('employee', ['employee_id' => $employee->id]))
            ->get('/employee_requests/create')
            ->assertForbidden();
    }

    public function test_admin_can_access_create_form(): void
    {
        $this->actingAs($this->user('admin'))
            ->get('/employee_requests/create')
            ->assertOk();
    }

    public function test_hr_can_access_create_form(): void
    {
        $this->actingAs($this->user('hr'))
            ->get('/employee_requests/create')
            ->assertOk();
    }

    public function test_store_validates_required_fields(): void
    {
        $this->actingAs($this->user('admin'))
            ->post('/employee_requests', [])
            ->assertSessionHasErrors(['employee_id', 'request_type_id', 'start_date', 'end_date', 'total_hours', 'reason']);
    }

    public function test_store_validates_end_date_after_start_date(): void
    {
        $unit = Unit::factory()->create();
        $employee = Employee::factory()->create(['unit_id' => $unit->id]);
        $requestType = RequestType::factory()->create();

        $this->actingAs($this->user('admin'))
            ->post('/employee_requests', [
                'employee_id' => $employee->id,
                'request_type_id' => $requestType->id,
                'start_date' => '2026-12-15',
                'end_date' => '2026-12-10',
                'total_hours' => 8,
                'reason' => 'Test',
            ])
            ->assertSessionHasErrors(['end_date']);
    }

    public function test_store_validates_hours_greater_than_zero(): void
    {
        $unit = Unit::factory()->create();
        $employee = Employee::factory()->create(['unit_id' => $unit->id]);
        $requestType = RequestType::factory()->create();

        $this->actingAs($this->user('admin'))
            ->post('/employee_requests', [
                'employee_id' => $employee->id,
                'request_type_id' => $requestType->id,
                'start_date' => '2026-12-10',
                'end_date' => '2026-12-15',
                'total_hours' => 0,
                'reason' => 'Test',
            ])
            ->assertSessionHasErrors(['total_hours']);
    }

    public function test_store_succeeds_with_valid_data(): void
    {
        $unit = Unit::factory()->create();
        $employee = Employee::factory()->create(['unit_id' => $unit->id]);
        $requestType = RequestType::factory()->create();

        $this->actingAs($this->user('admin'))
            ->post('/employee_requests', [
                'employee_id' => $employee->id,
                'request_type_id' => $requestType->id,
                'start_date' => '2026-12-10',
                'end_date' => '2026-12-15',
                'total_hours' => 8,
                'reason' => 'Annual leave request',
            ])
            ->assertRedirect('/employee_requests')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('employee_request', [
            'employee_id' => $employee->id,
            'request_type_id' => $requestType->id,
            'reason' => 'Annual leave request',
        ]);
        $this->assertDatabaseHas('activity_logs', ['action' => 'created']);
    }

    public function test_update_validates_required_fields(): void
    {
        $request = $this->createRequest();

        $this->actingAs($this->user('admin'))
            ->put('/employee_requests/'.$request->id, [])
            ->assertSessionHasErrors(['employee_id', 'request_type_id', 'start_date', 'end_date', 'total_hours', 'reason']);
    }

    public function test_update_succeeds_with_valid_data(): void
    {
        $request = $this->createRequest();
        $unit = Unit::factory()->create();
        $newEmployee = Employee::factory()->create(['unit_id' => $unit->id]);

        $this->actingAs($this->user('admin'))
            ->put('/employee_requests/'.$request->id, [
                'employee_id' => $newEmployee->id,
                'request_type_id' => $request->request_type_id,
                'start_date' => '2026-12-20',
                'end_date' => '2026-12-25',
                'total_hours' => 12,
                'reason' => 'Updated reason',
            ])
            ->assertRedirect('/employee_requests')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('employee_request', [
            'id' => $request->id,
            'employee_id' => $newEmployee->id,
            'total_hours' => 12,
            'reason' => 'Updated reason',
        ]);
        $this->assertDatabaseHas('activity_logs', ['action' => 'updated']);
    }

    public function test_supervisor_cannot_update_request(): void
    {
        $request = $this->createRequest();
        $supervisor = $this->user('supervisor', [
            'employee_id' => $request->employee->id,
        ]);

        $this->actingAs($supervisor)
            ->put('/employee_requests/'.$request->id, [
                'employee_id' => $request->employee_id,
                'request_type_id' => $request->request_type_id,
                'start_date' => $request->start_date->toDateString(),
                'end_date' => $request->end_date->toDateString(),
                'total_hours' => 8,
                'reason' => 'Updated',
            ])
            ->assertForbidden();
    }

    public function test_delete_requires_admin_role(): void
    {
        $request = $this->createRequest();

        $this->actingAs($this->user('hr'))
            ->delete('/employee_requests/'.$request->id)
            ->assertForbidden();

        $this->assertDatabaseHas('employee_request', ['id' => $request->id]);
    }

    public function test_admin_can_delete_request(): void
    {
        $request = $this->createRequest();

        $this->actingAs($this->user('admin'))
            ->delete('/employee_requests/'.$request->id)
            ->assertRedirect('/employee_requests')
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('employee_request', ['id' => $request->id]);
    }

    public function test_delete_preserves_audit_trail(): void
    {
        $request = $this->createRequest();
        $entityId = $request->id;

        $this->actingAs($this->user('admin'))
            ->delete('/employee_requests/'.$request->id);

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'deleted',
            'entity_id' => $entityId,
        ]);
    }

    public function test_pagination_works(): void
    {
        for ($i = 0; $i < 20; $i++) {
            $this->createRequest();
        }

        $this->actingAs($this->user('admin'))
            ->get('/employee_requests')
            ->assertOk();
    }
}
