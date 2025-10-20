<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function store(Request $request, Project $project)
    {
        $request->validate(['name' => 'required|string|max:255']);
        $project->tasks()->create(['name' => $request->name]);
        return back()->with('success', 'Tugas berhasil ditambahkan.');
    }

    public function update(Request $request, Task $task)
    {
        $task->update(['is_completed' => $request->has('is_completed')]);
        return back(); // Tidak perlu pesan, perubahan langsung terlihat
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return back()->with('success', 'Tugas berhasil dihapus.');
    }
}