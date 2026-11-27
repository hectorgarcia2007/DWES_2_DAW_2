<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar Preferencias de Usuario</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css"
        integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
</head>

<body>
    <?php
    if (isset($_POST["establecer"])) {
        session_start();
        $preferencias = [
            "idioma" => $_POST["idioma"],
            "perfil" => $_POST["perfil"],
            "zonaHora" => $_POST["zonaHora"]
        ];
        $_SESSION["preferencias"] = $preferencias;
        header('Location:mostrar.php');
        exit;
    } else if (isset($_POST["mostrar"])) {
        header('Location:mostrar.php');
        exit;
    }
    ?>

    <form method="post" action="">
        <label for="idioma">Idioma:</label>
        <select id="idioma" name="idioma">
            <option name="Espanol" value="Espanol">Español</option>
            <option name="Ingles" value="Ingles">Ingles</option>
        </select>
        <label for="perfil">Perfil Publico:</label>
        <select id="perfil" name="perfil">
            <option name="Si" value="Si">Si</option>
            <option name="No" value="No">No</option>
        </select>
        <label for="zonaHora">Zona horaria:</label>
        <select id="zonaHora" name="zonaHora">
            <option name="GMT-2" value="GMT-2">GMT-2</option>
            <option name="GMT-1" value="GMT-1">GMT-1</option>
            <option name="GMT" value="GMT">GMT</option>
            <option name="GMT+1" value="GMT+1">GMT+1</option>
            <option name="GMT+2" value="GMT+2">GMT+2</option>
        </select>
        <input type="submit" name="mostrar" value="Mostrar Preferencias">
        <input type="submit" name="establecer" value="Establecer Preferencias">
    </form>
</body>

</html>