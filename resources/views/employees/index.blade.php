@extends('layouts.app')

@section('title', 'Employees')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Employees</h1>
        @can('employee.create')
            <a href="{{ route('employees.create') }}" class="mt-3 sm:mt-0 btn-primary inline-flex items-center">
                <x-app-icon name="plus" class="w-5 h-5 mr-2" />
                Add Employee
            </a>
        @endcan
    </div>

    <!-- Filters -->
    <div class="card">
        <div class="p-4">
            <form method="GET" action="{{ route('employees.index') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-6">
                <!-- Search -->
                <div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search employees..." class="form-input">
                </div>

                <!-- Company Filter -->
                <div>
                    <select name="company_id" class="form-select">
                        <option value="">All Companies</option>
                        @foreach($companies as $company)
                            <option value="{{ $company->id }}" {{ request('company_id') == $company->id ? 'selected' : '' }}>
                                {{ $company->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Department Filter -->
                <div>
                    <select name="department_id" class="form-select">
                        <option value="">All Departments</option>
                        @foreach($departments as $department)
                            <option value="{{ $department->id }}" {{ request('department_id') == $department->id ? 'selected' : '' }}>
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Employment Status Filter -->
                <div>
                    <select name="employment_status" class="form-select">
                        <option value="">All Status</option>
                        <option value="contract" {{ request('employment_status') == 'contract' ? 'selected' : '' }}>Contract</option>
                        <option value="permanent" {{ request('employment_status') == 'permanent' ? 'selected' : '' }}>Permanent</option>
                        <option value="intern" {{ request('employment_status') == 'intern' ? 'selected' : '' }}>Intern</option>
                    </select>
                </div>

                <!-- Per Page -->
                <div>
                    <select name="per_page" class="form-select">
                        <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10 per page</option>
                        <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25 per page</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50 per page</option>
                        <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100 per page</option>
                    </select>
                </div>

                <!-- Active Filter -->
                <div>
                    <select name="is_active" class="form-select">
                        <option value="">All Status</option>
                        <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <!-- Buttons -->
                <div class="flex space-x-2">
                    <button type="submit" class="btn-primary flex-1 inline-flex items-center justify-center">
                        <x-app-icon name="magnifying-glass" class="w-5 h-5 mr-2" />
                        Filter
                    </button>
                    <a href="{{ route('employees.index') }}" class="btn-secondary inline-flex items-center">
                        <x-app-icon name="arrow-path" class="w-5 h-5 mr-2" />
                        Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Table -->
    <div class="card">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Employee Code</th>
                        <th>Name</th>
                        <th>Company</th>
                        <th>Department</th>
                        <th>Position</th>
                        <th>Employment Status</th>
                        <th>Join Date</th>
                        <th>Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($employees as $employee)
                        <tr>
                            <td class="font-medium">{{ $employee->employee_code }}</td>
                            <td>
                                <div>
                                    <div class="font-medium text-gray-900">{{ $employee->full_name }}</div>
                                    <div class="text-xs text-gray-500">{{ $employee->email }}</div>
                                </div>
                            </td>
                            <td>{{ $employee->company?->name ?? '-' }}</td>
                            <td>{{ $employee->department?->name ?? '-' }}</td>
                            <td>{{ $employee->position?->name ?? '-' }}</td>
                            <td>
                                <span class="badge 
                                    @if($employee->employment_status == 'permanent') bg-green-100 text-green-800
                                    @elseif($employee->employment_status == 'contract') bg-blue-100 text-blue-800
                                    @else bg-gray-100 text-gray-800
                                    @endif">
                                    {{ ucfirst($employee->employment_status) }}
                                </span>
                            </td>
                            <td>{{ $employee->join_date->format('d M Y') }}</td>
                            <td>
                                @if($employee->is_active)
                                    <span class="badge bg-green-100 text-green-800">Active</span>
                                @else
                                    <span class="badge bg-red-100 text-red-800">Inactive</span>
                                @endif
                            </td>
                            <td class="text-right">
                                <div class="flex items-center justify-end space-x-2">
                                    <a href="{{ route('employees.show', $employee) }}" class="text-blue-600 hover:text-blue-900">
                                        <x-app-icon name="eye" class="w-5 h-5" />
                                    </a>
                                    @can('employee.edit')
                                        <a href="{{ route('employees.edit', $employee) }}" class="text-yellow-600 hover:text-yellow-900">
                                            <x-app-icon name="pencil-square" class="w-5 h-5" />
                                        </a>
                                    @endcan
                                    @can('employee.delete')
                                        <form action="{{ route('employees.destroy', $employee) }}" method="POST" class="inline" 
                                              onsubmit="return confirm('Are you sure you want to delete this employee?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900">
                                                <x-app-icon name="trash" class="w-5 h-5" />
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-8 text-gray-500">
                                No employees found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($employees->hasPages())
            <div class="px-4 py-3 border-t border-gray-200">
                {{ $employees->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
