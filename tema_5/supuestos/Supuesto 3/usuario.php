<?php
class Usuario
{
    private $nombre;
    private static $contador = 0;

    public function __construct($nombre)
    {
        $this->nombre = $nombre;
        self::$contador++;
    }

    public static function total()
    {
        return self::$contador;
    }
}
