<?php //A Route is a way to map a URL to a controller action or a view
use App\Http\Controllers\StudentController;   //imports the controllers to be used in the routes , what route is , it is a way to map a URL to a controller action or a view
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Student resource routes
    Route::resource('students', StudentController::class);

});

require __DIR__.'/auth.php';
//require is a way to include a file in the current file