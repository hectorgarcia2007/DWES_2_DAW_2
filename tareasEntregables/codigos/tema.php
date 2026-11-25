<?php

$tema = "claro";
if (isset($_POST["enviar"])) {
    $tema = $_POST["tema"];
}
setcookie("tema", $tema, time() + 7 * 24 * 60 * 60);
$tema = $_COOKIE["tema"];

$colorFondo = "white";
$colorTexto = "black";

if ($tema == "oscuro") {
    $colorFondo = "black";
    $colorTexto = "white";
}

echo "<body style='background-color: " . $colorFondo . "; color: " . $colorTexto . ";'>";
?>

<h1>Seleccion de tema</h1>
<form method="POST">
    <select name="tema">
        <option value="claro">claro</option>
        <option value="oscuro">oscuro</option>
    </select>
    <input type="submit" name="enviar" value="enviar">

</form>
<?php
echo "El tema es: ";
echo $_COOKIE["tema"] == null ? "claro" : $_COOKIE["tema"];
echo "</body>";
?>