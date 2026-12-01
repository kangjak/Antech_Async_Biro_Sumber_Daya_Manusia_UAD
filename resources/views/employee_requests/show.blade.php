<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Request Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-sm font-medium text-gray-500">Employee</h3>
                            <p class="mt-1 text-lg text-gray-900">{{ $employeeRequest->employee->full_name }}</p>
                        </div>

                        <div>
                            <h3 class="text-sm font-medium text-gray-500">Request Type</h3>
                            <p class="mt-1 text-lg text-gray-900">{{ $employeeRequest->requestType->name ?? '-' }}</p>
                        </div>

                        <div>
                            <h3 class="text-sm font-medium text-gray-500">Start Date</h3>
                            <p class="mt-1 text-lg text-gray-900">{{ $employeeRequest->start_date->format('M d, Y') }}</p>
                        </div>

                        <div>
                            <h3 class="text-sm font-medium text-gray-500">End Date</h3>
                            <p class="mt-1 text-lg text-gray-900">{{ $employeeRequest->end_date->format('M d, Y') }}</p>
                        </div>

                        <div>
                            <h3 class="text-sm font-medium text-gray-500">Hours</h3>
                            <p class="mt-1 text-lg text-gray-900">{{ $employeeRequest->total_hours }}</p>
                        </div>

                        <div>
                            <h3 class="text-sm font-medium text-gray-500">Status</h3>
                            <p class="mt-1">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $employeeRequest->status === 'approved' ? 'bg-green-100 text-green-800' : ($employeeRequest->status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                    {{ ucfirst($employeeRequest->status ?? 'pending') }}
                                </span>
                            </p>
                        </div>

                        <div class="md:col-span-2">
                            <h3 class="text-sm font-medium text-gray-500">Reason</h3>
                            <p class="mt-1 text-gray-900">{{ $employeeRequest->reason }}</p>
                        </div>

                        @if($employeeRequest->approver)
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">Approver</h3>
                                <p class="mt-1 text-lg text-gray-900">{{ $employeeRequest->approver->full_name }}</p>
                            </div>
                        @endif

                        @if($employeeRequest->decided_at)
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">Decision Date</h3>
                                <p class="mt-1 text-lg text-gray-900">{{ $employeeRequest->decided_at->format('M d, Y H:i') }}</p>
                            </div>
                        @endif

                        @if($employeeRequest->decision_note)
                            <div class="md:col-span-2">
                                <h3 class="text-sm font-medium text-gray-500">Decision Note</h3>
                                <p class="mt-1 text-gray-900">{{ $employeeRequest->decision_note }}</p>
                            </div>
                        @endif
                    </div>

                    <div class="flex justify-end mt-6">
                        <a href="{{ route('employee_requests.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded mr-3">Back</a>
                        @can('update', $employeeRequest)
                            <a href="{{ route('employee_requests.edit', $employeeRequest) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Edit</a>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
