<?php

namespace App\Policies;

use App\Models\CompanySchedule;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ScheduleAdjustmentPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, CompanySchedule $companyschedule): bool
    {
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine if the user can submit a new schedule adjustment.
     */
   
    public function submit(User $user)
    {
        return $user->is_active === 1; 
    }
    
    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, CompanySchedule $adjustment)
    {
        if($user->id === $adjustment->user_id){
            return true;
        }
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, CompanySchedule $adjustment)
    {
        return $user->id === $adjustment->user_id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, CompanySchedule $companyschedule): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, CompanySchedule $companyschedule): bool
    {
        return false;
    }
}
