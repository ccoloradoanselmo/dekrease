<?php

require_once __DIR__.'/conexion.php';

class MPartida extends conexion
{
    // Crear una partida
    public function crearPartida($idUsuario)
    {
        $idUsuario = (int) $idUsuario;

        $sql = "INSERT INTO partidas (idUsuario)
                VALUES ($idUsuario)";

        $this->conx->query($sql);

        return $this->conx->insert_id;
    }

    // Listar las partidas del usuario
    public function listarPartidas($idUsuario)
    {
        $idUsuario = (int) $idUsuario;

        $sql = "SELECT * FROM partidas
                WHERE idUsuario = $idUsuario
                ORDER BY idPartida DESC";

        $resultado = $this->conx->query($sql);

        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    // Cargar la partida en curso
    public function cargarPartida($idUsuario)
    {
        $idUsuario = (int) $idUsuario;

        $sql = "SELECT * FROM partidas
                WHERE idUsuario = $idUsuario
                AND jornadaActual <= 5
                ORDER BY idPartida DESC
                LIMIT 1";

        $resultado = $this->conx->query($sql);

        return $resultado->fetch_assoc();
    }

    // Incrementar la jornada actual
    public function actualizarJornadaActual($idPartida) {
        $idPartida = (int) $idPartida;

        $sql = "UPDATE partidas
                SET jornadaActual = jornadaActual + 1
                WHERE idPartida = $idPartida
                AND jornadaActual <= 5";

        return $this->conx->query($sql);
    }

    // Actualizar los puntos
    public function actualizarPuntos($idPartida, $puntos) {
        $idPartida = (int) $idPartida;
        $puntos = (int) $puntos;

        $sql = "UPDATE partidas
                SET puntos = puntos + $puntos
                WHERE idPartida = $idPartida
                AND jornadaActual < 6";

        return $this->conx->query($sql);
    }

    // Obtener una partida concreta
    public function obtenerPartida($idPartida, $idUsuario)
    {
        $idPartida = (int) $idPartida;
        $idUsuario = (int) $idUsuario;

        $sql = "SELECT * FROM partidas
                WHERE idPartida = $idPartida
                AND idUsuario = $idUsuario";

        $resultado = $this->conx->query($sql);

        return $resultado->fetch_assoc();
    }
}
