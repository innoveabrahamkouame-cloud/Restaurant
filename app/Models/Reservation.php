<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    // Autoriser le remplissage en masse des champs suivants :
    protected $fillable = [
        'nom',
        'email',
        'telephone',
        'date',
        'heure',
        'personnes',
        'message',
    ];
}
