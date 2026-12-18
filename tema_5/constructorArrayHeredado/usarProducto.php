<?php
require_once("tv.php");
$row = [
    "cod" => "TV001",
    "nombre" => "Samsung Smart TV 55 pulgadas",
    "nombre_corto" => "Samsung TV 55",
    "pvp" => 499.99,
    "pulgadas" => 55,
    "tecnologia" => "OLED"
];

$tv1 = new TV($row);

$tv1->muestra();
var_dump($tv1);
