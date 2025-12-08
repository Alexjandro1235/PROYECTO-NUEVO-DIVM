<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paciente extends Model
{
    protected $table = 'pacientes';
    protected $primaryKey = 'ID_paciente';
    public $timestamps = false; // si no tienes created_at/updated_at

    protected $fillable = [
        'Nombre',
        'Apaterno',
        'Amaterno',
        'edad',
        'CDiagnostico',
        'diagnostico',
        'Nombre_Madre',
        'Nombre_Padre'
    ];
}
