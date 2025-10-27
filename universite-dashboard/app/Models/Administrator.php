<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Administrator extends Authenticatable
{
    protected $table = 'administrators';  // Nom exact de ta table

    protected $fillable = [
        'nom',
        'email',
        'password',
        // autres champs si besoin
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}
