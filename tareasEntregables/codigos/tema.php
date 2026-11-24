<?php

$tema = "oscuro";

setcookie("tema", $tema, time() + 7 * 24 * 60 * 60);

echo $_COOKIE["tema"];
