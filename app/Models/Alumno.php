<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Alumno extends Model
{
    use HasFactory;

    protected $fillable = [
        'AlumnoId',
        'Nombre',
        'email',
        'Dirección',
        'Cuidad',
        'Estado',
        'CodPos'
    ];
}
