<?php
require_once 'controlador.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php echo '<h1>Hackathon MOBBEL 2026</h1>'?>
    <?php echo '<h2>Registro de equipos</h2>'?>
    <form action="" method="post">
        <label>Nombre del participante</label><br>
        <input type="text" name="nombre" value="<?php echo (isset($_POST['nombre'])?$_POST['nombre']:'') ?>"><br>
        <label>Nombre del equipo</label><br>
        <input type="text" name="equipo" value="<?php echo (isset($_POST['equipo'])?$_POST['equipo']:'') ?>"><br>
        <label>Fecha de nacimiento</label><br>
        <input type="date" name="fecha" value="<?php echo (isset($_POST['fecha'])?$_POST['fecha']:date('Y-m-d'))?>"><br>
        <label>Ciclo formativo</label><br>
        <input type="radio" name="ciclo" value="DAW" checked>DAW
        <input type="radio" name="ciclo" value="DAM" <?php echo (isset($_POST['ciclo']) && $_POST['ciclo']=='DAM' ? 'checked' : '') ?>>DAM
        <input type="radio" name="ciclo" value="ASIR" <?php echo (isset($_POST['ciclo']) && $_POST['ciclo']=='ASIR' ? 'checked' : '') ?>>ASIR
        <br>
        <label>Curso</label><br>
        <input type="checkbox" name="curso[]" value="Primero" <?php echo (isset($_POST['curso']) && in_array('Primero',$_POST['curso']) ? 'checked' : '') ?>>Cursando Primero
        <input type="checkbox" name="curso[]" value="Segundo" <?php echo (isset($_POST['curso']) && in_array('Segundo',$_POST['curso']) ? 'checked' : '') ?>>Cursando Segundo
        <br>
        <label>Reto</label><br>
        <select name="reto">
            <option>Salud</option>
            <option <?php echo (isset($_POST['reto']) && $_POST['reto']=='Social' ? 'selected' : '') ?>>Social</option>
            <option <?php echo (isset($_POST['reto']) && $_POST['reto']=='Futuro' ? 'selected' : '') ?>>Futuro</option>
        </select>
        <br>
        <button type="submit" name="inscribir">Inscribirse</button>
    </form>
    <?php 
    if(isset($error)){
        foreach($error as $e){
             echo $e;
        }       
    }
    if(isset($correcto)){
        echo '<table border="1">';
        echo '<tr><td>Nombre</td><td>Equipo</td><td>FEcha</td><td>Ciclo</td><td>Curso</td><td>Curso</td><td>REto</td></tr>';
        echo '<tr>';
        echo '<td>'.$_POST['nombre'].'</td>';
        echo '<td>'.$_POST['equipo'].'</td>';
        echo '<td>'.$_POST['fecha'].'</td>';
        echo '<td>'.$_POST['ciclo'].'</td>';
        echo '<td>';
        foreach($_POST['curso'] as $c){
            echo $c.' ';
        }
        echo '</td>';
        //Con la función implode
        echo '<td>'.implode(' ', $_POST['curso']).'</td>';        
        echo '<td>'.$_POST['reto'].'</td>';
        echo '</tr>';
        echo '</table>';
    }
     ?>
     <h1>LISTADO DE PARTICIPANTES</h1>
     <form action="" method="post">
        <input type="text" name="equipo" id="" placeholder="Equipo">
        <button type="submit" name="mostrar">Mostrar Participantes</button>
     </form>
     <?php 
     if(isset($participantes)){
        echo '<table border="1">';
        echo '<tr>';
        echo '<td>Nombre</td>';
        echo '<td>Fecha Nacimiento</td>';
        echo '<td>Equipo</td>';
        echo '<td>Ciclo</td>';
        echo '<td>Primero</td>';
        echo '<td>Segundo</td>';
        echo '<td>REto</td>';
        echo '</tr>';
        foreach($participantes as $p){
            echo '<tr>';
            echo '<td>'.$p->getNombre().'</td>';
            echo '<td>'.$p->getFecha().'</td>';
            echo '<td>'.$p->getEquipo().'</td>';
            echo '<td>'.$p->getCiclo().'</td>';
            echo '<td>'.$p->getPrimero().'</td>';
            echo '<td>'.$p->getSegundo().'</td>';
            echo '<td>'.$p->getReto().'</td>';
            echo '</tr>';
        }
        echo '</table>';
     }
    ?>
</body>
</html>