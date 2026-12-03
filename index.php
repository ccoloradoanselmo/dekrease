<?php

    if(!isset($_GET['m']) && !isset($_GET['c']) )
        {
            require_once __DIR__.'/Controladores/CProblemas.php';

            $controlador= new CProblemas();

            $resultado=$controlador->listar();

            include __DIR__.'/Vistas/listarProblemas.php';


        }
    else
        {
            $metodo=$_GET['m'];
            $controlador=$_GET['c'];

            require_once __DIR__.'/Controladores/'.$controlador.'.php';

            $c= new $controlador();

            $resultado=$controlador->$metodo();

            include __DIR__.'/Vistas/'.$c->vista;
        }







?>