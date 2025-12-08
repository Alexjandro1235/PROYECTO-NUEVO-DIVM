<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Paciente;

class PacienteController extends Controller
{
    // ======================================
    // LISTAR PACIENTES
    // ======================================
    public function index()
    {
    $pacientes = Paciente::all(); // traemos todos los pacientes
    return view('NavegationViews.ViewPacientes', compact('pacientes'));
    }


    // ======================================
    // INSERTAR PACIENTE
    // ======================================
    public function store(Request $request)
    {
        $request->validate([
            'Nombre'       => 'required|string',
            'Apaterno'     => 'required|string',
            'Amaterno'     => 'nullable|string',
            'edad'         => 'nullable|integer',
            'CDiagnostico' => 'required|in:SI,NO',
            'diagnostico'  => 'nullable|string',
            'Nombre_Madre' => 'nullable|string',
            'Nombre_Padre' => 'nullable|string',
        ]);

        // Crear paciente
        Paciente::create([
            'Nombre'       => $request->Nombre,
            'Apaterno'     => $request->Apaterno,
            'Amaterno'     => $request->Amaterno,
            'edad'         => $request->edad,
            'CDiagnostico' => $request->CDiagnostico,
            'diagnostico'  => $request->diagnostico,
            'Nombre_Madre' => $request->Nombre_Madre,
            'Nombre_Padre' => $request->Nombre_Padre,
        ]);

        return redirect()->back()->with('success', 'Paciente registrado correctamente');
    }

    // ======================================
    // ACTUALIZAR PACIENTE
    // ======================================
    public function update(Request $request, $id)
    {
        $paciente = Paciente::findOrFail($id);

        $request->validate([
            'Nombre'       => 'required|string',
            'Apaterno'     => 'required|string',
            'Amaterno'     => 'nullable|string',
            'edad'         => 'nullable|integer',
            'CDiagnostico' => 'required|in:SI,NO',
            'diagnostico'  => 'nullable|string',
            'Nombre_Madre' => 'nullable|string',
            'Nombre_Padre' => 'nullable|string',
        ]);

        $paciente->update([
            'Nombre'       => $request->Nombre,
            'Apaterno'     => $request->Apaterno,
            'Amaterno'     => $request->Amaterno,
            'edad'         => $request->edad,
            'CDiagnostico' => $request->CDiagnostico,
            'diagnostico'  => $request->diagnostico,
            'Nombre_Madre' => $request->Nombre_Madre,
            'Nombre_Padre' => $request->Nombre_Padre,
        ]);

        return redirect()->back()->with('success', 'Paciente actualizado correctamente');
    }

    // ======================================
    // ELIMINAR PACIENTE
    // ======================================
    public function destroy($id)
    {
        $paciente = Paciente::findOrFail($id);
        $paciente->delete();

        return redirect()->back()->with('success', 'Paciente eliminado correctamente');
    }
}
