<?php
require_once("producto.php");
$producto = new Producto();

if ($producto->setCodigo(500)) {
    echo "Código asignado correctamente: ";
} else {
    echo "El codigo ya existe: ";
}

echo $producto->getCodigo();
