<?php
require_once("producto.php");

$p1 = new Producto();

echo "Pvp inicial: " . $p1->getPvp() . "<br/>";
cambiarPvp($p1, 30);
cambiarPvp($p1, -5);
cambiarPvp($p1, "hola");

function cambiarPvp($producto, $pvp)
{
    $producto->setPvp($pvp);
    echo "Prueba cambio: " . $pvp . " Resultado: " . $producto->getPvp() . "<br/>";
}
