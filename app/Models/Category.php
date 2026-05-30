<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Task;

class Category extends Model
{
    // ✅ Allow mass assignment
    protected $fillable = [
        'name'
    ];

    // ✅ Relationship: A category has many tasks
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }
}