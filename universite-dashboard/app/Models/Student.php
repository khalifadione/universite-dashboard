<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Note;


class Student extends Model
{
    public $incrementing = false;
    protected $primaryKey = 'ine';
    protected $keyType = 'string';

    protected $fillable = ['ine', 'nom', 'prenom', 'annee', 'email', 'sexe'];
     public function notes()
    {
        return $this->hasMany(Note::class, 'student_ine', 'ine');
    }
}
