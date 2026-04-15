<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class primerController extends Controller
{
    Public function uno()
    {
        $valor=5;
        if($valor== 1)
            return('Solo hay un usuario!');
        elseif($valor >1)
            return('Hay muchos usarios!');
        else
            return ('No hay ningun usuario');

    }

    Public function dos()
    {
        return ('esta es la función dos');
    }


}
