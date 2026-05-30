<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Category;

class Task extends Model
{
    // ✅ Allow mass assignment (IMPORTANT for create/update)
    protected $fillable = [
        'title',
        'description',
        'category_id',
        'due_date',
        'status'
    ];

    // ✅ Relationship: A task belongs to one category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // ✅ Optional: Check if task is overdue
    public function isOverdue()
    {
        return $this->status === 'Pending' && $this->due_date < date('Y-m-d');
    }
}