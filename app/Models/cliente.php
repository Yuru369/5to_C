<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class cliente extends Model
{
    use HasFactory;
    protected $fillable = [
        'Id_cliente',
        'NombreCliente',
        'Dirección',
        'email',
        'Telefono',
        'Empresa'
    ];
}
