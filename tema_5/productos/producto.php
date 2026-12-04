<?php
class Producto
{
    private $codigo;
    private $nombre;
    private $pvp;

    public function __construct($codigo, $nombre, $pvp)
    {
        $this->codigo = $codigo;
        $this->nombre = $nombre;
        $this->pvp = $pvp;
    }
    public function muestraCod()
    {
        echo "<p>" . $this->codigo . "</p>";
    }

    public function muestraTodo()
    {
        echo "<p> Codigo:" . $this->codigo . " Nombre:" . $this->nombre . " Precio:" . $this->pvp . "</p>";
    }

    public function setCodigo($codigo)
    {
        $this->codigo = $codigo;
    }

    public function getCodigo()
    {
        return $this->codigo;
    }
    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
    }

    public function getNombre()
    {
        return $this->nombre;
    }

    public function setPvp($pvp)
    {
        $this->pvp = $pvp;
    }

    public function getPvp()
    {
        return $this->pvp;
    }
}
