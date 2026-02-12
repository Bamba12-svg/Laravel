<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enseignant extends Model
{
    protected $fillable = [
        'matricule',
        'nom',
        'prenom',
        'email',
        'grade',
        'salaire',
        'statut',
    ];
}
