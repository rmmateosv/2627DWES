<?php

namespace App\Http\Controllers;

use App\Models\Tarea;
use Exception;
use Illuminate\Http\Request;

class TareaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //Recuperar todas la tareas
        return Tarea::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            //Validar si se ha rellenado la descripción
            $request->validate([
                'descripcion' => 'required'
            ]);
            //Almacena una tarea
            $t = new Tarea();
            
            //Rellenamos con los datos que vienen en la petición
            $t->descripcion = $request->descripcion;
            //Guardar tarea
            if($t->save()){
                return $t;
            }
            else{
                throw new Exception('Se ha producido un error');
            }
        } catch (\Throwable $th) {
            throw $th;
        }        
    }

    /**
     * Display the specified resource.
     */
    public function show(Tarea $tarea)
    {
        //
        try {
            //code...
            if($tarea==null){
                throw new Exception('No existe la tarea');
            }
            return $tarea;
        } catch (\Throwable $th) {
            throw $th;
        }
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tarea $tarea)
    {
        try {
            //Solamente se modfican los datos que vienen como parámetros
            //Comprobar si viene descrición
            if(isset($request->descripcion)){
                //Modificamos la descripción
                $tarea->descripcion = $request->descripcion;
            }
            //Comprobar si viene campletada
            if(isset($request->completada)){
                //Modificamos la descripción
                $tarea->completada = $request->completada;
            }
            //Guardamos cambios
            $tarea->save();
            return $tarea;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tarea $tarea)
    {
        //
        try {
           $tarea->delete();
           return true; 
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
