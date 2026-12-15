<?php
require_once("tv.php");
$t = new TV(1);
$t->setPulgadas(2);
$t->setTecnologia("Televisor");
$t->setNombre("Televisor");
$t->setNombre_corto("Tv");
$t->setPvp(100);
$t->muestra();
if ($t instanceof Producto) {
    echo "Es un producto";
} else {
    echo "No es un producto";
}
echo "<br>";
var_dump($t);
