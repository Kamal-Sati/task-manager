<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
    'project_id',
    'assigned_to',
    'title',
    'is_completed',
    'due_date',
    ];

     protected $casts = [
        'is_completed' => 'boolean',
    ];

    public function project() {
    return $this->belongsTo(Project::class);
}

public function assignee() {
    return $this->belongsTo(User::class, 'assigned_to');
}


protected static function booted()
{
    static::addGlobalScope('organization', function ($query) {
        if (auth()->check()) {
            $query->whereHas('project', function ($q) {
                $q->where(
                    'organization_id',
                    auth()->user()->organization_id
                );
            });
        }
    });
}


}
