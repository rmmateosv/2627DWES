<?php
class Participante{
    private $nombre,$equipo,$fecha,$ciclo,$primero,$segundo,$reto;

    function __construct($nombre,$equipo,$fecha,$ciclo,$primero,$segundo,$reto)
    {
        $this->nombre=$nombre;
        $this->equipo=$equipo;
        $this->fecha=$fecha;
        $this->ciclo=$ciclo;
        $this->primero=$primero;
        $this->segundo=$segundo;
        $this->reto=$reto;
    }

    /**
     * Get the value of nombre
     */ 
    public function getNombre()
    {
        return $this->nombre;
    }

    /**
     * Set the value of nombre
     *
     * @return  self
     */ 
    public function setNombre($nombre)
    {
        $this->nombre = $nombre;

        return $this;
    }

    /**
     * Get the value of equipo
     */ 
    public function getEquipo()
    {
        return $this->equipo;
    }

    /**
     * Set the value of equipo
     *
     * @return  self
     */ 
    public function setEquipo($equipo)
    {
        $this->equipo = $equipo;

        return $this;
    }

    /**
     * Get the value of fecha
     */ 
    public function getFecha()
    {
        return $this->fecha;
    }

    /**
     * Set the value of fecha
     *
     * @return  self
     */ 
    public function setFecha($fecha)
    {
        $this->fecha = $fecha;

        return $this;
    }

    /**
     * Get the value of ciclo
     */ 
    public function getCiclo()
    {
        return $this->ciclo;
    }

    /**
     * Set the value of ciclo
     *
     * @return  self
     */ 
    public function setCiclo($ciclo)
    {
        $this->ciclo = $ciclo;

        return $this;
    }

    /**
     * Get the value of primero
     */ 
    public function getPrimero()
    {
        return $this->primero;
    }

    /**
     * Set the value of primero
     *
     * @return  self
     */ 
    public function setPrimero($primero)
    {
        $this->primero = $primero;

        return $this;
    }

    /**
     * Get the value of segundo
     */ 
    public function getSegundo()
    {
        return $this->segundo;
    }

    /**
     * Set the value of segundo
     *
     * @return  self
     */ 
    public function setSegundo($segundo)
    {
        $this->segundo = $segundo;

        return $this;
    }

    /**
     * Get the value of reto
     */ 
    public function getReto()
    {
        return $this->reto;
    }

    /**
     * Set the value of reto
     *
     * @return  self
     */ 
    public function setReto($reto)
    {
        $this->reto = $reto;

        return $this;
    }
}
?>