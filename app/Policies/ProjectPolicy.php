<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    /**
     * Anyone logged in can view the project list.
     */
    public function viewAny(?User $user): bool
    {
        return true;
    }

    /**
     * Anyone (even guests) can view a single project.
     * Public catalogue requires this.
     */
    public function view(?User $user, Project $project): bool
    {
        return true;
    }

    /**
     * Only logged‑in users can create projects.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Only the owner can update the project.
     */
    public function update(User $user, Project $project): bool
    {
        return $project->uid === $user->uid;
    }

    /**
     * Only the owner can delete the project.
     */
    public function delete(User $user, Project $project): bool
    {
        return $project->uid === $user->uid;
    }

    /**
     * Restore — same rule as delete.
     */
    public function restore(User $user, Project $project): bool
    {
        return $project->uid === $user->uid;
    }

    /**
     * Force delete — same rule as delete.
     */
    public function forceDelete(User $user, Project $project): bool
    {
        return $project->uid === $user->uid;
    }
}
