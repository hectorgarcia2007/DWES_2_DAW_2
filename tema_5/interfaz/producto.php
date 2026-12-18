<?php
class Producto
{
    protected $codigo;
    protected $nombre;
    protected $pvp;
    public function __construct($codigo, $nombre, $pvp)
    {
        $this->codigo = $codigo;
        $this->nombre = $nombre;
        $this->pvp = $pvp;
    }
}
