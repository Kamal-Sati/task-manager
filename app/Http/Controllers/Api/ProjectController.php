<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectStatusRequest;
use App\Http\Resources\ProjectResource;
use App\Actions\Project\CreateProjectAction;
use App\Actions\Project\UpdateProjectStatusAction;
use App\Models\Project;
use Illuminate\Http\Request;    

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $projects = Project::query()
            ->when($request->status, fn ($q) =>
                $q->where('status', $request->status)
            )
            ->paginate(10);

        return ProjectResource::collection($projects);
    }

    public function store(
        StoreProjectRequest $request,
        CreateProjectAction $action
    ) {
        $this->authorize('create', Project::class);

        $project = $action->execute(
            $request->user(),
            $request->validated()
        );

        return new ProjectResource($project);
    }

    public function show(Project $project)
    {
        $this->authorize('view', $project);

        $project->load('tasks');

        return new ProjectResource($project);
    }

    public function update(
        UpdateProjectStatusRequest $request,
        Project $project,
        UpdateProjectStatusAction $action
    ) {
        $this->authorize('update', $project);

        $project = $action->execute(
            $project,
            $request->status
        );

        return new ProjectResource($project);
    }
}
