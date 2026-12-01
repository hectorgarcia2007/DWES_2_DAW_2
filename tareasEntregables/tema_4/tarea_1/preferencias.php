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
    <?php
    $setPreferencias = false;
    if (isset($_POST["establecer"])) {
        session_start();
        $preferencias = [
            "idioma" => $_POST["idioma"],
            "perfil" => $_POST["perfil"],
            "zonaHora" => $_POST["zonaHora"]
        ];
        $_SESSION["preferencias"] = $preferencias;
        $setPreferencias = true;
    } else if (isset($_POST["mostrar"])) {
        header('Location:mostrar.php');
        exit;
    }
    ?>
    <div class="card col-6 mx-auto mt-5">
        <div class="card-body p-6">
            <div class="row">
                <h1>Preferencias Usuario</h1>
            </div>
            <?php
            if ($setPreferencias) {
            ?>
                <div class="row">
                    <p class="text-primary">Preferencias de usuario guardadas.</p>
                </div>
            <?php
            }
            ?>
            <div class="row">
            </div>
            <form method="post" action="">
                <div class="row">
                    <label for="idioma">Idioma:</label>
                </div>
                <div class="row">
                    <select id="idioma" name="idioma" class="form-control">
                        <option name="Espanol" value="Espanol">Español</option>
                        <option name="Ingles" value="Ingles">Ingles</option>
                    </select>
                </div>

                <div class="row">
                    <label for="perfil">Perfil Publico:</label>
                </div>
                <div class="row">
                    <select id="perfil" name="perfil" class="form-control">
                        <option name="Si" value="Si">Si</option>
                        <option name="No" value="No">No</option>
                    </select>
                </div>

                <div class="row">
                    <label for="zonaHora">Zona horaria:</label>
                </div>
                <div class="row">
                    <select id="zonaHora" name="zonaHora" class="form-control">
                        <option name="GMT-2" value="GMT-2">GMT-2</option>
                        <option name="GMT-1" value="GMT-1">GMT-1</option>
                        <option name="GMT" value="GMT">GMT</option>
                        <option name="GMT+1" value="GMT+1">GMT+1</option>
                        <option name="GMT+2" value="GMT+2">GMT+2</option>
                    </select>
                </div>
                <div class="row p-3 d-grid justify-content-center row-gap-3">
                    <input type="submit" name="mostrar" value="Mostrar Preferencias" class="btn btn-primary mr-2">
                    <input type="submit" name="establecer" value="Establecer Preferencias" class="btn btn-success ml-2">
                </div>

            </form>
        </div>
    </div>
</body>

</html>