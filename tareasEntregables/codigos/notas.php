<?php

$array = array(
    "Mario" => 7,
    "Juan" => 4,
    "Elena" => 5,
    "Marta" => 3,
);
$contador = 0;
foreach ($array as $nota) {
    if ($nota >= 5) {
        $contador++;
    }
}
echo "<p> Aprobados: " . $contador . "</p>";
