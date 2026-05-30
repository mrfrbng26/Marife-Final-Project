<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Category;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::latest()->get();
        $categories = Category::all();

        return view('tasks.index', compact('tasks', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'category_id' => 'required|exists:categories,id',
            'due_date' => 'required|date|after_or_equal:today',
        ]);

        Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'category_id' => $request->category_id,
            'due_date' => $request->due_date,
        ]);

        return back()->with('success', 'Task added successfully!');
    }

    public function toggle($id)
    {
        $task = Task::findOrFail($id);

        $task->status =
            $task->status == 'Pending'
            ? 'Completed'
            : 'Pending';

        $task->save();

        return back();
    }

    public function destroy($id)
    {
        Task::findOrFail($id)->delete();

        return back()->with('success', 'Task deleted!');
    }
}