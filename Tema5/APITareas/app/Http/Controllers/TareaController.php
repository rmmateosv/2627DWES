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
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tarea $tarea)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tarea $tarea)
    {
        //
    }
}
