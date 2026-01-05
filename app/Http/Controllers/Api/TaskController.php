<?php

namespace App\Http\Controllers\Api;

use App\Actions\Task\CompleteTaskAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Project;
use App\Models\Task;

class TaskController extends Controller
{
    /**
     * Create task under project
     */
    public function store(StoreTaskRequest $request, Project $project)
    {
        $this->authorize('update', $project);

        $task = $project->tasks()->create($request->validated());

        if ($project->status === 'pending') {
            $project->update(['status' => 'active']);
        }

        return new TaskResource($task);
    }

  
    public function update(
        UpdateTaskRequest $request,
        Task $task,
        CompleteTaskAction $action
    ) {
        $this->authorize('update', $task);

        if ($request->is_completed) {
            $task = $action->execute($task);
        }

        return new TaskResource($task);
    }
}
