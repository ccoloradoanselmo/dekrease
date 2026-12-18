<?php

require __DIR__.'/../Modelos/MUsuario.php';

class CUsuario{

    public $vista = 'login.php';

    function login(){
       
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php');
            exit;
        }

        $usuario = $_POST['usuario'] ?? '';
        $password = $_POST['password'] ?? '';

        if ($usuario === '' || $password === '') {
            header('Location: index.php?error=1');
            exit;
        }

        $modeloUsuario = new MUsuario();

        // Comprobar credenciales
        $user = $modeloUsuario->obtenerPorCredenciales($usuario, $password);

        if (!$user) {
            header('Location: index.php?error=1');
            exit;
        }

        // Comprobar que es administrador
        if ((int)$user['idUsuario'] !== 0) {
            header('Location: index.php?error=2');
            exit;
        }

        // Guardar sesión
        $_SESSION['admin_id'] = (int)$user['idUsuario'];
        $_SESSION['admin_nombre'] = $user['nombre'];

        header('Location: index.php');
        exit;
    

    }
    

    function logout(){
        session_start();
        session_destroy();
        header('Location: index.php');
        exit;
    }

    function comprobarUsuario(){
        $modeloUsuario = new MUsuario();

        if(!$modeloUsuario->nombreUsuario($_POST['usuario']) || !$modeloUsuario->psswrUsuario($_POST['usuario'], $_POST['password'])){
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