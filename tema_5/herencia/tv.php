<?php
require_once("producto.php");
class TV extends Producto
{
    private $pulgadas;
    private $tecnologia;

    public function __construct($codigo)
    {
        return parent::__construct($codigo);
    }

    public function setPulgadas($pulgadas)
    {
        $this->pulgadas = $pulgadas;
    }

    public function setTecnologia($tecnologia)
    {
        $this->tecnologia = $tecnologia;
    }
}
