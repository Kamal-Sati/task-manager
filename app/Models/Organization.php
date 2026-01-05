<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Organization extends Model
{
        
    protected $fillable = ['name'];

    // Relations
    public function users(){
        return $this->hasMany(User::class);
    }

       public function projects()
    {
        return $this->hasMany(Project::class);
    }
}
