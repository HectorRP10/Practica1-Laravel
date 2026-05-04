<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlumnoController;  

Route::get('/', function () {
    return redirect('/alumnos');
});

Route::get('/alumnos', [AlumnoController::class, 'getAll']);
Route::get('/alumnos/{id}', [AlumnoController::class, 'getById']);
Route::post('/alumnos', [AlumnoController::class, 'create']);
Route::put('/alumnos/{id}', [AlumnoController::class, 'update']);
Route::delete('/alumnos/{id}', [AlumnoController::class, 'delete']);