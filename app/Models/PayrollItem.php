<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PayrollItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'payroll_period_id',
        'employee_id',
        'base_salary',
        'allowance_total',
        'deduction_total',
        'overtime_total',
        'net_salary',
        'total_present',
        'total_late',
        'total_absent',
        'total_leave',
        'notes',
        'generated_at',
    ];

    protected $casts = [
        'base_salary' => 'decimal:2',
        'allowance_total' => 'decimal:2',
        'deduction_total' => 'decimal:2',
        'overtime_total' => 'decimal:2',
        'net_salary' => 'decimal:2',
        'generated_at' => 'datetime',
    ];

    // Relationships
    public function payrollPeriod()
    {
        return $this->belongsTo(PayrollPeriod::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function components()
    {
        return $this->hasMany(PayrollItemComponent::class);
    }

    // Methods
    public function calculateNetSalary()
    {
        $this->net_salary = $this->base_salary + 
                           $this->allowance_total + 
                           $this->overtime_total - 
                           $this->deduction_total;
        
        return $this->net_salary;
    }

    public function getFormattedNetSalaryAttribute()
    {
        return 'Rp ' . number_format($this->net_salary, 0, ',', '.');
    }
}
