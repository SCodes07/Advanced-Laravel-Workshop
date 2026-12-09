<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    /**
     * Display the student page.
     * Student data will be loaded separately using Fetch API.
     */
    public function index()
    {
        return view('student.list');
    }

    /**
     * Return student data with search and pagination.
     */
    public function data(Request $request)
    {
        // Get search term
        $search = $request->input('search', '');

        // Get requested page
        $page = max(1, (int) $request->input('page', 1));

        // Students per page
        $perPage = 10;

        // Create Student query
        $query = Student::query();

        // Apply search condition
        if (!empty($search)) {
            $query->where('name', 'like', '%' . $search . '%');
        }

        // Get total number of matching students
        $total = (clone $query)->count();

        // Calculate last page
        $lastPage = max(1, (int) ceil($total / $perPage));

        // Get students for the requested page
        $students = $query
            ->latest()
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();

        // Return JSON response
        return response()->json([
            'students' => $students,
            'current_page' => $page,
            'last_page' => $lastPage
        ]);
    }

    public function show(Student $student)
    {
        return view('student.detail', [
            'student' => $student
        ]);
    }

    public function create()
    {
        return view('student.create');
    }

    public function store(Request $request)
    {
        $student = Student::create(
            $request->validate($this->rules())
        );

        return redirect()
            ->route('students.index')
            ->with('success', "Student {$student->name} created successfully!");
    }

    public function edit(Student $student)
    {
        return view('student.edit', [
            'student' => $student
        ]);
    }

    public function update(Request $request, Student $student)
    {
        $student->update(
            $request->validate($this->rules($student))
        );

        return redirect()
            ->route('students.show', $student)
            ->with('success', "Student {$student->name} updated successfully!");
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', "Student {$student->name} deleted successfully!");
    }

    /**
     * Student validation rules.
     */
    private function rules(?Student $student = null): array
    {
        return [
            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students')->ignore($student?->id),
            ],

            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
        ];
    }
}
