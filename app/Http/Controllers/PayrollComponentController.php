<?php

namespace App\Http\Controllers;

use App\Models\PayrollComponent;
use Illuminate\Http\Request;

class PayrollComponentController extends Controller
{
    public function index(Request $request)
    {
        $query = PayrollComponent::query();

        if ($search = $request->get('search')) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
        }

        if ($type = $request->get('type')) {
            $query->where('type', $type);
        }

        $perPage = $request->get('per_page', 10);
        $components = $query->orderBy('type')->orderBy('name')->paginate($perPage)->withQueryString();

        return view('payroll-components.index', compact('components'));
    }

    public function create()
    {
        return view('payroll-components.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:payroll_components',
            'type' => 'required|in:allowance,deduction',
            'description' => 'nullable|string',
        ]);

        PayrollComponent::create($validated);

        return redirect()->route('payroll-components.index')
            ->with('success', 'Payroll component created successfully.');
    }

    public function edit(PayrollComponent $payrollComponent)
    {
        return view('payroll-components.edit', compact('payrollComponent'));
    }

    public function update(Request $request, PayrollComponent $payrollComponent)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:payroll_components,code,' . $payrollComponent->id,
            'type' => 'required|in:allowance,deduction',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $payrollComponent->update($validated);

        return redirect()->route('payroll-components.index')
            ->with('success', 'Payroll component updated successfully.');
    }

    public function destroy(PayrollComponent $payrollComponent)
    {
        $payrollComponent->delete();

        return redirect()->route('payroll-components.index')
            ->with('success', 'Payroll component deleted successfully.');
    }
}
