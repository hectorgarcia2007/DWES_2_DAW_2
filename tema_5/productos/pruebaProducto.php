<?php
require_once("producto.php");

$nuevoProducto = new Producto("12AB", "Nombre", 0);
$nuevoProducto2 = new Producto("34CD", "Nombre 2", 1);

//$nuevoProducto->codigo = 1;
/*
$nuevoProducto->muestraCod();
$nuevoProducto->setCodigo(2);
$nuevoProducto->muestraCod();
$nuevoProducto->setCodigo("a");
$nuevoProducto->muestraCod();
$nuevoProducto->muestraTodo();
*/
var_dump($nuevoProducto);
echo "<p></p>";
var_dump($nuevoProducto2);
