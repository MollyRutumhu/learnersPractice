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
    
}
