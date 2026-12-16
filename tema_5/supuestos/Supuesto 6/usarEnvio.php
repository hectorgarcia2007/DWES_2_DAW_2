<?php
require_once("envio.php");
require_once("envioNormal.php");
require_once("envioUrgente.php");

$e1 = new EnvioNormal();
$e2 = new EnvioUrgente();

$arrayEnvio = [];
$arrayEnvio[] = $e1;
$arrayEnvio[] = $e2;

foreach ($arrayEnvio as $value) {
    echo $value->coste()."€<br>";
}
