<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ProjectPolicy
{ 
    // pr = project
    // only admin can create pr
    public function create(User $user){
        return $user->role === 'admin';
    }
 
    // view only same organization  pr
     public function view(User $user, Project $project)
    {
        return $user->organization_id === $project->organization_id;
    }

    // admin can update project
     public function update(User $user, Project $project)
    {
        return $user->role === 'admin'
            && $user->organization_id === $project->organization_id;
    }

}
