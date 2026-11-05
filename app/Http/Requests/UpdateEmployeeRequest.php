<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('employee'));
    }

    public function rules(): array
    {
        $employeeId = $this->route('employee')->id;

        return [
            'nip' => ['required', 'string', 'max:255', 'unique:employees,nip,' . $employeeId],
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:employees,email,' . $employeeId],
            'phone' => ['nullable', 'string', 'max:20'],
            'birth_date' => ['nullable', 'date'],
            'gender' => ['nullable', 'in:male,female'],
            'unit_id' => ['required', 'exists:unit,id'],
            'employment_status' => ['required', 'in:active,inactive,retired'],
            'highest_education' => ['nullable', 'string', 'max:255'],
        ];
    }
}
