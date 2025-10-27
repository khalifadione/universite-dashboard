<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    // app/Models/Note.php
protected $fillable = ['student_ine', 'matiere', 'note'];

public function student()
{
    return $this->belongsTo(Student::class, 'student_ine', 'ine');
}


}


