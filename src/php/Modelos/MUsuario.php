<?php
require_once __DIR__.'/conexion.php';

class MUsuario extends conexion
{
    public function autenticar($nombre, $password)
    {
        $stmt = $this->conx->prepare('SELECT idUsuario, nombre, contrasenia FROM usuarios WHERE nombre = ?');
        $stmt->bind_param('s', $nombre);
        $stmt->execute();
        $usuario = $stmt->get_result()->fetch_assoc();
        if (!$usuario || !password_verify($password, $usuario['contrasenia'])) {
            return null;
        }
        unset($usuario['contrasenia']);
        return $usuario;
    }
}
