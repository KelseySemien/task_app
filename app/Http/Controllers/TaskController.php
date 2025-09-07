<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // List tasks (with optional search and pagination)
    public function index(Request $request)
    {
        $query = Task::query();

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where('title', 'like', "%{$q}%");
        }

        if ($request->filled('status')) {
            $status = $request->status;
            if (in_array($status, ['Completed', 'Pending'])) {
                $query->where('status', $status);
            }
        }

        $tasks = $query->orderBy('created_at', 'desc')->paginate(8)->appends($request->except('page'));

        return view('tasks.index', compact('tasks'));
    }

    // Show create form
    public function create()
    {
        return view('tasks.create');
    }

    // Store new task
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:Completed,Pending',
        ]);

        Task::create($data);

        return redirect()->route('tasks.index')->with('success', 'Task created successfully.');
    }

    // Show edit form
    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }

    // Update task
    public function update(Request $request, Task $task)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:Completed,Pending',
        ]);

        $task->update($data);

        return redirect()->route('tasks.index')->with('success', 'Task updated successfully.');
    }

    // Delete task
    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Task deleted.');
    }

    // Toggle status (Completed <-> Pending)
    public function toggleStatus(Task $task)
    {
        $task->status = ($task->status === 'Completed') ? 'Pending' : 'Completed';
        $task->save();

        return redirect()->route('tasks.index')->with('success', 'Task status updated.');
    }
}

