<?php
require_once("tv.php");
$row = [];
$row["cod"] = 1;
$row["nombre"] = "Televisor";
$row["nombre_corto"] = "TV";
$row["pvp"] = 100;
$row["pulgadas"] = 5;
$row["tecnologia"] = "Televisor";

$t = new TV($row);

$t->muestra();
