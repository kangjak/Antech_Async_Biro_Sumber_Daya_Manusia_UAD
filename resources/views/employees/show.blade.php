<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Employee Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Employee Information</h3>
                        <div class="space-y-3">
                            <div class="flex">
                                <span class="w-32 font-semibold text-gray-600">NIP:</span>
                                <span class="text-gray-900">{{ $employee->nip }}</span>
                            </div>
                            <div class="flex">
                                <span class="w-32 font-semibold text-gray-600">Full Name:</span>
                                <span class="text-gray-900">{{ $employee->full_name }}</span>
                            </div>
                            <div class="flex">
                                <span class="w-32 font-semibold text-gray-600">Email:</span>
                                <span class="text-gray-900">{{ $employee->email }}</span>
                            </div>
                            <div class="flex">
                                <span class="w-32 font-semibold text-gray-600">Phone:</span>
                                <span class="text-gray-900">{{ $employee->phone ?: '-' }}</span>
                            </div>
                            <div class="flex">
                                <span class="w-32 font-semibold text-gray-600">Birth Date:</span>
                                <span class="text-gray-900">{{ $employee->birth_date ? $employee->birth_date->format('Y-m-d') : '-' }}</span>
                            </div>
                            <div class="flex">
                                <span class="w-32 font-semibold text-gray-600">Gender:</span>
                                <span class="text-gray-900">{{ $employee->gender ? ucfirst($employee->gender) : '-' }}</span>
                            </div>
                            <div class="flex">
                                <span class="w-32 font-semibold text-gray-600">Unit:</span>
                                <span class="text-gray-900">{{ $employee->unit->name ?? '-' }}</span>
                            </div>
                            <div class="flex">
                                <span class="w-32 font-semibold text-gray-600">Employment Status:</span>
                                <span class="text-gray-900">{{ ucfirst($employee->employment_status) }}</span>
                            </div>
                            <div class="flex">
                                <span class="w-32 font-semibold text-gray-600">Highest Education:</span>
                                <span class="text-gray-900">{{ $employee->highest_education ?: '-' }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-between items-center">
                        <a href="{{ route('employees.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Back to List
                        </a>
                        <div>
                            @can('update', $employee)
                                <a href="{{ route('employees.edit', $employee) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded mr-2">Edit</a>
                            @endcan
                            @can('delete', $employee)
                                <form action="{{ route('employees.destroy', $employee) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this employee?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">Delete</button>
                                </form>
                            @endcan
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>