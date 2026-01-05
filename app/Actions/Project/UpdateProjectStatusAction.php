<?php

namespace App\Actions\Project;

use App\Models\Project;

class UpdateProjectStatusAction
{
    public function execute(Project $project, string $status): Project
    {
        $project->update(['status' => $status]);
        return $project;
    }
}
