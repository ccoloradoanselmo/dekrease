<?php

    require_once __DIR__.'/../configdb.php';
    class conexion
    {

        protected $conx;

        // Si ya tenemos acceso a los datos del juego evitamos abrirlo por segunda vez
        public function __construct(?mysqli $conexion = null)
        {
            $this->conx=$conexion ?? new mysqli(servidor,usuario,contrasenia,bd);
        }
    }
