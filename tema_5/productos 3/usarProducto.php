<?php
require_once("producto.php");
$p = new Producto(1);
$p->setNombre("Samsung Galaxy A6");
$a = clone($p);
echo "<br>";
var_dump($p);
echo "<br>";
var_dump($a);
echo "<br>";
var_dump($a == $p);
var_dump($a === $p);
$a = &$p;
var_dump($a === $p);
