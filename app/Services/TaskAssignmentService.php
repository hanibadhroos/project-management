<?php
namespace App\Services;

use App\Models\Task;
use App\Models\User;

class TaskAssignmentService
{
    public function assignTask(Task $task, User $user)
    {
        if(!$user || $user->role=='admin') {
            throw new \Exception("Cannot assign task to this user.");
        }

        $task->assigned_to = $user->id;
        $task->save();

        return $task;
    }
}
