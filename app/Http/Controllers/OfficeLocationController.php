<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\OfficeLocation;
use Illuminate\Http\Request;

class OfficeLocationController extends Controller
{
    public function index(Request $request)
    {
        $query = OfficeLocation::with('company')
            ->withCount('employees');

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            });
        }

        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        if ($companyId = $request->get('company_id')) {
            $query->where('company_id', $companyId);
        }

        $perPage = $request->get('per_page', 10);
        $locations = $query->orderBy('name')->paginate($perPage)->withQueryString();

        $companies = Company::active()->get();

        return view('office-locations.index', compact('locations', 'companies'));
    }

    public function create()
    {
        $companies = Company::active()->get();

        return view('office-locations.create', compact('companies'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:office_locations',
            'address' => 'nullable|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'radius_meters' => 'required|integer|min:10|max:1000',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        OfficeLocation::create($validated);

        return redirect()->route('office-locations.index')
            ->with('success', 'Office location created successfully.');
    }

    public function edit(OfficeLocation $officeLocation)
    {
        $companies = Company::active()->get();

        return view('office-locations.edit', compact('officeLocation', 'companies'));
    }

    public function update(Request $request, OfficeLocation $officeLocation)
    {
        $validated = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:office_locations,code,' . $officeLocation->id,
            'address' => 'nullable|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'radius_meters' => 'required|integer|min:10|max:1000',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $officeLocation->update($validated);

        return redirect()->route('office-locations.index')
            ->with('success', 'Office location updated successfully.');
    }

    public function destroy(OfficeLocation $officeLocation)
    {
        $officeLocation->delete();

        return redirect()->route('office-locations.index')
            ->with('success', 'Office location deleted successfully.');
    }
}
