<?php
require_once("producto.php");
$row = [
    "cod" => "TV001",
    "nombre" => "Samsung Smart TV 55 pulgadas",
    "nombre_corto" => "Samsung TV 55",
    "pvp" => 499.99
];

$p = new Producto($row);

$p->muestra();
var_dump($p);
