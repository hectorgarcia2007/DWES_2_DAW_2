<?php
require_once("conexionSinTexto.php");

$stmt = $conProyecto->query(
    'SELECT nombre FROM familias ORDER BY nombre'
);

foreach ($stmt as $familiaNombre) {
    echo $familiaNombre['nombre'].'<br/>';
}