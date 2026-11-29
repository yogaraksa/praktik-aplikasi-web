<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Models\Course;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;

class TaskController extends Controller
{
    /** Mahasiswa hanya melihat tugasnya sendiri; PJ Kelas melihat semua. */
    public function index(Request $request)
    {
        $user = $request->user();
        $tasks = Task::with(['course', 'user'])
            ->when(! $user->isPjKelas(), fn ($q) => $q->where('user_id', $user->id))
            ->orderBy('is_done')->orderBy('due_date')->orderBy('due_time')->get();

        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        return view('tasks.form', ['task' => new Task(['due_time' => '23:59']), 'courses' => Course::orderBy('name')->pluck('name', 'id')]);
    }

    public function store(TaskRequest $request)
    {
        $data = Arr::except($request->validated(), ['confirm_past']);
        $data['user_id'] = $request->user()->id;   // pemilik = yang sedang login, bukan input form

        Task::create($data);

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil disimpan.');
    }

    public function edit(Task $task)
    {
        Gate::authorize('update', $task);

        return view('tasks.form', ['task' => $task, 'courses' => Course::orderBy('name')->pluck('name', 'id')]);
    }

    public function update(TaskRequest $request, Task $task)
    {
        Gate::authorize('update', $task);
        $task->update(Arr::except($request->validated(), ['confirm_past']));

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil diperbarui.');
    }

    public function destroy(Task $task)
    {
        Gate::authorize('delete', $task);
        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil dihapus.');
    }

    public function toggle(Task $task)
    {
        Gate::authorize('update', $task);
        $task->update(['is_done' => ! $task->is_done]);

        return back();
    }
}
