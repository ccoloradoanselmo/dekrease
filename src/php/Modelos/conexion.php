<?php

    require_once __DIR__.'/../configdb.php';
    class conexion
    {

        protected $conx;

        public function __construct(?mysqli $conexion = null)
        {
            $this->conx=$conexion ?? new mysqli(servidor,usuario,contrasenia,bd);
        }
    }
