<?php
class Producto
{
    private $nombre;
    private $pvp;

    public function __construct($nombre, $precio)
    {
        $this->nombre = $nombre;
        $this->pvp = $precio;
    }

    public function muestra()
    {
        echo "Nombre: " . $this->nombre . " Precio: " . $this->pvp;
    }
}
