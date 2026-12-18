<?php
require_once("iMuestra.php");
require_once("producto.php");
class TV extends Producto implements iMuestra
{
    private $pulgadas;
    public function __construct($codigo, $nombre, $pvp, $pulgadas)
    {
        parent::__construct($codigo, $nombre, $pvp);
        $this->pulgadas = $pulgadas;
    }
    public function muestra()
    {
        echo "<p>Televisor: " . $this->nombre . "</p>";
        echo "<p>Pulgadas: " . $this->pulgadas . "</p>";
        echo "<p>Precio: " . $this->pvp . " €</p>";
    }
}
