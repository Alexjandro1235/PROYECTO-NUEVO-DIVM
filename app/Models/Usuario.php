<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    protected $table = 'usuarios';
    protected $primaryKey = 'ID_usuario';
    public $timestamps = false;

    // Campos que SI se pueden insertar / actualizar
    protected $fillable = [
        'Nombre',
        'Apaterno',
        'Amaterno',
        'Correo',
        'Telefono',
        'Pass',
        'ID_rol',
    ];

    // Si tu contraseña se guarda en texto plano NO uses esto,
    // pero SI quieres encriptar pon esto luego en el controlador:
    // $user->Pass = bcrypt($request->Pass);
}
