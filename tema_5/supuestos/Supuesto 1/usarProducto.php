<?php
require_once("producto.php");

$p1 = new Producto("Producto 1", 1);
$p2 = new Producto("Producto 2", 2);

$p1->muestra();
echo "<br/>";
$p2->muestra();
