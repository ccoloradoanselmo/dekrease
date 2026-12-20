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

    public function registrar($nombre, $password){
        try {

            $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

            $stmt = $this->conx->prepare(
                'INSERT INTO usuarios (nombre, contrasenia)
                VALUES (?, ?)'
            );

            $stmt->bind_param('ss', $nombre, $hash);

            $resultado = $stmt->execute();

            $stmt->close();

            return $resultado;

        } catch (mysqli_sql_exception $e) {

            error_log('Error al registrar usuario: ' . $e->getMessage());

            return false;
        }
    }

}
