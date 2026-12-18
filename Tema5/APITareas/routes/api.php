<?php

use App\Http\Controllers\TareaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');*/

Route::get('hola', function () {
    return view('welcome');
});

#Definir ruta que genera todos los endpoints de la api
Route::apiResource('tareas',TareaController::class);
