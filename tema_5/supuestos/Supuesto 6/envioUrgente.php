<?php
require_once("envio.php");
class EnvioUrgente extends Envio
{
    public function coste()
    {
        return 12;
    }
}
