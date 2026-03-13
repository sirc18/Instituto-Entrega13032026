<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MainController extends Controller
{
    public function index()
    {
        $nombre = "Manuel";
        $numero = rand(1, 100);
       return view("main",["nombre"=>$nombre, "numero"=>$numero]);
//    }

        //
    }
}
