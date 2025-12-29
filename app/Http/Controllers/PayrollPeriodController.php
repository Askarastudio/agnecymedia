<?php

namespace App\Http\Controllers;

use App\Models\PayrollPeriod;
use App\Models\PayrollItem;
use App\Services\PayrollService;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PayrollPeriodController extends Controller
{
    protected $payrollService;

    public function __construct(PayrollService $payrollService)
    {
        $this->payrollService = $payrollService;
    }

    public function index(Request $request)
    {
        $query = PayrollPeriod::with(['creator', 'approver']);

        // Filter by status
        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        // Filter by year
        if ($year = $request->get('year')) {
            $query->whereYear('start_date', $year);
        }

        // Search by period name
        if ($search = $request->get('search')) {
            $query->where('period_name', 'like', "%{$search}%");
        }

        // Sort
        $sortBy = $request->get('sort_by', 'start_date');
        $sortDirection = $request->get('sort_direction', 'desc');
        $query->orderBy($sortBy, $sortDirection);

        $perPage = $request->get('per_page', 10);
        $periods = $query->paginate($perPage)->withQueryString();

        return view('payroll-periods.index', compact('periods'));
    }

    public function create()
    {
        return view('payroll-periods.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'period_name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'notes' => 'nullable|string',
        ]);

        $validated['created_by'] = auth()->id();

        $period = PayrollPeriod::create($validated);

        return redirect()->route('payroll-periods.show', $period)
            ->with('success', 'Payroll period created successfully!');
    }

    public function show(PayrollPeriod $payrollPeriod)
    {
        $payrollPeriod->load(['creator', 'approver', 'payrollItems.employee']);

        $stats = [
            'total_employees' => $payrollPeriod->payrollItems()->count(),
            'total_payroll' => $payrollPeriod->payrollItems()->sum('net_salary'),
            'total_allowances' => $payrollPeriod->payrollItems()->sum('allowance_total'),
            'total_deductions' => $payrollPeriod->payrollItems()->sum('deduction_total'),
        ];

        return view('payroll-periods.show', compact('payrollPeriod', 'stats'));
    }

    public function generatePayroll(PayrollPeriod $payrollPeriod)
    {
        $result = $this->payrollService->generatePayroll($payrollPeriod);

        if ($result['success']) {
            return redirect()->route('payroll-periods.show', $payrollPeriod)
                ->with('success', $result['message']);
        }

        return back()->with('error', $result['message']);
    }

    public function approve(PayrollPeriod $payrollPeriod)
    {
        $result = $this->payrollService->approvePayroll($payrollPeriod, auth()->id());

        if ($result['success']) {
            return redirect()->route('payroll-periods.show', $payrollPeriod)
                ->with('success', $result['message']);
        }

        return back()->with('error', $result['message']);
    }

    public function items(Request $request, PayrollPeriod $payrollPeriod)
    {
        $query = $payrollPeriod->payrollItems()->with(['employee.department', 'employee.position']);

        // Search
        if ($search = $request->get('search')) {
            $query->whereHas('employee', function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('employee_code', 'like', "%{$search}%");
            });
        }

        $perPage = $request->get('per_page', 25);
        $items = $query->paginate($perPage)->withQueryString();

        return view('payroll-periods.items', compact('payrollPeriod', 'items'));
    }

    public function downloadSlip(PayrollItem $item)
    {
        $item->load(['employee', 'payrollPeriod', 'components.component']);

        $pdf = Pdf::loadView('pdf.payroll-slip', compact('item'));

        return $pdf->download('slip-gaji-' . $item->employee->employee_code . '-' . $item->payrollPeriod->period_name . '.pdf');
    }

    public function destroy(PayrollPeriod $payrollPeriod)
    {
        if (!$payrollPeriod->canEdit()) {
            return back()->with('error', 'Cannot delete approved or paid payroll period.');
        }

        $payrollPeriod->delete();

        return redirect()->route('payroll-periods.index')
            ->with('success', 'Payroll period deleted successfully.');
    }
}
