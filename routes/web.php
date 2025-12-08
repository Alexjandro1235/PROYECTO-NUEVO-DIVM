<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AutentificacionController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\HeaderController;
use App\Http\Controllers\PacienteController;

// ========================================
// REDIRECCIÓN AL LOGIN
// ========================================
Route::get('/', function () {
    return redirect('/login');
});

// ========================================
// LOGIN
// ========================================
Route::get('/login', function () {
    return view('Auth.login');
})->name('login');

Route::post('/autentificacion', [AutentificacionController::class, 'Autentificacion'])
    ->name('login.process');

// ========================================
// INICIO
// ========================================
Route::get('/inicio', [AutentificacionController::class, 'Inicio'])
    ->name('inicio');

// ========================================
// LOGOUT
// ========================================
Route::get('/logout', [AutentificacionController::class, 'Logout'])
    ->name('logout');

// ========================================
// RECUPERAR CONTRASEÑA
// ========================================
Route::get('/forgot-password', function () {
    return view('ResetPasswordViews.olvidosu');
})->name('forgot-password');


// ========================================
// HEADER (MENÚ)
// SOLO VISTAS *NO CRUD*
// ========================================
//Route::get('/ViewPacientes', [HeaderController::class, 'ViewPacientes'])->name('ViewPacientes');
Route::get('/ViewInformes', [HeaderController::class, 'ViewInformes'])->name('ViewInformes');




Route::get('/ViewUsuarios', function () {
    return redirect()->route('usuarios.index');
})->name('ViewUsuarios');


// ========================================
// CRUD USUARIOS (REAL)
// ========================================
Route::controller(UsuarioController::class)->group(function () {

    Route::get('/usuarios', 'index')->name('usuarios.index');   // Mostrar tabla
    Route::post('/usuarios', 'store')->name('usuarios.store');  // Insertar
    Route::put('/usuarios/{id}', 'update')->name('usuarios.update'); // Editar
    Route::delete('/usuarios/{id}', 'destroy')->name('usuarios.destroy'); // Eliminar
});


// ================================
// CRUD PACIENTES
// ================================

Route::get('/ViewPacientes', function() {
    return redirect()->route('pacientes.index');
})->name('ViewPacientes');

Route::controller(PacienteController::class)->group(function () {

Route::get('/pacientes', [PacienteController::class, 'index'])->name('pacientes.index');
Route::post('/pacientes', [PacienteController::class, 'store'])->name('pacientes.store');
Route::put('/pacientes/{id}', [PacienteController::class, 'update'])->name('pacientes.update');
Route::delete('/pacientes/{id}', [PacienteController::class, 'destroy'])->name('pacientes.destroy');
});
