<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('search')->trim()->toString();
        $status = $request->string('status')->trim()->toString();

        $students = Student::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('student_number', 'like', "%{$search}%")
                        ->orWhere('department_code', 'like', "%{$search}%")
                        ->orWhere('academic_year_start', 'like', "%{$search}%")
                        ->orWhere('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('course', 'like', "%{$search}%")
                        ->orWhere('level', 'like', "%{$search}%")
                        ->orWhere('status', 'like', "%{$search}%");
                });
            })
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $stats = [
            'total' => Student::count(),
            'active' => Student::where('status', 'active')->count(),
            'graduated' => Student::where('status', 'graduated')->count(),
            'inactive' => Student::where('status', 'inactive')->count(),
            'suspended' => Student::where('status', 'suspended')->count(),
        ];

        return view('students.index', compact('students', 'search', 'status', 'stats'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $studentData = $this->validatedStudent($request);
        $studentData['department_code'] = strtoupper($studentData['department_code']);
        $studentData['student_number'] = $this->generateStudentNumber(
            $studentData['department_code'],
            $studentData['academic_year_start']
        );

        Student::create($studentData);

        return redirect()
            ->route('students.index')
            ->with('success', "Student created successfully. Generated number: {$studentData['student_number']}.");
    }

    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $studentData = $this->validatedStudent($request, $student);
        $studentData['department_code'] = strtoupper($studentData['department_code']);

        if (
            $student->department_code !== $studentData['department_code'] ||
            $student->academic_year_start !== $studentData['academic_year_start']
        ) {
            $studentData['student_number'] = $this->generateStudentNumber(
                $studentData['department_code'],
                $studentData['academic_year_start'],
                $student
            );
        }

        $student->update($studentData);

        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully.');
    }

    private function validatedStudent(Request $request, ?Student $student = null): array
    {
        $studentId = $student?->id;

        return $request->validate([
            'department_code' => ['required', 'string', 'max:10', 'regex:/^[A-Za-z]+$/'],
            'academic_year_start' => ['required', 'digits:2'],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => [
                'nullable',
                'email',
                'max:150',
                Rule::unique('students', 'email')->ignore($studentId),
            ],
            'phone' => ['nullable', 'string', 'max:30'],
            'course' => ['required', 'string', 'max:150'],
            'level' => ['required', 'string', 'max:50'],
            'status' => ['required', Rule::in(['active', 'graduated', 'inactive', 'suspended'])],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'gender' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);
    }

    private function generateStudentNumber(
        string $departmentCode,
        string $academicYearStart,
        ?Student $ignoredStudent = null
    ): string
    {
        $prefix = "{$departmentCode}/{$academicYearStart}/";

        $lastStudent = Student::query()
            ->where('student_number', 'like', "{$prefix}%")
            ->when($ignoredStudent, fn ($query) => $query->whereKeyNot($ignoredStudent->id))
            ->orderByDesc('student_number')
            ->first();

        $nextPosition = 1;

        if ($lastStudent) {
            $lastPosition = (int) substr($lastStudent->student_number, -4);
            $nextPosition = $lastPosition + 1;
        }

        return $prefix . str_pad((string) $nextPosition, 4, '0', STR_PAD_LEFT);
    }
}
