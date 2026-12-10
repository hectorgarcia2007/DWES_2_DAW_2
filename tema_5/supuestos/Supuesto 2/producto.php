<?php

use function PHPSTORM_META\type;

class Producto
{
    private $pvp;

    public function __construct()
    {
        $this->pvp = 0;
    }

    public function setPvp($pvp)
    {
        if ($pvp >= 0 && is_numeric($pvp)) {
            $this->pvp = $pvp;
            return true;
        }
        return false;
    }
    public function getPvp()
    {
        return $this->pvp;
    }
}
