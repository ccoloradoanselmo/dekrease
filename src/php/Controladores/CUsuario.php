<?php

require __DIR__.'/../modelos/MUsuario.php';

class CUsuario{

    function comprobarUsuario(){
        $modeloUsuario = new MUsuario();

        if(!$modeloUsuario->nombreUsuario($_POST['usuario']) || !$modeloUsuario->psswrdUsuario($_POST['password'])){
            http_response_code(401);
            return;
        }
        print("no entrado en if");
        $_SESSION['id']=$modeloUsuario->cogerId($_POST['nombre']);
        $_SESSION['nombre']=$_POST['nombre'];
        
        return;

    }

    function cogerId(){
        return $_SESSION['id'] ?? null;
    }

    function guardarUsuario(){
        $modeloUsuario = new MUsuario();

        if($modeloUsuario->nombreUsuario($_POST['nombre'])){
            http_response_code(401);
            return;
        }

        $modeloUsuario->guardarUsuario($_POST['nombre'],$_POST['password']);
        http_response_code(200);
        return;
    }

}

?>