<?php
class Producto
{
    private $codigo;
    private $nombre;
    private $nombre_corto;
    private $pvp;
    public function __construct($codigo)
    {
        $this->codigo = $codigo;
    }
    public function muestra()
    {
        echo "<p>" . $this->codigo . "</p>";
    }
    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
    }

    public function setNombre_corto($nombre_corto)
    {
        $this->nombre_corto = $nombre_corto;
    }
    public function setPvp($pvp)
    {
        $this->pvp = $pvp;
    }
}
