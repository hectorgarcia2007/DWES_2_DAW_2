
<?php
class Producto
{
    private $codigo = 500;
    private $nombre = "A";
    private $pvp = 1;

    public function __construct() {}
    public function muestraCod()
    {
        echo "<p>" . $this->codigo . "</p>";
    }

    public function muestraTodo()
    {
        echo "<p> Codigo:" . $this->codigo . " Nombre:" . $this->nombre . " Precio:" . $this->pvp . "</p>";
    }

    public function setCodigo($nuevo_codigo)
    {
        if (noExisteCodigo($this->codigo, $nuevo_codigo)) {
            $this->codigo = $nuevo_codigo;
            return true;
        }
        return false;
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

function noExisteCodigo($codigoAntiguo, $codigoNuevo)
{
    if ($codigoAntiguo == $codigoNuevo) {
        return false;
    }
    return true;
}
