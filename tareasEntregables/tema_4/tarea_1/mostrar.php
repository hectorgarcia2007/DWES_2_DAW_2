<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar Preferencias de Usuario</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css"
        integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
</head>

<body class="bg-secondary">
    <div class="container col-4 bg-light mx-auto mt-5 px-5 py-4">
        <?php
        session_start();
        $seHaBorrado = false;
        if (isset($_POST["establecer"])) {
            header('Location:preferencias.php');
            exit;
        } else if (isset($_POST["borrar"])) {
            unset($_SESSION["preferencias"]);
            $seHaBorrado = true;
        }

        $setPreferencias = false;
        if (isset($_SESSION["preferencias"])) {
            $preferencias = $_SESSION["preferencias"];
            $setPreferencias = true;
        }
        ?>
        <div class="card col-12 bg-primary text-light mb-4 p-4">
            <h1>Preferencias</h1>
        </div>
        <?php
        if ($seHaBorrado) {
        ?>

            <p class="text-danger font-weight-bold">Preferencias borradas.</p>

        <?php
        }
        ?>
        <p><span class="font-weight-bold">Idioma:</span> <?php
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
        <p><span class="font-weight-bold">Perfil Publico:</span> <?php
                                                                    if ($setPreferencias) {
                                                                        echo $preferencias["perfil"];
                                                                    } else {
                                                                        echo "No establecido";
                                                                    } ?>
        </p>
        <p><span class="font-weight-bold">Zona Horaria:</span> <?php
                                                                if ($setPreferencias) {
                                                                    echo $preferencias["zonaHora"];
                                                                } else {
                                                                    echo "No establecido";
                                                                } ?>
        </p>
        <div class="row d-flex justify-content-center">
            <form method="post">
                <input type="submit" name="establecer" value="Establecer" class="btn btn-success">
                <input type="submit" name="borrar" value="Borrar" class="btn btn-danger">
            </form>
        </div>
    </div>
</body>

</html>