<?php //A Route is a way to map a URL to a controller action or a view
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ClasseController;  
use App\Http\Controllers\StudentController;   //imports the controllers to be used in the routes , what route is , it is a way to map a URL to a controller action or a view
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () { //only authenticated users can access student pages
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // this automatically creates CRUD routes for the student resource, it maps the URL to the corresponding controller action based. on the HTTP method used (GET, POST, PUT, DELETE)
    
    //student resource routes
    Route::get('/students', [StudentController::class, 'index'])->name('students.index');
    Route::get('/students/create', [StudentController::class, 'create'])->name('students.create');
    Route::post('/students', [StudentController::class, 'store'])->name('students.store');
    Route::get('/students/{student}', [StudentController::class, 'show'])->name('students.show');
    Route::get('/students/{student}/edit', [StudentController::class, 'edit'])->name('students.edit');
    Route::put('/students/{student}', [StudentController::class, 'update'])->name('students.update');
    Route::delete('/students/{student}', [StudentController::class, 'destroy'])->name('students.destroy');

    Route::get('/classes', [ClasseController::class, 'index'])->name('classes.index');
    Route::get('/classes/create', [ClasseController::class, 'create'])->name('classes.create');
    Route::post('/classes', [ClasseController::class, 'store'])->name('classes.store');
    Route::get('/classes/{class}', [ClasseController::class, 'show'])->name('classes.show');
    Route::get('/classes/{class}/edit', [ClasseController::class, 'edit'])->name('classes.edit');
    Route::put('/classes/{class}', [ClasseController::class, 'update'])->name('classes.update');
    Route::delete('/classes/{class}', [ClasseController::class, 'destroy'])->name('classes.destroy');

    Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
    Route::get('/courses/create', [CourseController::class, 'create'])->name('courses.create');
    Route::post('/courses', [CourseController::class, 'store'])->name('courses.store');
    Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');
    Route::get('/courses/{course}/edit', [CourseController::class, 'edit'])->name('courses.edit');
    Route::put('/courses/{course}', [CourseController::class, 'update'])->name('courses.update');
    Route::delete('/courses/{course}', [CourseController::class, 'destroy'])->name('courses.destroy');

    //class resources routes
    
});

require __DIR__.'/auth.php';
//require is a way to include a file in the current file