<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(): View
    {
        $students = Student::query()
            ->orderBy('name')
            ->paginate(10);

        return view('students.index', ['students' => $students]);
    }

    public function create(): View
    {
        return view('students.create', ['student' => new Student]);
    }

    public function store(Request $request): RedirectResponse
    {
        Student::create($request->validate($this->validationRules()));

        return redirect()
            ->route('students.index')
            ->with('success', 'เพิ่มข้อมูลนักศึกษาเรียบร้อยแล้ว');
    }

    public function edit(Student $student): View
    {
        return view('students.edit', ['student' => $student]);
    }

    public function update(Request $request, Student $student): RedirectResponse
    {
        $student->update($request->validate($this->validationRules($student)));

        return redirect()
            ->route('students.index')
            ->with('success', 'แก้ไขข้อมูลนักศึกษาเรียบร้อยแล้ว');
    }

    public function destroy(Student $student): RedirectResponse
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'ลบข้อมูลนักศึกษาเรียบร้อยแล้ว');
    }

    private function validationRules(?Student $student = null): array
    {
        return [
            'student_code' => [
                'required',
                'string',
                'max:255',
                Rule::unique(Student::class, 'student_code')->ignore($student),
            ],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'major' => ['nullable', 'string', 'max:255'],
        ];
    }
}
