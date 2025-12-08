<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rol extends Model
{
    protected $table = 'roles';
    protected $primaryKey = 'ID_rol';
    public $timestamps = false; // Si no tienes created_at ni updated_at

    protected $fillable = [
        'Nombre',
        'Descripcion'
    ];
}
