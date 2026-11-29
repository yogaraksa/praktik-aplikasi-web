<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Models\Course;
use App\Models\Task;
use Illuminate\Support\Arr;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::with('course')->orderBy('is_done')->orderBy('due_date')->orderBy('due_time')->get();

        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        return view('tasks.form', ['task' => new Task(['due_time' => '23:59']), 'courses' => Course::orderBy('name')->pluck('name', 'id')]);
    }

    public function store(TaskRequest $request)
    {
        Task::create(Arr::except($request->validated(), ['confirm_past']));

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil disimpan.');
    }

    public function edit(Task $task)
    {
        return view('tasks.form', ['task' => $task, 'courses' => Course::orderBy('name')->pluck('name', 'id')]);
    }

    public function update(TaskRequest $request, Task $task)
    {
        $task->update(Arr::except($request->validated(), ['confirm_past']));

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil diperbarui.');
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil dihapus.');
    }

    public function toggle(Task $task)
    {
        $task->update(['is_done' => ! $task->is_done]);

        return back();
    }
}
