<?php

namespace App\Actions\Task;

use App\Jobs\ProjectCompletedJob;
use App\Models\Task;

class CompleteTaskAction
{
    public function execute(Task $task): Task
    {
        $task->update(['is_completed' => true]);

        $project = $task->project;

        $hasPendingTasks = $project->tasks()
            ->where('is_completed', false)
            ->exists();

        if (! $hasPendingTasks) {
            // if all tasks done
            $project->update(['status' => 'completed']);
            // here we dispatch bg job 
            ProjectCompletedJob::dispatch($project);
        } else {
            $project->update(['status' => 'active']);
        }

        return $task;
    }
}

