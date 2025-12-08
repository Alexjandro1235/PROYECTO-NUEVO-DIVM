<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InformeController extends Controller
{
    public function index()
    {
        // Retorna la vista de informes
        return view('NavegationViews.ViewInformes');
    }
}
