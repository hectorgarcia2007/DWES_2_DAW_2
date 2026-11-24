<?php
require_once("conexionSinTexto.php");

$sql = 'SELECT nombre, pvp FROM productos';

$stmt = $conProyecto->query($sql);

?>
<table border="1px">
    <tr>
        <th>Nombre</th>
        <th>Precio</th>
    </tr>
    <?php
    foreach ($stmt as $productos) {
        echo '<tr>';
        echo '<td>';
        echo htmlspecialchars($productos['nombre']);
        echo '</td>';
        echo '<td>';
        echo htmlspecialchars($productos['pvp']);
        echo '</td>';
        echo '</tr>';
    }
    ?>
</table>