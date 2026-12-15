<?php
require_once("persona.php");
$p = new Persona();
$p->setNombre("Manuel");
$p->setApellidos("Gil Gil");
$p->setPerfil("Público");
echo $p; //muestra: Gil Gil, Manuel, Tu pérfil es: Público
echo "<br>";
var_dump($p);
