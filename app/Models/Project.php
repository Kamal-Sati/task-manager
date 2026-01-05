<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{

    protected $fillable = [
        'organization_id',
        'created_by',
        'title',
        'status',
        'deadline',
    ];


    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

       protected static function booted()
    {
        static::addGlobalScope('organization', function ($query) {
            if (auth()->check()) {
                $query->where(
                    'organization_id',
                    auth()->user()->organization_id
                );
            }
        });
    }
}
