<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;

class HeaderController extends Controller
{
    // Vista de inicio
    public function inicio()
    {
        return view('NavegationViews.Inicio');
    }

    // Vista de usuarios CON LOS DATOS
    public function ViewUsuarios()
    {
        $usuarios = Usuario::all();
        return view('NavegationViews.ViewUsuarios', compact('usuarios'));
    }

    // Vista pacientes (sin datos todavía)
    /*public function ViewPacientes()
    {
        return view('NavegationViews.ViewPacientes');
    }*/

    // Vista informes (sin datos todavía)
    public function ViewInformes()
    {
        return view('NavegationViews.ViewInformes');
    }
}
