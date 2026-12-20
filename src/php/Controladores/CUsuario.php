<?php
require_once __DIR__.'/../Modelos/MUsuario.php';

class CUsuario
{
    public function comprobarUsuario(){
        $nombre = $_POST['usuario'] ?? null;
        $password = $_POST['password'] ?? null;
        if (!is_string($nombre) || !is_string($password) || trim($nombre) === '' || $password === '') {
            http_response_code(400);
            return ['mensaje' => 'Usuario y contraseña obligatorios'];
        }
        $usuario = (new MUsuario())->autenticar(trim($nombre), $password);
        if (!$usuario) {
            http_response_code(401);
            return ['mensaje' => 'Usuario o contraseña incorrectos'];
        }
        session_regenerate_id(true);
        unset($_SESSION['sorteo']);
        $_SESSION['id'] = (int) $usuario['idUsuario'];
        $_SESSION['nombre'] = $usuario['nombre'];
        return ['id' => $_SESSION['id']];
    }

    public function cogerId(){
        return $_SESSION['id'] ?? null;
    }

    public function cerrarSesion(){
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return ['error' => 'Método no permitido'];
        }
        $_SESSION = [];
        session_destroy();
        return true;
    }

    public function guardarUsuario(){

        $nombre = trim($_POST['nombre'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($nombre === '' || $password === '') {
            http_response_code(400);
            return ['mensaje' => 'Todos los campos son obligatorios'];
        }

        $modelo = new MUsuario();

        $resultado = $modelo->registrar($nombre, $password);

        if (!$resultado) {
            http_response_code(400);
            return ['mensaje' => 'No se pudo registrar el usuario. Es posible que el nombre ya exista.'];
        }

        header('Location: login.html');
        exit;
    }
}
