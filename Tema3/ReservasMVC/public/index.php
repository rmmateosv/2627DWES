<?php
//Crear cosntante que contenga la carpeta del proyecto
//__DIR__: Contiene la ruta absoluta de la carpeta en la que 
//está el fichero donde se pone.
define('RAIZ',__DIR__.'/..');

//Cargar las clases que mapean la tablas (modelos)
require_once RAIZ.'/modelos/Recursos.php';
require_once RAIZ.'/modelos/Reservas.php.php';
require_once RAIZ.'/modelos/Usuarios.php';

//Iniciar sesión
session_start();

//Cargar datos de configuración de BD y establecer conexión
require_once RAIZ.'/baseDatos/ConexionBD.php';
ConexionBD::conectar();

//Obtener el controlador de la ruta, si no se carga el controlador c1 por defecto
$controlador=$_GET['controlador']??'c1';
//Creamos $accion con la acción de la url, y si no vienen ninguna, 
// ponemos f1 como acción por defecto.
$accion=$_GET['accion']??'f1';

//Como los controladores son clases y empiezan por letra mayúscula,
//convertimos a mayúscula la primera letra de $controlador
//con la función ucfirst().
$controlador=ucfirst($controlador);

//Cargamos el fichero donde está definido el controlador
require_once RAIZ.'/controladores/'.$controlador.'Controller.php';

//Creamos un objeto controlador
$clase = $controlador.'Controller';
$objeto = new $clase();
//Llamaos a la función que hay en acción
$objeto->$accion();
?>