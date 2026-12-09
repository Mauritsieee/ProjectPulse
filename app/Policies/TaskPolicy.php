<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Task $task): bool
    {
        return $this->canAccessProject($user, $task->project);
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function createInProject(User $user, Project $project): bool
    {
        return $this->canAccessProject($user, $project);
    }

    public function update(User $user, Task $task): bool
    {
        return $this->canAccessProject($user, $task->project);
    }

    public function updateStatus(User $user, Task $task): bool
    {
        return $this->canAccessProject($user, $task->project);
    }

    public function move(User $user, Task $task): bool
    {
        return $this->canAccessProject($user, $task->project);
    }

    public function delete(User $user, Task $task): bool
    {
        return $this->canAccessProject($user, $task->project);
    }

    public function restore(User $user, Task $task): bool
    {
        return $this->canAccessProject($user, $task->project);
    }

    public function forceDelete(User $user, Task $task): bool
    {
        return $this->canAccessProject($user, $task->project);
    }

    private function canAccessProject(User $user, Project $project): bool
    {
        return $user->id === $project->owner_id ||
               $project->members()->where('user_id', $user->id)->exists();
    }
}