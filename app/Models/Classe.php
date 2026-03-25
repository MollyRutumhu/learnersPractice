<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Classe extends Model 
{
    //means this Classroom class is a model that represents the classes table in the database
    use HasFactory;

    // Allow mass assignment for these fields
    protected $fillable = [
        'student_id',
        'title',
        'description',
    ];

    //this means one class belongs to one student
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    //this means one class can have many courses
    public function courses()
    {
        return $this->hasMany(Course::class);
    }
}
