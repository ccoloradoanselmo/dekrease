<?php

require_once __DIR__."/./conexion.php";

class MUsuario extends conexion{

    function nombreUsuario($nombre){
        try {
            $stmt=$this->conx->prepare('SELECT nombre
                                  FROM usuarios
                                  WHERE nombre=?');
            $stmt->bind_param('s', $nombre);
            $stmt->execute();
            return $stmt->get_result();
        } catch (Exception $e) {
            error_log('Error en existeUsuario: ' . $e->getMessage());
            return false;
        }

    }

    function cogerId($nombre){
        try {
            $stmt=$this->conx->prepare('SELECT idUsuario
                                  FROM usuarios
                                  WHERE nombre=?');
            $stmt->bind_param('s', $nombre);
            $stmt->execute();
            $stmt->store_result();
            $existe = $stmt->num_rows > 0;
            $stmt->close();
            return $existe;
        } catch (Exception $e) {
            error_log('Error en existeUsuario: ' . $e->getMessage());
            return false;
        }

    }

    function psswrUsuario($nombre, $psw){
        try {
            $stmt=$this->conx->prepare('SELECT contrasenia
                                  FROM usuarios
                                  WHERE nombre=?');
            $stmt->bind_param('s', $nombre);
            $stmt->execute();
            $stmt->bind_result($hashGuardado);

            if (!$stmt->fetch()) {
                $stmt->close();
                return false; // usuario no existe
            }
            $stmt->close();

            // Compara contraseña plana con el hash guardado
            return password_verify($psw, $hashGuardado);
        } catch (Exception $e) {
            error_log('Error en existeUsuario: ' . $e->getMessage());
            return false;
        }

    }

    /**
     * Obtiene usuario por credenciales (para login admin)
     * Devuelve array con idUsuario y nombre si credenciales válidas, null si no
     */
    function obtenerPorCredenciales($nombre, $password){
        try {
            $stmt = $this->conx->prepare(
                'SELECT idUsuario, nombre, contrasenia
                FROM usuarios
                WHERE nombre = ?'
            );

            $stmt->bind_param('s', $nombre);
            $stmt->execute();

            $stmt->bind_result($idUsuario, $nombreBD, $hashGuardado);

            if (!$stmt->fetch()) {
                $stmt->close();
                return null;
            }

            $stmt->close();

            if (!password_verify($password, $hashGuardado)) {
                return null;
            }

            return [
                'idUsuario' => (int)$idUsuario,
                'nombre' => $nombreBD
            ];

        } catch (Exception $e) {
            error_log('Error en obtenerPorCredenciales: ' . $e->getMessage());
            return null;
        }
    }

}
?>