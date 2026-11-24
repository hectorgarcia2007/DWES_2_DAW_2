<?php
require_once("conexionSinTexto.php");

$codBuscar = 1;

$sql = 'SELECT nombre FROM productos WHERE id = :i';

$stmt = $conProyecto->prepare($sql);
$stmt->execute([
    ':i' => $codBuscar,
]);

$producto = $stmt->fetch(PDO::FETCH_ASSOC);

if ($producto) {
    echo "<p>";
    echo htmlspecialchars($producto["nombre"]);
    echo "</p>";
} else {
    echo "<p>Producto no encontrado</p>";
}
