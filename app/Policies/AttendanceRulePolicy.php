<?php

namespace App\Policies;

use App\Models\AttendanceRule;
use App\Models\User;

class AttendanceRulePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('attendance-rule.view');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, AttendanceRule $attendanceRule): bool
    {
        return $user->hasPermissionTo('attendance-rule.view');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('attendance-rule.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, AttendanceRule $attendanceRule): bool
    {
        return $user->hasPermissionTo('attendance-rule.edit');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, AttendanceRule $attendanceRule): bool
    {
        return $user->hasPermissionTo('attendance-rule.delete');
    }
}
