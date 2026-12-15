<?php
class Producto
{
    private static $idNum = 0;
    private $codigo;
    private $nombre;
    public function __construct($codigo)
    {
        $this->codigo = $codigo;
    }
    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
    }
    public function __clone()
    {
        echo "El objeto se clono correctamente";
        self::$idNum++;
    }
}
