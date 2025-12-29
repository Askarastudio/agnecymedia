<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Position;
use App\Models\OfficeLocation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query = Employee::with(['company', 'department', 'position', 'officeLocation']);

        // Search
        if ($search = $request->get('search')) {
            $query->search($search);
        }

        // Filter by department
        if ($departmentId = $request->get('department_id')) {
            $query->where('department_id', $departmentId);
        }

        // Filter by company
        if ($companyId = $request->get('company_id')) {
            $query->where('company_id', $companyId);
        }

        // Filter by employment status
        if ($status = $request->get('employment_status')) {
            $query->where('employment_status', $status);
        }

        // Filter by active status
        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        // Sort
        $sortBy = $request->get('sort_by', 'created_at');
        $sortDirection = $request->get('sort_direction', 'desc');
        $query->orderBy($sortBy, $sortDirection);

        // Pagination
        $perPage = $request->get('per_page', 10);
        $employees = $query->paginate($perPage)->withQueryString();

        $companies = Company::active()->get();
        $departments = Department::active()->get();
        $positions = Position::active()->get();

        return view('employees.index', compact('employees', 'companies', 'departments', 'positions'));
    }

    public function create()
    {
        $companies = Company::active()->get();
        $departments = Department::active()->get();
        $positions = Position::active()->get();
        $officeLocations = collect(); // Start with empty collection
        
        return view('employees.create', compact('companies', 'departments', 'positions', 'officeLocations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'company_id' => 'required|exists:companies,id',
            'nik' => 'nullable|string|max:255|unique:employees',
            'npwp' => 'nullable|string|max:255|unique:employees',
            'email' => 'nullable|email|unique:employees',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'place_of_birth' => 'nullable|string|max:255',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female',
            'marital_status' => 'required|in:single,married,divorced',
            'department_id' => 'nullable|exists:departments,id',
            'position_id' => 'nullable|exists:positions,id',
            'office_location_id' => 'nullable|exists:office_locations,id',
            'join_date' => 'required|date',
            'employment_status' => 'required|in:contract,permanent,intern',
            'base_salary' => 'required|numeric|min:0',
            'bank_name' => 'nullable|string|max:255',
            'bank_account_name' => 'nullable|string|max:255',
            'bank_account_number' => 'nullable|string|max:255',
            'is_active' => 'boolean',
            'notes' => 'nullable|string',
        ]);

        // Generate employee code
        $validated['employee_code'] = $this->generateEmployeeCode();
        $validated['is_active'] = $request->boolean('is_active', true);

        Employee::create($validated);

        return redirect()->route('employees.index')
            ->with('success', 'Employee created successfully.');
    }

    public function show(Employee $employee)
    {
        $employee->load(['company', 'department', 'position', 'officeLocation', 'documents', 'attendances' => function ($query) {
            $query->latest()->limit(10);
        }]);

        return view('employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        $companies = Company::active()->get();
        $departments = Department::active()->get();
        $positions = Position::active()->get();
        $officeLocations = OfficeLocation::active()->get();
        
        return view('employees.edit', compact('employee', 'companies', 'departments', 'positions', 'officeLocations'));
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'company_id' => 'required|exists:companies,id',
            'nik' => 'nullable|string|max:255|unique:employees,nik,' . $employee->id,
            'npwp' => 'nullable|string|max:255|unique:employees,npwp,' . $employee->id,
            'email' => 'nullable|email|unique:employees,email,' . $employee->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'place_of_birth' => 'nullable|string|max:255',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female',
            'marital_status' => 'required|in:single,married,divorced',
            'department_id' => 'nullable|exists:departments,id',
            'position_id' => 'nullable|exists:positions,id',
            'office_location_id' => 'nullable|exists:office_locations,id',
            'join_date' => 'required|date',
            'employment_status' => 'required|in:contract,permanent,intern',
            'base_salary' => 'required|numeric|min:0',
            'bank_name' => 'nullable|string|max:255',
            'bank_account_name' => 'nullable|string|max:255',
            'bank_account_number' => 'nullable|string|max:255',
            'is_active' => 'boolean',
            'notes' => 'nullable|string',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $employee->update($validated);

        return redirect()->route('employees.index')
            ->with('success', 'Employee updated successfully.');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect()->route('employees.index')
            ->with('success', 'Employee deleted successfully.');
    }

    private function generateEmployeeCode()
    {
        // Short, human-friendly code: IKU0001 - IKU9999 (no date prefix)
        $prefix = 'IKU';

        $lastEmployee = Employee::where('employee_code', 'like', $prefix . '%')
            ->latest('id')
            ->first();

        $sequence = $lastEmployee ? intval(substr($lastEmployee->employee_code, -4)) + 1 : 1;

        // Cap at 4 digits to avoid overflow
        if ($sequence > 9999) {
            throw new \RuntimeException('Kode karyawan telah mencapai batas IKU9999');
        }

        return $prefix . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }

    public function getOfficeLocationsByCompany($companyId)
    {
        $officeLocations = OfficeLocation::where('company_id', $companyId)
            ->where('is_active', true)
            ->select('id', 'name', 'code')
            ->get();

        return response()->json($officeLocations);
    }
}
