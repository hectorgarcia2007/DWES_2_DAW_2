<?php
include "ejemploNamespace.php";

use const Proyecto\E;
use function Proyecto\saludo;
use Proyecto\Prueba;
// ahora ya podemos usarlos
echo E;
echo "<br>";
saludo();
echo "<br>";
$prueba = new Prueba();
$prueba->probando();
echo "<br>";
