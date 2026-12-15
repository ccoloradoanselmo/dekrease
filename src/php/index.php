<?php

    $metodo=$_GET['m'];
    $controlador=$_GET['c'];

    require_once __DIR__.'/Controladores/'.$controlador.'.php';

    $c= new $controlador();

    $resultado=$c->$metodo();

    echo json_encode($resultado);

?>
