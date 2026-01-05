<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TaskPolicy
{
    // only admin can create task
    public function create(User $user)
    {
        return $user->role === 'admin';
    }

    //  admin and use both can udpate task
    public function update(User $user, Task $task)
    {
        return $user->role === 'admin'
            || $task->assigned_to === $user->id;
    }
}
