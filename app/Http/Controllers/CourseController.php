<?php
namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index() {
        return response()->json(Course::all());
    }

    public function store(Request $request) {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:courses,code',
        ]);
        return response()->json(Course::create($data), 201);
    }

    public function show(Course $course) {
        return response()->json($course->load('questionBlocks'));
    }

    public function update(Request $request, Course $course) {
        $data = $request->validate([
            'name' => 'sometimes|string|max:255',
            'code' => 'sometimes|string|unique:courses,code,'.$course->id,
        ]);
        $course->update($data);
        return response()->json($course);
    }

    public function destroy(Course $course) {
        $course->delete();
        return response()->json(['message' => 'Curso eliminado']);
    }
}
