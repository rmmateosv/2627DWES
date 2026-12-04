<?php
require_once 'Participante.php';
require_once 'Fichero.php';

$error = array();
 $f = new Fichero();

if(isset($_POST['inscribir'])){
    if(empty($_POST['nombre']) || empty($_POST['equipo']) || empty($_POST['fecha']) || 
    empty($_POST['ciclo']) || !isset($_POST['curso']) || empty($_POST['reto'])){
        $error[] = 'Debes rellenar todos los campos';
    }
    elseif($_POST['nombre']==$_POST['equipo']){
        $error[] = 'Nombre no puede coincidir con equipo';
    }
    elseif(strtotime($_POST['fecha'])>time()){
         $error[] = 'La fecha no puede estar en el futuro';
    }
    elseif($_POST['ciclo']=='ASIR' && $_POST['reto']=='Futuro'){
        $error[] = 'Los alumnos de ASIR no pueden participar en reto Futuro';
    }
    elseif($_POST['ciclo']=='DAM' && $_POST['reto']!='Salud'){
        $error[] = 'Los alumnos de DAM solamente pueden participar en reto Salud';
    }
    //Los alumnos de primero no pueden hacer el reto social
    elseif(in_array('Primero',$_POST['curso']) && $_POST['reto']=='Social'){
        $error[] = 'Los alumnos de primero no pueden participar en reto Social';
    }
    else{
        $correcto = true;
        //Guardar en fichero
        $p = new Participante($_POST['nombre'],$_POST['equipo'],date('d/m/Y',strtotime($_POST['fecha'])),$_POST['ciclo'],
                            (in_array('Primero',$_POST['curso'])?'Sí':'No'),
                            (in_array('Segundo',$_POST['curso'])?'Sí':'No'),
                            $_POST['reto']);
        //Guardar en fichero
  
        if(!$f->guardar($p)){
            $error[] = 'Error al guardar';
        }        
    }
}
if(isset($_POST['mostrar'])){
    $participantes=$f->obtenerParticipantes($_POST['equipo']);
}
?>