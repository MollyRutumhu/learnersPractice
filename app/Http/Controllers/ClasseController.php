<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Classe;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ClasseController extends Controller
{
    public function index(): View //index method is responsible for retrieving all class records from the database and passing them to the view for display
    {
        //dd('index method called'); //debugging statement to check if the method is being called
        $classes = Classe::with('student')->get(); //asks the model for all class records together with the related student

        return view('classes.index', compact('classes')); //sends data to a blade view
    }

    public function create(): View
    {
        $students = Student::all(); //fetch all students because when adding a class we must choose a student

        return view('classes.create', compact('students'));
    }

    public function show(Classe $class): View
    {
        $classes = Classe::with('student')->find($class->id); //load the related student data for the given class
        return view('classes.show', compact('class'));
    }

    public function edit(Classe $class): View
    {
        $students = Student::all(); //fetch all students so the selected class can be reassigned if needed

        return view('classes.edit', compact('class', 'students'));
    }

    public function store(Request $request): RedirectResponse
    {
        //STEP1: validate the request and save it
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        //STEP2: Instatiate the object(classroom)||always instatiate when in a method handling a request, because you need to create a new record in the database
        $classroom = new Classe();

        //STEP3: Pass all variable to the object and save it to the database
        $classroom->student_id = $data['student_id'];
        $classroom->title = $data['title'];
        $classroom->description = $data['description'];
        $classroom->save();

        return redirect()->route('classes.index')->with('success', 'Class created successfully.');
    }

    public function update(Request $request, Classe $class): RedirectResponse
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $class->student_id = $data['student_id'];
        $class->title = $data['title'];
        $class->description = $data['description'];
        $class->save();

        return redirect()->route('classes.index')->with('success', 'Class updated successfully.');
    }

    public function destroy(Classe $class): RedirectResponse
    {
        $class->delete();

        return redirect()->route('classes.index')->with('success', 'Class deleted successfully.');
    }
}
