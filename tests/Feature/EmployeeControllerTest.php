<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeControllerTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role, array $attributes = []): User
    {
        return User::factory()->create(array_merge(['role_name' => $role], $attributes));
    }

    public function test_admin_can_view_all_employees(): void
    {
        $unit = Unit::factory()->create();
        $employee1 = Employee::factory()->create(['unit_id' => $unit->id]);
        $employee2 = Employee::factory()->create(['unit_id' => $unit->id]);

        $this->actingAs($this->user('admin'))
            ->get('/employees')
            ->assertOk()
            ->assertSee($employee1->full_name)
            ->assertSee($employee2->full_name);
    }

    public function test_hr_can_view_all_employees(): void
    {
        $unit = Unit::factory()->create();
        $employee1 = Employee::factory()->create(['unit_id' => $unit->id]);
        $employee2 = Employee::factory()->create(['unit_id' => $unit->id]);

        $this->actingAs($this->user('hr'))
            ->get('/employees')
            ->assertOk()
            ->assertSee($employee1->full_name)
            ->assertSee($employee2->full_name);
    }

    public function test_supervisor_can_view_own_unit_employees(): void
    {
        $ownUnit = Unit::factory()->create();
        $otherUnit = Unit::factory()->create();

        $ownEmployee = Employee::factory()->create(['unit_id' => $ownUnit->id]);
        $otherEmployee = Employee::factory()->create(['unit_id' => $otherUnit->id]);

        $supervisor = $this->user('supervisor', [
            'role_unit_id' => $ownUnit->id,
            'employee_id' => $ownEmployee->id,
        ]);

        $this->actingAs($supervisor)
            ->get('/employees')
            ->assertOk()
            ->assertSee($ownEmployee->full_name)
            ->assertDontSee($otherEmployee->full_name);
    }

    public function test_employee_cannot_access_index(): void
    {
        $unit = Unit::factory()->create();
        $ownEmployee = Employee::factory()->create(['unit_id' => $unit->id]);

        $employeeUser = $this->user('employee', ['employee_id' => $ownEmployee->id]);

        $this->actingAs($employeeUser)
            ->get('/employees')
            ->assertForbidden();
    }

    public function test_employee_can_view_own_record_via_show(): void
    {
        $unit = Unit::factory()->create();
        $ownEmployee = Employee::factory()->create(['unit_id' => $unit->id]);

        $employeeUser = $this->user('employee', ['employee_id' => $ownEmployee->id]);

        $this->actingAs($employeeUser)
            ->get('/employees/'.$ownEmployee->id)
            ->assertOk()
            ->assertSee($ownEmployee->full_name);
    }

    public function test_unauthorized_access_returns_403(): void
    {
        $this->actingAs($this->user('guest'))
            ->get('/employees')
            ->assertForbidden();
    }

    public function test_create_validates_required_fields(): void
    {
        $this->actingAs($this->user('admin'))
            ->post('/employees', [])
            ->assertSessionHasErrors(['nip', 'full_name', 'email', 'unit_id', 'employment_status']);
    }

    public function test_create_succeeds_with_valid_data(): void
    {
        $unit = Unit::factory()->create();

        $this->actingAs($this->user('admin'))
            ->post('/employees', [
                'nip' => '123456789',
                'full_name' => 'John Doe',
                'email' => 'john@example.com',
                'unit_id' => $unit->id,
                'employment_status' => 'active',
            ])
            ->assertRedirect('/employees')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('employees', [
            'nip' => '123456789',
            'full_name' => 'John Doe',
            'email' => 'john@example.com',
            'unit_id' => $unit->id,
        ]);
        $this->assertDatabaseHas('activity_logs', ['action' => 'created']);
    }

    public function test_update_validates_required_fields(): void
    {
        $unit = Unit::factory()->create();
        $employee = Employee::factory()->create(['unit_id' => $unit->id]);

        $this->actingAs($this->user('admin'))
            ->put('/employees/'.$employee->id, [])
            ->assertSessionHasErrors(['nip', 'full_name', 'email', 'unit_id', 'employment_status']);
    }

    public function test_update_succeeds_with_valid_data(): void
    {
        $unit = Unit::factory()->create();
        $newUnit = Unit::factory()->create();
        $employee = Employee::factory()->create(['unit_id' => $unit->id]);

        $this->actingAs($this->user('admin'))
            ->put('/employees/'.$employee->id, [
                'nip' => $employee->nip,
                'full_name' => 'Updated Name',
                'email' => $employee->email,
                'unit_id' => $newUnit->id,
                'employment_status' => 'active',
            ])
            ->assertRedirect('/employees')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('employees', [
            'id' => $employee->id,
            'full_name' => 'Updated Name',
            'unit_id' => $newUnit->id,
        ]);
        $this->assertDatabaseHas('activity_logs', ['action' => 'updated']);
    }

    public function test_delete_requires_admin_role(): void
    {
        $unit = Unit::factory()->create();
        $employee = Employee::factory()->create(['unit_id' => $unit->id]);

        $this->actingAs($this->user('hr'))
            ->delete('/employees/'.$employee->id)
            ->assertForbidden();

        $this->assertDatabaseHas('employees', ['id' => $employee->id]);
    }

    public function test_admin_can_delete_employee(): void
    {
        $unit = Unit::factory()->create();
        $employee = Employee::factory()->create(['unit_id' => $unit->id]);

        $this->actingAs($this->user('admin'))
            ->delete('/employees/'.$employee->id)
            ->assertRedirect('/employees')
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('employees', ['id' => $employee->id]);
    }

    public function test_delete_preserves_audit_trail(): void
    {
        $unit = Unit::factory()->create();
        $employee = Employee::factory()->create(['unit_id' => $unit->id]);

        $this->actingAs($this->user('admin'))
            ->delete('/employees/'.$employee->id);

        // ponytail: employees table has no deleted_at; record deletion in activity_logs until SoftDeletes added.
        $this->assertDatabaseHas('activity_logs', [
            'action' => 'deleted',
            'entity_id' => $employee->id,
        ]);
    }
}
