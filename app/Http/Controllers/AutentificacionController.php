<?php 

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AutentificacionController extends Controller
{
    // Método para procesar login
    public function Autentificacion(Request $request)
    {
        try {
            $correo = $request->correo;
            $password = $request->password;

            $usuario = DB::table('usuarios')
                ->where('Correo', $correo)
                ->first();

            if (!$usuario) {
                return redirect('/login')
                    ->with('sessionLogin', 'false')
                    ->with('Message', 'Correo no encontrado');
            }

            if (!Hash::check($password, $usuario->Pass)) {
                return redirect('/login')
                    ->with('sessionLogin', 'false')
                    ->with('Message', 'Contraseña incorrecta');
            }

            session([
                'ID_usuario' => $usuario->ID_usuario,
                'Nombre' => $usuario->Nombre,
                'Rol' => $usuario->ID_rol,
                'loggeado' => true
            ]);

        } catch (Exception $e) {
            return redirect('/login')
                ->with('sessionLogin', 'false')
                ->with('Message', 'Error inesperado: ' . $e->getMessage());
        }

        return redirect('/inicio')
            ->with('sessionLogin', 'true')
            ->with('Message', 'Bienvenido ' . $usuario->Nombre);
    }

    // Página de inicio protegida
    public function Inicio(Request $request)
    {
        if (!$request->session()->get('loggeado')) {
            return redirect('/login')
                ->with('sessionLogin', 'false')
                ->with('Message', 'Debes iniciar sesión');
        }

        // Traer todos los datos para la vista
        $usuarios = DB::table('usuarios')->get();
        $pacientes = DB::table('pacientes')->get();
        $informes = DB::table('informes')->get();

        return view('NavegationViews.inicio', compact('usuarios', 'pacientes', 'informes'));
    }

    // Método para cerrar sesión
    public function Logout(Request $request)
    {
        $request->session()->flush(); 
        return redirect('/login')
            ->with('sessionLogin', 'false')
            ->with('Message', 'Sesión cerrada');
    }
}
