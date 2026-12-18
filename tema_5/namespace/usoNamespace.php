<?php
include "ejemploNamespace.php";
echo Proyecto\E . "<br>"; // accedemos a la constante
Proyecto\saludo(); // accedemos a la función
echo "<br>";
$prueba = new Proyecto\Prueba();
$prueba->probando();
echo "<br>";
