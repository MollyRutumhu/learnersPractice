<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    // Allow mass assignment for these fields
    protected $fillable = [
        'title',
        'name',
        'surname',
        'cellphone',
        'idnumber',
        'address',
    ];

    // timestamps are enabled by default, matches your migration
    public function classrooms()
    {
        return $this->hasMany(Classe::class);
    }

    //this means one student can have many courses
    public function courses()
    {
        return $this->hasMany(Course::class);
    }
}

