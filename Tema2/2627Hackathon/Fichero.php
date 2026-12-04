<?php
require_once 'Participante.php';

class Fichero
{
    private $nombre = 'PARTICIPANTES.txt';

    function guardar(Participante $p)
    {
        $resultado = false;
        $fichero = fopen($this->nombre, 'a+');
        fwrite($fichero, $p->getNombre() . ';' .
            $p->getFecha() . ';' .
            $p->getEquipo() . ';' .
            $p->getCiclo() . ';' .
            $p->getPrimero() . ';' .
            $p->getSegundo() . ';' .
            $p->getReto() . PHP_EOL);
        fclose($fichero);
        $resultado = true;
        return $resultado;
    }
    function obtenerParticipantes($equipo)
    {
        $resultado = array();
        //Chquear si hay fichero
        if (file_exists($this->nombre)) {
            $datosF = file($this->nombre, FILE_IGNORE_NEW_LINES);
            foreach ($datosF as $d) {
                //Pasamos $d a un array con los datos separados
                $tmp = explode(';', $d);
                if (empty($equipo) || ($equipo == $tmp[2])) {
                    //Creamos partipante y lo añadimos a resultado
                    $resultado[] = new Participante(
                        $tmp[0],
                        $tmp[2],
                        $tmp[1],
                        $tmp[3],
                        $tmp[4],
                        $tmp[5],
                        $tmp[6]
                    );
                }
            }
        }
        return $resultado;
    }
}
