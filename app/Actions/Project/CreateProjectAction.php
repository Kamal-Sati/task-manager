<?php
namespace App\Actions\Project;
use App\Models\Project;
use App\Models\User;
class CreateProjectAction
{
    public function execute(User $user, array $data): Project
    {
        return Project::create([
            'organization_id' => $user->organization_id,
            'created_by'      => $user->id,
            'title'           => $data['title'],
            'deadline'        => $data['deadline'] ?? null,
            'status'          => 'pending', 
        ]);
    }
}