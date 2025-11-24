<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    protected $fillable = [
        'titre',
        'description',
        'prix',
        'localisation',
        'surface',
        'pieces',
        'statut',
        'type',
        'images',
        'proprietaire_nom',
        'proprietaire_tel'
    ];
}
