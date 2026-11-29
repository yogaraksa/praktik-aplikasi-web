<?php

namespace App\Http\Controllers;

use App\Http\Requests\CourseRequest;
use App\Models\Course;
use App\Models\Room;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::with('room')->orderBy('weekday')->orderBy('start_time')->get();

        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        return view('courses.form', ['course' => new Course(['is_active' => true, 'student_count' => 32]), 'rooms' => Room::options()]);
    }

    public function store(CourseRequest $request)
    {
        Course::create($request->validated());

        return redirect()->route('courses.index')->with('success', 'Mata kuliah berhasil ditambahkan.');
    }

    public function show(Course $course)
    {
        $course->load(['room', 'overrides.room', 'overrides' => fn ($q) => $q->orderByDesc('original_date'), 'tasks' => fn ($q) => $q->orderBy('due_date')]);

        return view('courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        return view('courses.form', ['course' => $course, 'rooms' => Room::options()]);
    }

    public function update(CourseRequest $request, Course $course)
    {
        $course->update($request->validated());

        return redirect()->route('courses.index')->with('success', 'Mata kuliah berhasil diperbarui.');
    }

    public function destroy(Course $course)
    {
        $course->delete();

        return redirect()->route('courses.index')->with('success', 'Mata kuliah beserta pengganti dan tugasnya berhasil dihapus.');
    }
}
