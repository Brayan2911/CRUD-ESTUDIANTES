<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Career;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('career')->orderBy('name')->paginate(10);
        return view('students.index', compact('students'));
    }

    public function create()
    {
        $careers = Career::orderBy('name')->get();
        return view('students.create', compact('careers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'      => ['required','string','max:120'],
            'email'     => ['required','email','max:120','unique:students,email'],
            'career_id' => ['required','exists:careers,id'],
            'semester'  => ['required','integer','between:1,12'],
        ]);

        Student::create($data);
        return redirect()->route('students.index')->with('success', 'Estudiante registrado.');
    }

    public function edit(Student $student)
    {
        $careers = Career::orderBy('name')->get();
        return view('students.edit', compact('student','careers'));
    }

    public function update(Request $request, Student $student)
    {
        $data = $request->validate([
            'name'      => ['required','string','max:120'],
            'email'     => ['required','email','max:120','unique:students,email,'.$student->id],
            'career_id' => ['required','exists:careers,id'],
            'semester'  => ['required','integer','between:1,12'],
        ]);

        $student->update($data);
        return redirect()->route('students.index')->with('success', 'Estudiante actualizado.');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Estudiante eliminado.');
    }
}
