<?php

namespace App\Http\Controllers;

use App\Http\Resources\StudentResource;
use App\Models\Student;
use App\Models\StudentClass;
use App\Models\StudentStatus;
use Illuminate\Http\Request;
use Inertia\Inertia;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $studentsQuery = Student::with(['StudentClass', 'StudentStatus']);

        if ($request->has('search')) {
            $searchTerm = $request->input('search');
            $studentsQuery = $studentsQuery->where(function ($query) use ($searchTerm) {
                $query->where('regno', 'like', "%{$searchTerm}%")
                    ->orWhere('surname', 'like', "%{$searchTerm}%")
                    ->orWhere('othernames', 'like', "%{$searchTerm}%");
            });
        }

        return Inertia::render('Students/Index', [
            'students' => StudentResource::collection(
                $studentsQuery
                    ->latest()
                    ->paginate(10) // shows 10 students per page
                    ->withQueryString() // retains search query during pagination
            ),
            'filters' => [
                'search' => $request->search
            ],
            'classes' => StudentClass::all(),
            'statuses' => StudentStatus::all()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // generate a unique registration number (regno) for the student
        $regno = null;
        $exists = true;

        while($exists) {
            $regno = 'STU-' .mt_rand(1000, 9999);
            $exists = Student::where('regno', $regno)->exists();
        }

        // status is set to active by default when creating a new student
        $statusId = StudentStatus::where('name', 'Active')->first()->id;

        // merge to the request data before validating
        $request->merge(['regno' => $regno, 'status_id' => $statusId]);

        $validated = $request->validate([
            'class_id' => 'required|exists:student_classes,id',
            'status_id' => 'required|exists:student_statuses,id',
            'regno' => 'required|string|unique:students,regno',
            'surname' => 'required|string|max:255',
            'othernames' => 'required|string|max:255',
            'gender' => 'required|in:male,female',
        ]);

        Student::create($validated);
        return redirect()->route('students.index')->with('success', 'Student created successfully.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'class_id' => 'required|exists:student_classes,id',
            'status_id' => 'required|exists:student_statuses,id',
            'regno' => 'required|string|unique:students,regno,' . $student->id,
            'surname' => 'required|string|max:255',
            'othernames' => 'required|string|max:255',
            'gender' => 'required|in:male,female',
        ]);

        $student = Student::findOrFail($student->id);
        $student->update($validated);
        return redirect()->route('students.index')->with('success', 'Student updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $student = Student::findOrFail($id);
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Student deleted successfully.');
    }
}
