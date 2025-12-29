<?php

namespace App\Services;

use App\Models\PayrollPeriod;
use App\Models\PayrollItem;
use App\Models\PayrollItemComponent;
use App\Models\Employee;
use App\Models\Attendance;
use App\Models\PayrollComponent;
use Carbon\Carbon;

class PayrollService
{
    public function generatePayroll(PayrollPeriod $period)
    {
        if (!$period->canEdit()) {
            return [
                'success' => false,
                'message' => 'Payroll period sudah di-approve atau dibayar, tidak bisa di-generate ulang.'
            ];
        }

        // Get all active employees
        $employees = Employee::active()->get();

        foreach ($employees as $employee) {
            $this->generateEmployeePayroll($period, $employee);
        }

        return [
            'success' => true,
            'message' => 'Payroll berhasil di-generate untuk ' . $employees->count() . ' karyawan.'
        ];
    }

    private function generateEmployeePayroll(PayrollPeriod $period, Employee $employee)
    {
        // Get attendance data for this period
        $attendances = Attendance::where('employee_id', $employee->id)
            ->whereBetween('attendance_date', [$period->start_date, $period->end_date])
            ->get();

        $totalPresent = $attendances->where('status', 'present')->count();
        $totalLate = $attendances->where('status', 'late')->count();
        $totalAbsent = $attendances->where('status', 'absent')->count();
        $totalLeave = $attendances->whereIn('status', ['leave', 'sick'])->count();

        // Create or update payroll item
        $payrollItem = PayrollItem::updateOrCreate(
            [
                'payroll_period_id' => $period->id,
                'employee_id' => $employee->id,
            ],
            [
                'base_salary' => $employee->base_salary,
                'total_present' => $totalPresent,
                'total_late' => $totalLate,
                'total_absent' => $totalAbsent,
                'total_leave' => $totalLeave,
                'generated_at' => now(),
            ]
        );

        // Add default allowances
        $this->addDefaultComponents($payrollItem, 'allowance');

        // Add deductions
        $this->addDefaultComponents($payrollItem, 'deduction');

        // Add late deductions
        $this->addLateDeduction($payrollItem, $totalLate);

        // Add absence deductions
        $this->addAbsenceDeduction($payrollItem, $totalAbsent);

        // Calculate totals
        $this->calculateTotals($payrollItem);

        return $payrollItem;
    }

    private function addDefaultComponents(PayrollItem $payrollItem, $type)
    {
        $components = PayrollComponent::active()
            ->where('type', $type)
            ->whereIn('code', ['TRN', 'MEAL', 'HEALTH']) // Default components
            ->get();

        foreach ($components as $component) {
            // Set default amounts (bisa disesuaikan dengan logic bisnis)
            $amount = match($component->code) {
                'TRN' => 500000,    // Transport
                'MEAL' => 750000,   // Meal
                'HEALTH' => 300000, // Health
                default => 0
            };

            if ($amount > 0) {
                PayrollItemComponent::updateOrCreate(
                    [
                        'payroll_item_id' => $payrollItem->id,
                        'component_id' => $component->id,
                    ],
                    [
                        'amount' => $amount,
                    ]
                );
            }
        }
    }

    private function addLateDeduction(PayrollItem $payrollItem, $totalLate)
    {
        if ($totalLate > 0) {
            $component = PayrollComponent::where('code', 'LATE')->first();
            if ($component) {
                // Rp 50,000 per late
                $amount = $totalLate * 50000;

                PayrollItemComponent::updateOrCreate(
                    [
                        'payroll_item_id' => $payrollItem->id,
                        'component_id' => $component->id,
                    ],
                    [
                        'amount' => $amount,
                        'note' => "Potongan keterlambatan {$totalLate} hari",
                    ]
                );
            }
        }
    }

    private function addAbsenceDeduction(PayrollItem $payrollItem, $totalAbsent)
    {
        if ($totalAbsent > 0) {
            $component = PayrollComponent::where('code', 'ABS')->first();
            if ($component) {
                // Calculate daily salary
                $dailySalary = $payrollItem->base_salary / 30;
                $amount = $dailySalary * $totalAbsent;

                PayrollItemComponent::updateOrCreate(
                    [
                        'payroll_item_id' => $payrollItem->id,
                        'component_id' => $component->id,
                    ],
                    [
                        'amount' => $amount,
                        'note' => "Potongan alpha {$totalAbsent} hari",
                    ]
                );
            }
        }
    }

    private function calculateTotals(PayrollItem $payrollItem)
    {
        $components = $payrollItem->components()->with('component')->get();

        $allowanceTotal = $components->where('component.type', 'allowance')->sum('amount');
        $deductionTotal = $components->where('component.type', 'deduction')->sum('amount');

        $payrollItem->update([
            'allowance_total' => $allowanceTotal,
            'deduction_total' => $deductionTotal,
            'net_salary' => $payrollItem->base_salary + $allowanceTotal - $deductionTotal,
        ]);
    }

    public function approvePayroll(PayrollPeriod $period, $approvedBy)
    {
        if ($period->status !== 'draft') {
            return [
                'success' => false,
                'message' => 'Payroll period bukan dalam status draft.'
            ];
        }

        $period->update([
            'status' => 'approved',
            'approved_by' => $approvedBy,
            'approved_at' => now(),
        ]);

        return [
            'success' => true,
            'message' => 'Payroll period berhasil di-approve.'
        ];
    }
}
