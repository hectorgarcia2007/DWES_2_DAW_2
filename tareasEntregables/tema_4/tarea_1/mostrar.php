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
    session_start();
    if ($_POST["establecer"]) {
        header('Location:preferencias.php');
        exit;
    } else if ($_POST["borrar"]) {
        unset($_SESSION["preferencias"]);
    }

    $setPreferencias = false;
    if (isset($_SESSION["preferencias"])) {
        $preferencias = $_SESSION["preferencias"];
        $setPreferencias = true;
    }
    ?>
    <h1>Preferencias</h1>
    <p>Idioma: <?php
                if ($setPreferencias) {
                    if ($preferencias["idioma"] == "Espanol") {
                        echo "Español";
                    } else {
                        echo $preferencias["idioma"];
                    }
                } else {
                    echo "No establecido";
                } ?>
    </p>
    <p>Perfil Publico: <?php
                        if ($setPreferencias) {
                            echo $preferencias["perfil"];
                        } else {
                            echo "No establecido";
                        } ?>
    </p>
    <p>Zona Horaria: <?php
                        if ($setPreferencias) {
                            echo $preferencias["zonaHora"];
                        } else {
                            echo "No establecido";
                        } ?>
    </p>
    <form method="post">
        <input type="submit" name="establecer" value="Establecer">
        <input type="submit" name="borrar" value="Borrar">
    </form>
</body>

</html>