<?php
require_once("usuario.php");
$u1 = new Usuario("Usuario 1");
$u2 = new Usuario("Usuario 2");
$u3 = new Usuario("Usuario 3");
echo "Total de usuarios: " . Usuario::total();
