<?php

class Modelo
{
    protected $db;

    public function __construct()
    {
        $this->db = BaseDatos::conectar();
    }
}