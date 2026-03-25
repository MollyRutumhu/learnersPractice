<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(): View
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    public function create(): View
    {
        return view('students.create');
    }
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title'=> 'required|string|max:7',
            'name' => 'required|string|max:255',
            'surname' => 'required|string|max:255',
            'cellphone' => 'required|numeric|digits_between:1,20',
            'idnumber' => 'required|numeric|digits_between:1,20|unique:students,idnumber',
            'address' => 'required|string|max:500',
        ]);

        $student = new Student();
        $student->title = $data['title'];
        $student->name = $data['name'];
        $student->surname = $data['surname'];
        $student->cellphone = $data['cellphone'];
        $student->idnumber = $data['idnumber'];
        $student->address = $data['address'];
        $student->save();

        return redirect()->route('students.index')
            ->with('success', 'Student created successfully.');
    }
    public function show(Student $student): View
    {
        return view('students.show', compact('student'));
    }
    public function edit(Student $student): View
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student): RedirectResponse
    {
        $data = $request->validate([
            'title'=> 'required|string|max:7',
            'name' => 'required|string|max:255',
            'surname' => 'required|string|max:255',
            'cellphone' => 'required|numeric|digits_between:1,20',
            'idnumber' => 'required|numeric|digits_between:1,20|unique:students,idnumber,' . $student->id,
            'address' => 'required|string|max:500',
        ]);
        $student->title = $data['title'];
        $student->name = $data['name'];
        $student->surname = $data['surname'];
        $student->cellphone = $data['cellphone'];
        $student->idnumber = $data['idnumber'];
        $student->address = $data['address'];
        $student->save();

        return redirect()->route('students.index')
            ->with('success', 'Student updated successfully.');
    }
    public function destroy(Student $student): RedirectResponse
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully.');
    }
}