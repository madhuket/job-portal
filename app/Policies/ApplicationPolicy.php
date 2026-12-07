<?php

namespace App\Policies;

use App\Enums\ApplicationStatus;
use App\Enums\JobStatus;
use App\Models\Application;
use App\Models\JobListing;
use App\Models\User;

class ApplicationPolicy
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
    public function view(User $user, Application $application): bool
    {
        return $user->isAdmin()
            || $application->user_id === $user->id
            || $user->company?->id === $application->jobListing->company_id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user, JobListing $jobListing): bool
    {
        return $user->isCandidate()
            && $jobListing->status === JobStatus::Published
            && ! $jobListing->applications()->where('user_id', $user->id)->exists();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Application $application): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Application $application): bool
    {
        return $application->user_id === $user->id
            && $application->status === ApplicationStatus::Applied;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Application $application): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Application $application): bool
    {
        return false;
    }

    public function updateStatus(User $user, Application $application): bool
    {
        return $user->isAdmin()
            || ($user->isEmployer() && $user->company?->id === $application->jobListing->company_id);
    }
}
