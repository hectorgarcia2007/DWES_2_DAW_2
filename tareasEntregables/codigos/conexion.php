 <?php
    $host = "localhost";
    $db = "proyecto";
    $user = "gestor";
    $pass = "secreto";
    $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
    try {
        $conProyecto = new PDO($dsn, $user, $pass);
        echo "<p>Conexion exitosa</p>";
    } catch (PDOException $ex) {
        echo "<p>Error en la conexion</p>";
    }
    ?>