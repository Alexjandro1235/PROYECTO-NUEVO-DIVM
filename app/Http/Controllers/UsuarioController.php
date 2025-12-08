<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    // ======================================
    // LISTAR
    // ======================================
    public function index()
    {
        $usuarios = Usuario::all();
        return view('NavegationViews.ViewUsuarios', compact('usuarios'));
    }

    // ======================================
    // INSERTAR
    // ======================================
    public function store(Request $request)
    {   
        $request->validate([
            'Nombre'    => 'required|string',
            'Apaterno'  => 'required|string',
            'Amaterno'  => 'nullable|string',
            'Telefono'  => 'nullable|string',
            'Correo'    => 'required|email|unique:usuarios,Correo',
            'Pass'      => 'required|string|min:1',
            'ID_rol'    => 'required|integer',
        ]);

        Usuario::create([
            'Nombre'   => $request->Nombre,
            'Apaterno' => $request->Apaterno,
            'Amaterno' => $request->Amaterno,
            'Telefono' => $request->Telefono,
            'Correo'   => $request->Correo,
            'Pass'     => Hash::make($request->Pass),
            'ID_rol'   => $request->ID_rol
        ]);

        return redirect()->back()->with('success', 'Usuario registrado correctamente');
    }

    // ======================================
    // EDITAR
    // ======================================
    public function update(Request $request, $id)
    {
        $usuario = Usuario::where('ID_usuario', $id)->firstOrFail();

        $request->validate([
            'Nombre'    => 'required|string',
            'Apaterno'  => 'required|string',
            'Amaterno'  => 'nullable|string',
            'Telefono'  => 'nullable|string',
            'Correo'    => 'required|email|unique:usuarios,Correo,' . $id . ',ID_usuario',
            'ID_rol'    => 'required|integer',
        ]);

        $usuario->Nombre   = $request->Nombre;
        $usuario->Apaterno = $request->Apaterno;
        $usuario->Amaterno = $request->Amaterno;
        $usuario->Telefono = $request->Telefono;
        $usuario->Correo   = $request->Correo;
        $usuario->ID_rol   = $request->ID_rol;

        if ($request->Pass != null && trim($request->Pass) !== "") {
            $usuario->Pass = Hash::make($request->Pass);
        }

        $usuario->save();

        return redirect()->back()->with('success', 'Usuario actualizado correctamente');
    }

    // ======================================
    // ELIMINAR
    // ======================================
    public function destroy($id)
    {
        $usuario = Usuario::where('ID_usuario', $id)->firstOrFail();
        $usuario->delete();

        return redirect()->back()->with('success', 'Usuario eliminado correctamente');
    }
}
