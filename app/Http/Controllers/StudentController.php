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

    public function show(Student $student): View
    {
       $student = Student::findOrFail($student);

        return view('students.show',compact('student')); 
    }

    public function edit(Student $student): View
    {
        $student = Student::findOrFail($student);

        return view('students.edit', compact('student'));
    }

    public function store(Request $request): RedirectResponse
    {
        //STEP1: validate the form request or just a request
        $data = $request->validate([
            'title'=> 'required|string|max:7',
            'name' => 'required|string|max:255',
            'surname' => 'required|string|max:255',
            'cellphone' => 'required|string|max:20',
            'idnumber' => 'required|string|max:20|unique:students',
            'address' => 'required|string|max:500',
        ]);

        //STEP2: Instatiate the object(student)
        $student = new Student();

        //STEP3: Pass or attached all variable to the object
        $student->title = $data['title'];
        $student->name = $data['name'];
        $student->surname = $data['surname'];
        $student->cellphone = $data['cellphone'];
        $student->idnumber = $data['idnumber'];
        $student->address = $data['address'];
        $student->save();

        return redirect()->route('students.index')->with('success', 'Student created successfully.');
    }

    /**
     * Update the specified resource in storage.
    */
    public function update(Request $request, Student $student): RedirectResponse
    {
        $data = $request->validate([

            'title'=> 'required|string|max:7',
            'name' => 'required|string|max:255',
            'surname' => 'required|string|max:255',
            'cellphone' => 'required|string|max:20',
            'idnumber' => 'required|string|max:20|unique:students',
            'address' => 'required|string|max:500',
        ]);

        $student->title = $data['title'];
        $student->name = $data['name'];
        $student->surname = $data['surname'];
        $student->cellphone = $data['cellphone'];
        $student->idnumber = $data['idnumber'];
        $student->address = $data['address'];
        $student->save();
        
        return redirect()->route('students.index')->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        $student = Student::findOrFail($student);
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Student deleted successfully.');
    }
  
    }
