<?php
session_start();
if (isset($_POST["enviar"])) {
    $_SESSION["usuario"] = $_POST["usuario"];
}


?>
<form method="POST">
    <label for="usuario">Usuario:</label>
    <input type="text" name="usuario" id="usuario" required>
    <input type="submit" name="enviar" value="enviar">
</form>

<?php
if (!($_SESSION["usuario"] == null)) {
    echo "Bienvenido, " . $_SESSION["usuario"];
}
