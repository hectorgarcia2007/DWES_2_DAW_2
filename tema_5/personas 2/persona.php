<?php
class Persona
{
    private $nombre;
    private $apellidos;
    private $perfil;
    public function __construct() {}
    public function __toString(): String
    {
        return "{$this->apellidos}, {$this->nombre}, Tu pérfil es:
{$this->perfil}";
    }

    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
    }
    public function setApellidos($apellidos)
    {
        $this->apellidos = $apellidos;
    }
    public function setPerfil($perfil)
    {
        $this->perfil = $perfil;
    }
}
